<?php
defined('ABSPATH') || exit;

// Only use records created by this installer. A matching title can belong to another site design.
function wbc_host_seed($key,$row){
    $type=isset($row[4])?'wb_device':(strlen($key)===2?'wb_news':'page');
    $pages=get_option('wb_pages',[]);
    $id=$type==='page'?($pages[$key]??0):get_option('wb_seed_'.$key);
    if(!$id){
        $matches=get_posts(['post_type'=>$type,'post_status'=>array_keys(get_post_stati()),'lang'=>'',
            'meta_key'=>'_wbc_host_seed','meta_value'=>$key,'fields'=>'ids','numberposts'=>1]);
        $id=$matches[0]??0;
    }
    if(!$id){
        $id=wp_insert_post(wp_slash(['post_type'=>$type,'post_status'=>'publish','post_title'=>$row[0],
            'menu_order'=>isset($row[4])?(int)substr($key,1):0,'post_content'=>$row[2],
            'meta_input'=>['_wb_title'=>$row[1],'_wb_body'=>$row[3],'_wb_sample'=>$key,
                '_wb_group'=>$row[4]??'','_wb_version'=>'2.0.0','_wbc_host_seed'=>$key]]),true);
        if(is_wp_error($id)) throw new RuntimeException('Không tạo được '.$row[0]);
        pll_set_post_language($id,'vi');
    }
    if(get_post_meta($id,'_wbc_host_seed',true)!==$key || get_post_type($id)!==$type ||
        get_post_status($id)!=='publish' || pll_get_post_language($id)!=='vi'){
        throw new RuntimeException('Dừng để bảo toàn nội dung. Kiểm tra mục #'.$id);
    }
    if($type==='page'){
        $pages[$key]=$id;
        update_option('wb_pages',$pages);
    }else update_option('wb_seed_'.$key,$id,false);
    return $id;
}

function wbc_host_setup(){
    if(!current_user_can('manage_options') || !current_user_can('publish_posts') || !current_user_can('publish_pages')) wp_die('403');
    if(!wbc_acf() || !defined('POLYLANG_PRO') || !wbc_pll()) throw new RuntimeException('Cần ACF Pro và Polylang Pro với vi mặc định và ko.');
    if(!add_option('wbc_running',time(),'','no')) throw new RuntimeException('Có tác vụ đang chạy.');
    try{
        $home=get_option('wb_pages')['home']??0;
        if(!wbc_live() || !$home){
            if(!get_option('wbc_host_started')){
                if(get_option('wb_pages') || get_option('wbc_schema') || get_option('wbc_progress') || wbc_sources()
                    || get_terms(['taxonomy'=>WBC_TAX,'hide_empty'=>false,'lang'=>'','number'=>1])){
                    throw new RuntimeException('Đã có dữ liệu Web Bư. Kiểm tra trên bản thử bằng Công cụ nâng cấp trước khi đổi trang chủ.');
                }
                add_option('wbc_host_started',time(),'','no');
            }
            $terms=wbc_terms();
            $notes=[];
            foreach(wbc_rows() as $key=>$row){
                $src=wbc_host_seed($key,$row);
                $ko=pll_get_post($src,'ko');
                if($ko && get_post_meta($ko,'_wbc_from',true)!=$src) throw new RuntimeException('Kiểm tra bản dịch #'.$ko);
                $ko=wbc_migrate_one($src,$terms,$notes);
                if(!$ko || get_post_status($ko)!=='publish' || pll_get_post($ko,'vi')!=$src){
                    throw new RuntimeException('Kiểm tra bản Hàn của #'.$src);
                }
            }
            $home=get_option('wb_pages')['home']??0;
        }
        foreach(['vi','ko'] as $lang){
            $id=$home?pll_get_post($home,$lang):0;
            if(!$id || ($lang==='vi' && $id!=$home) || get_post_type($id)!=='page' || get_post_status($id)!=='publish'
                || get_post($id)->post_password || !wbc_field('blocks',$id)){
                throw new RuntimeException('Chưa đổi trang chủ. Kiểm tra trang và các khối '.strtoupper($lang));
            }
        }
        if(!wbc_live()){
            update_option('wbc_schema',WBC_VERSION,false);
            add_option('wb_data_version','2.0.0');
            delete_option('wbc_host_started');
        }
        add_option('wbc_previous_front',[get_option('show_on_front'),get_option('page_on_front')],'','no');
        update_option('page_on_front',$home);
        update_option('show_on_front','page');
        if(get_option('show_on_front')!=='page' || get_option('page_on_front')!=$home) throw new RuntimeException('Kiểm tra Cài đặt → Đọc.');
    }finally{delete_option('wbc_running');}
}

function wbc_host_screen(){
    if(isset($_POST['wbc_install'])){
        check_admin_referer('wbc_install_host');
        try{
            foreach(['backup','publish','front'] as $key){
                if(($_POST[$key]??'')!=='1') throw new RuntimeException('Chưa ghi dữ liệu. Cần xác nhận cả ba mục.');
            }
            wbc_host_setup();
            echo '<div class="notice notice-success"><p>Đã đặt trang chủ Web Bư VI và KO. Hãy xóa cache và kiểm tra cả hai ngôn ngữ.</p></div>';
        }catch(RuntimeException $e){
            echo '<div class="notice notice-error"><p>'.esc_html($e->getMessage()).'</p></div>';
        }
    }
    $front=get_option('show_on_front')==='page'?(int)get_option('page_on_front'):0;
    $home=get_option('wb_pages')['home']??0;
    echo '<p>Trang chủ hiện tại · '.($front?'#'.$front.' '.esc_html(get_the_title($front)):'Bài viết mới nhất').'</p>';
    if($home && wbc_live()){
        echo '<p>Web Bư · VI #'.intval($home).' · KO #'.intval(pll_get_post($home,'ko')).'</p>';
        if($front==$home) return;
    }else{
        echo '<p>Chưa hoàn tất cài mẫu. Mỗi ngôn ngữ có 4 trang, 9 sản phẩm và 6 tin. Chỉ dùng cho website demo. Trang cũ vẫn được giữ lại.</p>';
        echo '<details><summary>Xem trước nội dung mẫu</summary>';
        foreach(wbc_rows() as $row) echo '<p>'.esc_html($row[0].' · '.$row[1]).'</p>';
        echo '</details>';
    }
    echo '<form method="post">';
    wp_nonce_field('wbc_install_host');
    foreach(['backup'=>'Tôi đã sao lưu cơ sở dữ liệu và tệp trên hosting, đã kiểm tra khả năng khôi phục.',
        'publish'=>'Tôi đồng ý xuất bản dữ liệu mẫu nếu chưa cài.',
        'front'=>'Đặt trang chủ Web Bư thay trang hiện tại.'] as $name=>$label){
        echo '<p><label><input required type="checkbox" name="'.$name.'" value="1"> '.$label.'</label></p>';
    }
    echo '<button class="button button-primary" name="wbc_install" value="1">Cài và đặt trang chủ Web Bư</button></form>';
}
