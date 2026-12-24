<?php
// Run from a local admin CLI bootstrap on a disposable bilingual install.
if(PHP_SAPI!=='cli' || !defined('ABSPATH') || wp_get_environment_type()!=='local') exit(1);
require __DIR__.'/maxlab-check.php';
foreach(['sheets','products','config','v23'] as $module) require_once WP_PLUGIN_DIR.'/webbu-core/includes/'.$module.'.php';
ml_verify(wp_get_theme()->get('Version')==='2.3.0' && WBC_PLUGIN_VERSION==='2.3.0','Đúng cặp phiên bản');
ml_verify(is_file(get_theme_file_path('assets/images/maxlab-qr.png')),'Có ảnh QR mặc định');
ml_verify(ml_dates()['show_single_news_date'][2]['default_value']===0,'Ẩn ngày chi tiết mặc định');
$export=ml_config_export();
ml_verify(!ml_config_plan($export),'JSON không tạo thay đổi giả');
$export['site']='https://example.invalid/';
$blocked=false;
try{ml_config_plan($export);}catch(RuntimeException $e){$blocked=true;}
ml_verify($blocked,'Chặn JSON khác website');
$rows=[array_values(ml_headers())];
foreach(['vi','ko'] as $lang){
    $post=get_post(pll_get_post($product,$lang));
    $values=array_map('strval',ml_export_row($post));
    $item=ml_product_data(array_combine(array_keys(ml_headers()),$values),true);
    ml_verify($item['id']===$post->ID && $item['lang']===$lang,'Nhận diện đúng sản phẩm '.$lang);
    $rows[]=$values;
}
$rows[]=['','00123','=1+1','vi'];
foreach(['csv','xlsx'] as $type){
    $file=wp_tempnam();
    try{
        ml_sheet_write($file,$rows,$type==='xlsx');
        ml_verify(ml_sheet_read($file,$type)===$rows,'Đọc lại '.$type.' đúng chuỗi và model');
    }finally{if(is_file($file)) unlink($file);}
}
if(ml_cf_ready()){
    $vi=ml_form('home','vi');
    $ko=ml_form('home','ko');
    ml_verify($vi && $ko && $vi->id()!==$ko->id(),'Hai mẫu form riêng');
}else ml_verify(!ml_form('contact','vi'),'Thiếu CF7 an toàn');
