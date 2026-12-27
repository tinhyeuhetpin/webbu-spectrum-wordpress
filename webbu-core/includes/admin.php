<?php
defined('ABSPATH') || exit;
add_action('admin_menu',function(){
    add_menu_page('MaxLab','MaxLab','manage_options','wb','wbc_overview','dashicons-admin-site',25);
    add_submenu_page('wb','Tổng quan','Tổng quan','manage_options','wb','wbc_overview');
    foreach(['banner'=>'Banner','home'=>'Nội dung trang chủ','demo'=>'Dữ liệu mẫu','upgrade'=>'Công cụ nâng cấp','help'=>'Hướng dẫn sử dụng'] as $key=>$label){
        add_submenu_page('wb',$label,$label,'manage_options','wb-'.$key,'wbc_screen');
    }
    add_submenu_page('wb','Danh mục','Danh mục sản phẩm','manage_categories','edit-tags.php?taxonomy='.WBC_TAX.'&post_type=wb_device');
    if(defined('POLYLANG_PRO')) add_submenu_page('wb','Ngôn ngữ','Ngôn ngữ','manage_options','admin.php?page=mlang');
},8);
add_action('admin_menu',function(){
    global $submenu;
    $order=['wb','wb-appearance','wb-product','wb-general','wb-brand','wb-banner','wb-home','edit.php?post_type=wb_device','ml-order','edit-tags.php?taxonomy='.WBC_TAX.'&post_type=wb_device','edit.php?post_type=wb_news','wb-video','wb-contact','wb-footer','admin.php?page=mlang','wb-demo','ml-tools','ml-stats','ml-check','wb-upgrade','wb-help'];
    if(isset($submenu['wb'])) usort($submenu['wb'],function($a,$b)use($order){return array_search($a[2],$order,true)<=>array_search($b[2],$order,true);});
},999);
function wbc_overview(){
    if(!current_user_can('manage_options')) return;
    echo '<div class="wrap"><h1>MaxLab · Spectrum</h1><table class="widefat striped">';
    $info=['Theme'=>wp_get_theme()->get('Version'),'MaxLab Core'=>WBC_PLUGIN_VERSION,'ACF Pro'=>wbc_acf()?ACF_VERSION:'Thiếu',
        'Polylang Pro'=>defined('POLYLANG_PRO')?POLYLANG_VERSION:'Thiếu','Ngôn ngữ'=>wbc_pll()?(pll_current_language()?:'vi + ko'):'Chưa cấu hình',
        'Dữ liệu'=>get_option('wbc_schema',get_option('wb_data_version','Chưa nhập'))];
    foreach(['wb_device'=>'Sản phẩm','wb_news'=>'Tin tức'] as $type=>$label){
        $info[$label]=wp_count_posts($type)->publish;
    }
    if(wbc_pll()){
        $missing=0;
        foreach(wbc_sources() as $id) if(get_post_status($id)==='publish' && get_post_status(pll_get_post($id,'ko')?:-1)!=='publish') ++$missing;
        $info['Bản gốc chưa có bản Hàn công khai']=$missing;
    }
    foreach($info as $label=>$value) echo '<tr><th>'.esc_html($label).'</th><td>'.esc_html($value).'</td></tr>';
    echo '</table><p>Kiểm tra ngôn ngữ, sao lưu rồi mở Công cụ nâng cấp cho website v2. Chỉ nhập mẫu trên website thử nghiệm.</p>';
    foreach(['general'=>'Cài đặt chung','home'=>'Trang chủ','upgrade'=>'Công cụ nâng cấp','help'=>'Hướng dẫn'] as $k=>$label) echo '<a class="button" href="'.esc_url(admin_url('admin.php?page=wb-'.$k)).'">'.$label.'</a> ';
    echo '</div>';
}
function wbc_screen(){
    if(!current_user_can('manage_options')) return;
    $page=sanitize_key($_GET['page']??'');
    echo '<div class="wrap"><h1>'.esc_html(get_admin_page_title()).'</h1>';
    if(in_array($page,['wb-home','wb-banner'],true)){
        echo '<p>Chọn đúng ngôn ngữ rồi sửa nhóm '.($page==='wb-home'?'Homepage để kéo thả khối':'Banner để chọn ảnh desktop và mobile').'. Lưu trang sau khi chỉnh.</p>';
        $home=get_option('wb_pages')['home']??0;
        if(!$home || get_option('show_on_front')!=='page' || get_option('page_on_front')!=$home){
            echo '<p>Trang chủ MaxLab chưa được đặt. <a href="'.esc_url(admin_url('admin.php?page=wb-demo')).'">Kiểm tra dữ liệu mẫu</a></p>';
        }
        foreach(['vi','ko'] as $l){
            $id=$home && wbc_pll()?pll_get_post($home,$l):0;
            if($id) echo '<a class="button" href="'.esc_url(get_edit_post_link($id,'raw')).'">'.strtoupper($l).' · '.esc_html(get_the_title($id)).'</a> ';
            else echo '<p>Chưa có trang '.strtoupper($l).'</p>';
        }
    }elseif($page==='wb-help'){
        echo '<p>Logo và nhận diện dùng chung. Biểu tượng trang nằm trong Cài đặt → Tổng quan. Địa chỉ và giới thiệu chân trang có ô VI và KO riêng.</p><p>Vào Sản phẩm hoặc Tin tức để đăng bài. Bấm dấu cộng trong cột ngôn ngữ để tạo bản dịch. Không bật đồng bộ toàn bộ trường tùy chỉnh.</p>';
    }else wbc_tools($page==='wb-demo');
    echo '</div>';
}
