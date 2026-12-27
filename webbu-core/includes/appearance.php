<?php
defined('ABSPATH') || exit;
function ml_toggle($label,$default=1){return [$label,'true_false',['default_value'=>$default]];}
function ml_palette(){
    return ['background'=>['Nền','#0A3158'],'text_color'=>['Chữ','#FFFFFF'],'phone_color'=>['Hotline','#FFFFFF'],
        'email_color'=>['Email','#FFFFFF'],'hover_color'=>['Rê chuột và tiêu điểm','#BDEFFF']];
}
function ml_appearance(){
    $fields=['topbar_enabled'=>ml_toggle('Bật Topbar'),'topbar_mobile_enabled'=>ml_toggle('Bật trên di động'),
        'topbar_show_phone'=>ml_toggle('Hiện hotline'),'topbar_show_email'=>ml_toggle('Hiện email'),
        'topbar_text'=>'Dòng giới thiệu VI','topbar_text_ko'=>'Dòng giới thiệu KO',
        'topbar_height'=>['Chiều cao tối thiểu (px)','number',['min'=>36,'max'=>80,'default_value'=>42]]];
    $fields+=[
        'language_enabled'=>ml_toggle('Hiển thị lựa chọn ngôn ngữ'),
        'language_mode'=>['Kiểu hiển thị','select',['choices'=>['flags'=>'Quốc kỳ','names'=>'Quốc kỳ và tên ngôn ngữ','dropdown'=>'Dropdown cũ'],'default_value'=>'flags']],
        'language_show_label'=>ml_toggle('Hiển thị nhãn Ngôn ngữ / 언어:'),
        'language_label'=>['Nội dung nhãn tùy chỉnh','text',['maxlength'=>50,'placeholder'=>'Ngôn ngữ / 언어:']],
        'language_size'=>['Kích thước cờ','select',['choices'=>['small'=>'Nhỏ','medium'=>'Vừa','large'=>'Lớn'],'default_value'=>'medium']]
    ];
    foreach(ml_palette() as $key=>[$label,$value]){
        $fields['topbar_'.$key]=[$label,'color_picker',['default_value'=>$value]];
    }
    return $fields;
}
function ml_dates(){
    return ['show_archive_news_date'=>ml_toggle('Ngày trên danh sách tin'),'show_related_news_date'=>ml_toggle('Ngày trên tin liên quan'),
        'show_single_news_date'=>ml_toggle('Ngày dưới ảnh chi tiết',0)];
}
function ml_option($name,$default=''){
    return get_option('wbc_global_wbc_'.$name,$default);
}
function ml_light($hex){
    $hex=ltrim($hex,'#');
    if(strlen($hex)===3) $hex=preg_replace('/(.)/','$1$1',$hex);
    $sum=0;
    foreach([.2126,.7152,.0722] as $i=>$weight){
        $n=hexdec(substr($hex,2*$i,2))/255;
        $sum+=$weight*($n<=.04045?$n/12.92:(($n+.055)/1.055)**2.4);
    }
    return $sum+.05;
}
add_action('admin_notices',function(){
    if(($_GET['page']??'')!=='wb-appearance' || !current_user_can('manage_options')) return;
    foreach(ml_palette() as $key=>[$label,$default]){
        $v=ml_light(sanitize_hex_color(ml_option('topbar_'.$key))?:$default);
        if($key==='background') $bg=$v;
        elseif(max($v,$bg)/min($v,$bg)<4.5) echo '<div class="notice notice-warning"><p>Topbar · '.esc_html($label).' có độ tương phản dưới 4,5:1. Hãy đổi màu.</p></div>';
    }
});
