<?php
defined('ABSPATH') || exit;
function wb_tabs(){
    return ['wb'=>'Tổng quan','general'=>'Cài đặt chung','logos'=>'Logo và nhận diện','banner'=>'Quản lý banner','sections'=>'Nội dung trang chủ','device'=>'Sản phẩm','groups'=>'Danh mục sản phẩm','news'=>'Tin tức','video'=>'Video','contact'=>'Liên hệ','lang'=>'Cài đặt ngôn ngữ','seed'=>'Dữ liệu mẫu','guide'=>'Hướng dẫn sử dụng'];
}
add_action('admin_menu',function(){
    add_menu_page('Web Bư','Web Bư','manage_options','wb','wb_screen','dashicons-admin-site');
    foreach(wb_tabs() as $k=>$v){
        if(in_array($k,['device','news'])) add_submenu_page('wb',$v,$v,'edit_posts','edit.php?post_type=wb_'.$k);
        else add_submenu_page('wb',$v,$v,'manage_options',$k==='wb'?'wb':'wb-'.$k,'wb_screen');
    }
});
function wb_fields($tab){
    $fields=[
        'general'=>['name'=>'Tên công ty','intro'=>'*Giới thiệu chân trang','stats'=>'*Chỉ số đã xác nhận (mỗi dòng một mục)'],
        'logos'=>['brand'=>'@Logo hãng','company'=>'@Logo công ty'],
        'banner'=>['lab_slide'=>'!Dùng ảnh lab.webp cho banner 2 nếu chưa chọn ảnh','hero'=>'@Banner 1 · 1920 × 640','second'=>'@Banner 2','third'=>'@Banner 3','second_title'=>'*Tiêu đề 2','second_text'=>'*Mô tả 2','third_title'=>'*Tiêu đề 3','third_text'=>'*Mô tả 3'],
        'video'=>['movie'=>'@Video MP4','youtube'=>'YouTube URL (ưu tiên)','poster'=>'@Ảnh bìa','hide_demo'=>'!Ẩn video mẫu'],
        'lang'=>['default'=>'Ngôn ngữ mặc định (vi hoặc ko)'],
        'contact'=>['phone'=>'Hotline','email'=>'Email','zalo'=>'Số Zalo','vi'=>'Địa chỉ VI','ko'=>'Địa chỉ KO','hours'=>'*Giờ làm việc','map'=>'URL bản đồ','no_phone'=>'!Ẩn nút gọi','no_email'=>'!Ẩn nút email','no_zalo'=>'!Ẩn nút Zalo','no_up'=>'!Ẩn nút lên đầu']
    ][$tab]??[];
    if($tab==='sections') foreach(wb_sections() as $k=>$row){
        $fields['hide_'.$k]='!Ẩn '.$row[0];
        $fields['order_'.$k]='Thứ tự (10, 20, …)';
        $fields[$k.'_title']='*'.$row[0];
        if(isset($row[2])) $fields[$k.'_text']='*Mô tả';
        if(in_array($k,['about','solutions','service'])) $fields[$k]='@Ảnh ngang';
    }
    if($tab==='groups') foreach(wb_groups() as $k=>$row){
        $fields[$k]='*'.$row[1];
        $fields[$k.'_desc']='*Mô tả';
        $fields[$k.'_pic']='@Ảnh 800 × 600';
    }
    $out=[];
    foreach($fields as $key=>$label){
        if($label[0]==='*') foreach(['vi','ko'] as $l) $out[$key.'_'.$l]=$label.' '.strtoupper($l);
        else $out[$key]=$label;
    }
    return $out;
}
function wb_screen(){
    if(!current_user_can('manage_options')) return;
    $tab=str_replace('wb-','',sanitize_key($_GET['page']));
    $fields=wb_fields($tab);
    $save=isset($_POST['wb_save']);
    if($save){
        check_admin_referer('wb_'.$tab);
        foreach($fields as $k=>$label){
            $v=wp_unslash($_POST['setting'][$k]??'');
            if(!is_string($v)) continue;
            if($label[0]==='@'||$label[0]==='!') $v=absint($v);
            elseif($k==='email') $v=sanitize_email($v);
            elseif(in_array($k,['map','youtube'])) $v=esc_url_raw($v,['https','http']);
            else $v=sanitize_textarea_field($v);
            set_theme_mod('wb_'.$k,$v);
        }
    }
    echo '<div class="wrap"><h1>Web Bư · '.esc_html(wb_tabs()[$tab]).'</h1><form method="post">';
    wp_nonce_field('wb_'.$tab);
    if($tab==='seed'){
        if(!current_user_can('publish_pages')||!current_user_can('publish_posts')) wp_die('403');
        echo '<p>Phiên bản '.esc_html(get_option('wb_data_version','v1 hoặc chưa nhập')).' · Trang chủ #'.intval(get_option('page_on_front')).' · '.(get_option('show_on_front')==='page' && (string)get_option('page_on_front')===(string)(get_option('wb_pages')['home']??'-')?'Đúng cấu hình':'Kiểm tra trang chủ').'</p><h2>Xem trước và trạng thái</h2>';
        if($save && isset($_POST['confirm'])){
            if(get_option('wb_busy') && time()-intval(get_option('wb_busy'))>600) delete_option('wb_busy');
            if(!add_option('wb_busy',time(),'','no')) wp_die('Đang nhập dữ liệu.');
            try{wb_plan(true);}finally{delete_option('wb_busy');}
        }else wb_plan();
        echo '<label><input type="checkbox" name="front"> Thay trang chủ hiện tại bằng trang Web Bư</label><p><label><input type="checkbox" name="confirm" required> Đồng ý xuất bản các mục còn thiếu và áp dụng lựa chọn trên. Bản v1 được giữ nguyên.</label></p>';
        submit_button('Khởi tạo / bổ sung / nâng cấp v2','primary','wb_save');
    }elseif($fields){
        wp_enqueue_media();
        wp_enqueue_script('wb-admin',get_theme_file_uri('assets/admin.js'),[], '2.0.0',true);
        echo '<p>Để trống để dùng nội dung mặc định. Nếu chỉ sửa tiếng Việt, hãy bổ sung bản Hàn. Với dịch vụ và giải pháp, nhập mỗi dòng theo mẫu Tiêu đề | Mô tả.</p><table class="form-table">';
        $defaults=[];
        foreach(wb_sections() as $key=>$r){
            $defaults[$key.'_title_vi']=$r[0]; $defaults[$key.'_title_ko']=$r[1];
            $defaults[$key.'_text_vi']=$r[2]??''; $defaults[$key.'_text_ko']=$r[3]??'';
        }
        foreach($fields as $k=>$label){
            $v=wb_get($k);
            $attr='id="'.$k.'" name="setting['.$k.']"';
            echo '<tr><th><label for="'.$k.'">'.esc_html(ltrim($label,'!*@')).'</label></th><td>';
            if($label[0]==='@'){
                echo '<input type="hidden" '.$attr.' value="'.absint($v).'"><span>'.($v?wp_get_attachment_image($v,'thumbnail'):'').'</span> <button type="button" class="button pick">Chọn / thay</button> <button type="button" class="button clear-media">Xóa lựa chọn</button>';
            }elseif($label[0]==='!') echo '<input type="checkbox" '.$attr.' value="1" '.checked($v,1,false).'>';
            else echo '<textarea class="large-text" rows="'.($label[0]==='*'?3:1).'" '.$attr.' placeholder="'.esc_attr($defaults[$k]??'').'">'.esc_textarea($v).'</textarea>';
            echo '</td></tr>';
        }
        echo '</table>';submit_button('Lưu thay đổi','primary','wb_save');
    }else{
        echo '<p>Sao lưu trước khi nhập. Mở Dữ liệu mẫu để kiểm tra trang chủ. Thay ảnh minh họa và kiểm duyệt nội dung trước khi công khai.</p><p>Soạn tiếng Việt trong trình sửa bài. Điền hộp 한국어 bên dưới, nếu trống sẽ dùng tiếng Việt. Đặt ảnh đại diện cho mỗi bài.</p>';
        foreach(wb_tabs() as $key=>$v) if($key!=='wb') echo '<p><a href="'.esc_url(admin_url(in_array($key,['device','news'])?'edit.php?post_type=wb_'.$key:'admin.php?page=wb-'.$key)).'">'.$v.'</a></p>';
        foreach(get_option('wb_pages',[]) as $id) echo '<p><a href="'.esc_url(get_edit_post_link($id)).'">'.esc_html(get_the_title($id)).'</a></p>';
    }
    echo '</form></div>';
}
function wb_extra(){
    return ['model'=>'Model','gallery'=>'ID ảnh, cách nhau bằng dấu phẩy','pdf'=>'URL catalogue PDF','clip'=>'URL MP4','features'=>'Đặc điểm','uses'=>'Ứng dụng','spec'=>'Thông số','features_ko'=>'Đặc điểm KO','uses_ko'=>'Ứng dụng KO','spec_ko'=>'Thông số KO'];
}
add_action('add_meta_boxes',function(){
    add_meta_box('wb_details','Thông tin thiết bị',function($p){
        wp_nonce_field('wb_details','details_token');
        echo '<select name="extra[group]"><option value="">Chọn dòng máy</option>';
        foreach(wb_groups() as $k=>$g) echo '<option value="'.$k.'" '.selected(get_post_meta($p->ID,'_wb_group',true),$k,false).'>'.$g[1].'</option>';
        echo '</select>';
        foreach(wb_extra() as $k=>$v) echo '<p><label>'.$v.'<textarea class="widefat" name="extra['.$k.']">'.esc_textarea(get_post_meta($p->ID,'_wb_'.$k,true)).'</textarea></label></p>';
    },'wb_device');
});
add_action('save_post_wb_device',function($id){
    if(!current_user_can('edit_post',$id)||empty($_POST['details_token'])||!wp_verify_nonce($_POST['details_token'],'wb_details')||wp_is_post_autosave($id)) return;
    foreach(wb_extra()+['group'=>''] as $k=>$v) if(isset($_POST['extra'][$k])) update_post_meta($id,'_wb_'.$k,sanitize_textarea_field($_POST['extra'][$k]));
});

