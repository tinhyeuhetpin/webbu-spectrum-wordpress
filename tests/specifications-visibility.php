<?php
// Run from CLI after loading WordPress, MaxLab Core, the theme and ACF. No database writes.
if(PHP_SAPI!=='cli'||!defined('ABSPATH')) exit;
$key='show_product_specifications';
$option='wbc_global_wbc_'.$key;
$definition=ml_product_settings()[$key];
if($definition[1]!=='true_false'||$definition[2]['default_value']!==1) throw new RuntimeException('Sai mặc định.');
foreach([true,false] as $schema){
    if(!$schema) add_filter('option_wbc_schema','__return_false');
    foreach([null,false,0,'0',true,1,'1'] as $value){
        $read=static fn()=>$value;
        foreach(['option_','default_option_'] as $prefix) add_filter($prefix.$option,$read);
        try{
            if((bool)wb_get($key,1)!==($value===null|| (bool)$value)) throw new RuntimeException('Sai trạng thái '.var_export($value,true));
        }finally{
            foreach(['option_','default_option_'] as $prefix) remove_filter($prefix.$option,$read);
        }
    }
    if(!$schema) remove_filter('option_wbc_schema','__return_false');
}
echo "OK công tắc thông số với 7 giá trị, có và không có schema.\n";
