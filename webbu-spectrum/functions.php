<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme', function(){
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('responsive-embeds');
});
add_action('wp_enqueue_scripts', function(){
    wp_enqueue_style('spectrum',get_stylesheet_uri(),[],'2.5.0');
    if(is_singular('wb_device')){
        // Keep this small, above-the-fold stylesheet off the critical request chain.
        $css=get_theme_file_path('assets/product.css');
        if(is_readable($css)) wp_add_inline_style('spectrum',file_get_contents($css));
        wp_enqueue_script('ml-product',get_theme_file_uri('assets/product.js'),[],'2.5.0',true);
    }
});
function wb_lang(){
    if(wb_poly()) return pll_current_language()==='ko'?'ko':'vi';
    return ($_GET['wb_lang']??get_theme_mod('wb_default'))==='ko' ? 'ko':'vi';
}
function wb_t($vi,$ko){ return wb_lang()==='ko'?$ko:$vi; }
function wb_url($id){
    if(wb_poly()) return $id?(wb_target(wb_lang(),$id)?:'#'):pll_home_url(wb_lang());
    return add_query_arg('wb_lang',wb_lang(),$id?get_permalink($id):home_url('/'));
}
function wb_title($id){
    if(wb_poly()) return get_the_title($id);
    return wb_t('',get_post_meta($id,'_wb_title',true))?:get_the_title($id);
}
add_filter('document_title_parts',function($parts){
    if(is_singular()&&wb_lang()==='ko') $parts['title']=wb_title(get_queried_object_id());
    return $parts;
});

foreach(['routing','data','helpers','categories','catalog','details','contact'] as $module) require_once __DIR__.'/inc/'.$module.'.php';
if(!defined('WBC_VERSION')){
    add_action('admin_notices',function(){
        if(current_user_can('manage_options')) echo '<div class="notice notice-warning"><p>MaxLab Spectrum cần MaxLab Core để quản lý sản phẩm và tin tức.</p></div>';
    });
}

function wb_brand(){return defined('WBC_BRAND')?WBC_BRAND:'MaxLab';}
