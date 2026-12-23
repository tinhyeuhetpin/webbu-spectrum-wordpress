<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme', function(){
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('responsive-embeds');
});
add_action('wp_enqueue_scripts', function(){
    wp_enqueue_style('spectrum',get_stylesheet_uri(),[],'2.0.0');
});
function wb_lang(){
    return ($_GET['wb_lang']??get_theme_mod('wb_default'))==='ko' ? 'ko':'vi';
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


foreach(['data','helpers','catalog','admin','demo'] as $module) require_once __DIR__.'/inc/'.$module.'.php';
