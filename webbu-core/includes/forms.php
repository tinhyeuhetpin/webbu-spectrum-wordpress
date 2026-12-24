<?php
defined('ABSPATH') || exit;
const ML_QR_URL='https://maxlab-jsc.com/products/';
function ml_contact_fields(){
    $fields=['fax'=>'FAX','website'=>['Website','url'],'form_home'=>ml_toggle('Bật form trang chủ'),'form_contact'=>ml_toggle('Bật form trang liên hệ')];
    foreach(['phone'=>'hotline','email'=>'email','zalo'=>'Zalo'] as $key=>$label) $fields['form_show_'.$key]=ml_toggle('Hiện '.$label.' bên cạnh form');
    foreach(['vi','ko'] as $l){
        foreach([''=>'Mặc định','home_'=>'Riêng trang chủ','contact_'=>'Riêng trang liên hệ'] as $prefix=>$name){
            $fields['form_'.$prefix.$l]=[$name.' '.strtoupper($l),'select',['allow_null'=>1,'choices'=>[],'instructions'=>'Để trống lựa chọn riêng để dùng form mặc định cùng ngôn ngữ.']];
        }
        foreach(['company_title'=>'Tên pháp nhân','consult_title'=>'Tiêu đề form','home_heading'=>'Tiêu đề tư vấn trang chủ','company_intro'=>'Giới thiệu công ty','consult_intro'=>'Mô tả trang chủ'] as $key=>$label){
            $fields[$key.'_'.$l]=[$label.' '.strtoupper($l),strpos($key,'intro')?'textarea':'text'];
        }
    }
    return $fields;
}
function ml_qr_fields(){
    return ['qr_enabled'=>ml_toggle('Hiện QR trên trang liên hệ'),'qr_image'=>['Mã QR','image',['instructions'=>'Xóa ảnh riêng rồi lưu để khôi phục ảnh mặc định. Luôn quét thử sau khi thay.']],
        'qr_url'=>['URL khi bấm','url',['default_value'=>ML_QR_URL]],'qr_size'=>['Kích thước (px)','number',['min'=>140,'max'=>240,'default_value'=>160]],
        'qr_title_vi'=>'Tiêu đề VI','qr_title_ko'=>'Tiêu đề KO','qr_caption_vi'=>'Chú thích VI','qr_caption_ko'=>'Chú thích KO'];
}
function ml_qr_src(){
    $src=wp_get_attachment_image_url(absint(ml_option('qr_image')),'full');
    $file='assets/images/maxlab-qr.png';
    return $src?:(is_file(get_theme_file_path($file))?get_theme_file_uri($file):'');
}
function ml_cf_ready(){return class_exists('WPCF7_ContactForm') && shortcode_exists('contact-form-7');}
function ml_form($where,$lang){
    if(!ml_cf_ready() || !ml_option('form_'.$where,1)) return false;
    $id=absint(ml_option('form_'.$where.'_'.$lang)?:ml_option('form_'.$lang));
    return $id && get_post_type($id)==='wpcf7_contact_form' && get_post_status($id)==='publish'?WPCF7_ContactForm::get_instance($id):false;
}
function ml_form_markup($ko){
    [$name,$tel,$body,$send]=$ko?['이름','전화번호','상담 내용','상담 요청 보내기']:['Họ và tên','Số điện thoại','Nội dung cần tư vấn','Gửi yêu cầu tư vấn'];
    return "<div class=\"maxlab-form\">
<div class=\"maxlab-form-row\">
<label>$name * [text* your-name autocomplete:name]</label>
<label>$tel * [tel* your-phone autocomplete:tel]</label>
</div>
<label>Email [email your-email autocomplete:email]</label>
<label>$body [textarea your-message 40x3]</label>
[submit \"$send\"]
</div>";
}
function ml_create_forms(){
    if(!current_user_can('manage_options') || !current_user_can('wpcf7_edit_contact_forms') || !ml_cf_ready()) wp_die('403');
    if(!add_option('ml_creating_forms',time(),'','no')) wp_die('Đang tạo biểu mẫu.');
    try{
        foreach(['vi','ko'] as $lang){
            $ko=$lang==='ko';
            $id=absint(get_option('ml_created_'.$lang));
            if(!$id || get_post_type($id)!=='wpcf7_contact_form'){
                $title='MaxLab · '.($ko?'상담 요청 KO':'Tư vấn VI');
                $matches=WPCF7_ContactForm::find(['title'=>$title,'post_status'=>'any','posts_per_page'=>1]);
                if($matches) continue;
                $form=WPCF7_ContactForm::get_template(['title'=>$title,'locale'=>$ko?'ko_KR':'vi']);
                $props=$form->get_properties();
                $props['form']=ml_form_markup($ko);
                $host=preg_replace('/^www\./','',wp_parse_url(home_url(),PHP_URL_HOST));
                $props['mail']=array_replace($props['mail'],[
                    'subject'=>$ko?'[MaxLab] 상담 요청 [your-name]':'[MaxLab] Yêu cầu tư vấn từ [your-name]',
                    'recipient'=>'marketing@maxlab-jsc.com','sender'=>"MaxLab <wordpress@$host>",'additional_headers'=>'',
                    'body'=>($ko?"이름: [your-name]\n전화번호: [your-phone]\nEmail: [your-email]\n상담 내용: [your-message]\n출처: [_url]\n날짜: [_date]\n시간: [_time]":
                        "Họ và tên: [your-name]\nSố điện thoại: [your-phone]\nEmail: [your-email]\nNội dung tư vấn:\n[your-message]\nNguồn gửi: [_url]\nNgày gửi: [_date]\nThời gian: [_time]")]);
                $props['messages']=array_replace($props['messages'],[
                    'mail_sent_ok'=>$ko?'MaxLab에 문의해 주셔서 감사합니다. 요청을 접수했으며 곧 연락드리겠습니다.':'Cảm ơn bạn đã liên hệ MaxLab. Chúng tôi đã tiếp nhận yêu cầu và sẽ liên hệ lại.',
                    'mail_sent_ng'=>$ko?'전송하지 못했습니다. 다시 시도하거나 0986.666.914로 문의해 주세요.':'Không thể gửi yêu cầu lúc này. Vui lòng thử lại hoặc liên hệ 0986.666.914.',
                    'validation_error'=>$ko?'입력 내용을 확인해 주세요.':'Vui lòng kiểm tra lại các trường bên dưới.',
                    'invalid_required'=>$ko?'필수 입력 항목입니다.':'Vui lòng điền trường bắt buộc.',
                    'invalid_email'=>$ko?'이메일 주소를 확인해 주세요.':'Email không hợp lệ.',
                    'invalid_tel'=>$ko?'전화번호를 확인해 주세요.':'Số điện thoại không hợp lệ.']);
                $form->set_properties($props);
                $id=$form->save();
                if(!$id || is_wp_error($id)) wp_die('Không tạo được biểu mẫu.');
                update_option('ml_created_'.$lang,$id,false);
            }
            if(!ml_option('form_'.$lang) && get_post_status($id)==='publish') update_option('wbc_global_wbc_form_'.$lang,$id,false);
        }
    }finally{delete_option('ml_creating_forms');}
}
add_filter('wpcf7_mail_components',function($mail,$form){
    if(!$form || !in_array($form->id(),[absint(get_option('ml_created_vi')),absint(get_option('ml_created_ko'))],true)) return $mail;
    $submission=WPCF7_Submission::get_instance();
    $email=$submission?$submission->get_posted_data('your-email'):'';
    if(is_string($email) && is_email($email) && stripos($mail['additional_headers']??'','reply-to:')===false){
        $mail['additional_headers']=trim(($mail['additional_headers']??'')."\nReply-To: ".$email);
    }
    return $mail;
},10,2);
add_action('admin_post_ml_forms',function(){
    check_admin_referer('ml_forms');
    ml_create_forms();
    wp_safe_redirect(admin_url('admin.php?page=wb-contact'));exit;
});
add_filter('acf/load_field/type=select',function($field){
    if(!is_admin() || !preg_match('/^wbc_form_(home_|contact_)?(vi|ko)$/',$field['name']) || !ml_cf_ready()) return $field;
    static $choices;
    if(!isset($choices)){
        $choices=[];
        foreach(WPCF7_ContactForm::find(['posts_per_page'=>-1,'post_status'=>'publish']) as $form) $choices[$form->id()]=$form->title().' #'.$form->id();
    }
    $field['choices']=$choices;
    return $field;
});
add_action('admin_notices',function(){
    if(($_GET['page']??'')!=='wb-contact'||!current_user_can('manage_options')) return;
    echo '<div class="notice notice-info"><h2>Biểu mẫu tư vấn</h2>';
    if(!ml_cf_ready()) echo '<p>Contact Form 7 chưa hoạt động. Kiểm tra plugin, shortcode và trạng thái kích hoạt. Website vẫn hiển thị liên hệ.</p>';
    else{
        echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
        wp_nonce_field('ml_forms');
        echo '<button class="button" name="action" value="ml_forms">Tạo biểu mẫu tư vấn MaxLab</button> <a class="button" href="#acf-group_wbc_bieu-mau-tu-van">Sử dụng biểu mẫu có sẵn</a></form>';
        foreach(['vi','ko'] as $l) foreach(['home'=>'Trang chủ','contact'=>'Liên hệ'] as $where=>$name){
            $form=ml_form($where,$l);
            $page=get_option('wb_pages')[$where]??0;
            $id=$page && wbc_pll()?pll_get_post($page,$l):0;
            echo '<p>'.esc_html($name.' '.strtoupper($l)).' · ';
            if(!$form) echo ml_option('form_'.$where,1)?'Chưa chọn hoặc form không còn hoạt động':'Đã tắt';
            else{
                echo '<a href="'.esc_url(admin_url('admin.php?page=wpcf7&post='.$form->id().'&action=edit')).'">'.esc_html($form->title()).' · Sửa</a>';
                if($id) echo ' · <a target="_blank" rel="noopener" href="'.esc_url(get_permalink($id).'#ml-form').'">Xem trước đã lưu</a>';
            }
            echo '</p>';
        }
    }
    if($src=ml_qr_src()) echo '<img width="120" alt="QR" src="'.esc_url($src).'">';
    else echo '<p>Thiếu ảnh QR hợp lệ.</p>';
    if(!wp_get_attachment_image_url(absint(ml_option('qr_image')),'full') && ml_option('qr_url',ML_QR_URL)!==ML_QR_URL) echo '<p>URL khác đích mã QR mặc định. Hãy kiểm tra lại.</p>';
    echo '</div>';
});
