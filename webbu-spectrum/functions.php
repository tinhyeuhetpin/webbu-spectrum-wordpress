<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme', function(){
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('responsive-embeds');
});
add_action('wp_enqueue_scripts', function(){
    wp_enqueue_style('spectrum',get_stylesheet_uri(),[],'1.0.0');
});
function wb_lang(){
    return isset($_GET['wb_lang']) && $_GET['wb_lang']==='ko' ? 'ko':'vi';
}
function wb_t($vi,$ko){ return wb_lang()==='ko'?$ko:$vi; }
function wb_url($id){
    return add_query_arg('wb_lang',wb_lang(),$id?get_permalink($id):home_url('/'));
}
add_action('init',function(){
    foreach(['wb_device'=>'Sản phẩm','wb_news'=>'Tin tức'] as $key=>$label){
        register_post_type($key,['label'=>$label,'public'=>true,'show_in_rest'=>true,
            'rewrite'=>false,'supports'=>['title','editor','thumbnail','revisions'],
            'menu_icon'=>$key==='wb_device'?'dashicons-products':'dashicons-media-document']);
    }
});
add_action('add_meta_boxes',function(){
    add_meta_box('wb_ko','한국어 · Bản tiếng Hàn',function($p){
        wp_nonce_field('wb_translation','wb_token');
        echo '<label>Tiêu đề tiếng Hàn<input class="widefat" name="wb_title" value="'.esc_attr(get_post_meta($p->ID,'_wb_title',true)).'"></label>';
        wp_editor(get_post_meta($p->ID,'_wb_body',true),'wb_body',['textarea_rows'=>7,'tinymce'=>false]);
    },['page','wb_device','wb_news']);
});
add_action('save_post',function($id){
    if(wp_is_post_revision($id)||wp_is_post_autosave($id)||!current_user_can('edit_post',$id)
        ||empty($_POST['wb_token'])||!wp_verify_nonce($_POST['wb_token'],'wb_translation')) return;
    foreach(['wb_title','wb_body'] as $k){
        if(isset($_POST[$k])&&is_string($_POST[$k])){
            $s=wp_unslash($_POST[$k]);
            update_post_meta($id,'_'.$k,wp_slash($k==='wb_title'?sanitize_text_field($s):wp_kses_post($s)));
        }
    }
});
function wb_title($id){
    return wb_t('',get_post_meta($id,'_wb_title',true))?:get_the_title($id);
}
add_filter('document_title_parts',function($parts){
    if(is_singular()&&wb_lang()==='ko') $parts['title']=wb_title(get_queried_object_id());
    return $parts;
});
add_action('customize_register',function($c){
    $c->add_section('wb',['title'=>'Web Bư · Logo và liên hệ','priority'=>10]);
    $c->add_setting('wb_hide_demo',['sanitize_callback'=>'absint']);
    $c->add_control('wb_hide_demo',['section'=>'wb','type'=>'checkbox','label'=>'Ẩn video mẫu']);
    foreach(['brand'=>'Logo hãng','company'=>'Logo công ty','hero'=>'Ảnh đầu trang','movie'=>'Video MP4','phone'=>'Điện thoại','zalo'=>'Số Zalo','email'=>'Email','vi'=>'Địa chỉ VI','ko'=>'Địa chỉ KO'] as $key=>$label){
        $media=in_array($key,['brand','company','hero','movie'],true);
        $id='wb_'.$key;
        $c->add_setting($id,['sanitize_callback'=>$media?'absint':($key==='email'?'sanitize_email':'sanitize_text_field')]);
        $args=['section'=>'wb','label'=>$label];
        if($media) $c->add_control(new WP_Customize_Media_Control($c,$id,$args+['mime_type'=>$key==='movie'?'video':'image']));
        else $c->add_control($id,$args);
    }
});
add_action('admin_menu',function(){
    add_theme_page('Web Bư','Web Bư','manage_options','wb',function(){
        echo '<div class="wrap"><h1>Web Bư · Spectrum</h1>';
        $pages=get_option('wb_pages',[]);
        if(count($pages)<4){
            echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="wb_setup">';
            wp_nonce_field('wb_setup');
            echo '<p>Tạo 4 trang mới và đặt trang chủ mới thay cho lựa chọn hiện tại. Các trang cũ vẫn được giữ. Nếu thiếu trang sau khi chạy, kiểm tra quyền xuất bản.</p><label><input type="checkbox" name="demo" checked> Thêm 3 sản phẩm, 2 tin và video minh họa</label>';
            submit_button('Khởi tạo website'); echo '</form>';
        }
        foreach($pages as $id) echo '<p><a href="'.esc_url(get_edit_post_link($id)).'">'.esc_html(get_the_title($id)).'</a></p>';
        echo '<p><a class="button" href="'.esc_url(admin_url('customize.php')).'">Tùy biến → Web Bư · Logo và liên hệ</a></p>
        <p>Thêm thiết bị và bài viết tại Sản phẩm / Tin tức. Đặt ảnh đại diện, soạn tiếng Việt ở trên, tiếng Hàn bên dưới. Nếu bỏ trống, trang dùng nội dung Việt.</p></div>';
    });
});
add_action('admin_post_wb_setup',function(){
    if(!current_user_can('manage_options')||!current_user_can('publish_pages')||!current_user_can('publish_posts')) wp_die('403');
    check_admin_referer('wb_setup');
    $pages=get_option('wb_pages',[]);
    if(count($pages)<4){
        $rows=[
            'home'=>['Thiết bị phân tích quang phổ','분광 분석 장비','Khám phá các dòng máy cho phòng thí nghiệm và kiểm soát chất lượng vật liệu.','실험실 연구와 소재 품질 관리에 적합한 분석 장비를 살펴보세요.'],
            'products'=>['Sản phẩm','제품','',''],
            'news'=>['Tin tức','소식','',''],
            'contact'=>['Liên hệ','문의','Hãy cho chúng tôi biết loại mẫu và nguyên tố bạn muốn phân tích để được tư vấn chọn máy.','분석할 시료와 원소를 알려 주시면 적합한 장비를 안내해 드립니다.']
        ];
        if(isset($_POST['demo'])){
            $rows+= [
                'd1'=>['Máy quang phổ XRF','XRF 분석기','Phân tích thành phần nguyên tố bằng huỳnh quang tia X.','X선 형광을 이용해 원소 조성을 분석합니다.'],
                'd2'=>['Máy quang phổ OES','발광 분광 분석기','Dùng để kiểm tra thành phần hợp kim trong sản xuất.','생산 현장에서 합금의 조성을 확인합니다.'],
                'd3'=>['Hệ thống ICP-MS','ICP 질량 분석기','Phân tích nguyên tố vi lượng trong mẫu dung dịch.','용액 시료의 미량 원소를 분석합니다.'],
                'n1'=>['Chọn máy theo loại mẫu','시료에 따른 장비 선택','Khi yêu cầu tư vấn, hãy ghi rõ mẫu rắn, bột hay dung dịch. Gửi kèm danh sách nguyên tố cần đo và số mẫu mỗi ngày.','상담 시 고체, 분말, 용액 등 시료 형태와 측정 원소, 하루 시료 수를 알려 주세요.'],
                'n2'=>['Chuẩn bị cho buổi thử máy','장비 시연 준비','Chọn mẫu đại diện và chuẩn bị kết quả đối chiếu để trao đổi với kỹ thuật viên.','대표 시료와 비교 데이터를 준비해 담당자와 검토하세요.']
            ];
            update_option('wb_demo',1);
        }
        foreach($rows as $key=>[$vi,$ko,$body,$translation]){
            if(isset($pages[$key])||get_option('wb_seed_'.$key)) continue;
            $type=$key[0]==='d'?'wb_device':(strlen($key)===2?'wb_news':'page');
            $id=wp_insert_post(['post_type'=>$type,'post_status'=>'publish','post_title'=>$vi,'post_content'=>$body,
                'meta_input'=>['_wb_title'=>$ko,'_wb_body'=>$translation,'_wb_sample'=>$type==='page'?'':$key]]);
            if(!$id) continue;
            if($type==='page') $pages[$key]=$id;
            else update_option('wb_seed_'.$key,$id,false);
        }
        update_option('wb_pages',$pages);
        if(count($pages)===4){
            update_option('page_on_front',$pages['home']);
            update_option('show_on_front','page');
        }
    }
    wp_safe_redirect(admin_url('themes.php?page=wb')); exit;
});
