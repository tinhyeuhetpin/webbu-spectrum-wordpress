<?php
/**
 * Plugin Name: MaxLab Core
 * Version: 2.6.0
 * Requires PHP: 7.4
 * Requires at least: 6.2
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;
define('WBC_BRAND','MaxLab');
define('WBC_PLUGIN_VERSION','2.6.0');
define('WBC_VERSION','2.1.0'); // Existing data schema.
define('WBC_TAX','wb_product_category');
function wbc_acf(){
    return function_exists('acf_add_options_page') && function_exists('get_field') && function_exists('update_field');
}
function wbc_pll(){
    foreach(['pll_languages_list','pll_default_language','pll_current_language','pll_get_post','pll_get_term','pll_get_post_language','pll_get_term_language','pll_home_url','pll_set_post_language','pll_set_term_language','pll_save_post_translations','pll_save_term_translations'] as $api){
        if(!function_exists($api)) return false;
    }
    return pll_default_language()==='vi' && !array_diff(['vi','ko'],pll_languages_list());
}
function wbc_live(){
    return wbc_pll() && get_option('wbc_schema')===WBC_VERSION;
}
function wbc_types(){
    foreach(['wb_device'=>'Sản phẩm','wb_news'=>'Tin tức'] as $type=>$label){
        if(!post_type_exists($type)) register_post_type($type,[
            'label'=>$label,'public'=>true,'show_in_rest'=>true,'show_in_menu'=>current_user_can('manage_options')?'wb':true,
            'rewrite'=>['slug'=>$type==='wb_device'?'thiet-bi':'bai-viet','with_front'=>false],
            'supports'=>['title','editor','thumbnail','revisions','excerpt']
        ]);
    }
    register_taxonomy(WBC_TAX,['wb_device'],[
        'label'=>'Danh mục sản phẩm','hierarchical'=>true,'public'=>true,'show_in_rest'=>true,
        'show_admin_column'=>true,'rewrite'=>['slug'=>'danh-muc','with_front'=>false]
    ]);
}
add_action('init','wbc_types',5);
add_filter('pll_get_post_types',function($types){
    return $types+['wb_device'=>'wb_device','wb_news'=>'wb_news'];
});
add_filter('pll_get_taxonomies',function($tax){return $tax+[WBC_TAX=>WBC_TAX];});
register_activation_hook(__FILE__,function(){update_option('wbc_flush',1,false);});
add_action('wp_loaded',function(){
    if(get_option('wbc_flush')){flush_rewrite_rules(false);delete_option('wbc_flush');}
});
function wbc_field($name,$id=false){
    if(isset($GLOBALS['ml_preview_values']['wbc_'.$name]) && $id==get_queried_object_id()) return $GLOBALS['ml_preview_values']['wbc_'.$name];
    return wbc_acf()?get_field('wbc_'.$name,$id):null;
}
function wbc_shared(){
    return array_merge(array_keys(ml_product_settings()),['brand','company','brand_dark','company_dark','height','mobile_height','gap','name','short_name','phone','zalo','email','map','no_phone','no_zalo','no_email','no_up','facebook','linkedin','movie','poster','youtube','hide_demo']);
}
add_action('admin_notices',function(){
    if(!current_user_can('manage_options')) return;
    $missing=[];
    if(!wbc_acf()) $missing[]='ACF Pro';
    if(!defined('POLYLANG_PRO')||!wbc_pll()) $missing[]='Polylang Pro (vi mặc định và ko)';
    if($missing) echo '<div class="notice notice-warning"><p>MaxLab · Kiểm tra '.esc_html(implode(', ',$missing)).'</p></div>';
});
foreach(['fields','admin','seeds','migration','hosting','tools','workflow'] as $file) require_once __DIR__.'/includes/'.$file.'.php';

if(is_admin()) require_once __DIR__.'/includes/transfers.php';

require_once __DIR__.'/includes/stats.php';
if(is_admin()) require_once __DIR__.'/includes/check.php';
require_once __DIR__.'/includes/order.php';
require_once __DIR__.'/includes/paste.php';
