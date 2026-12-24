<?php
defined('ABSPATH') || exit;

function wb_form($where){
    if(!function_exists('ml_form') || !in_array($where,['home','contact'],true)) return false;
    if($where==='home'){
        $blocks=wb_read('blocks',get_queried_object_id());
        if(is_array($blocks)){
            if(empty(array_column($blocks,'enabled','acf_fc_layout')['contact'])) return false;
        }elseif(wb_get('hide_contact')) return false;
    }
    static $forms=[];
    return $forms[$where]??($forms[$where]=ml_form($where,wb_lang()));
}
function wb_cf_assets($enabled){
    if(is_admin() || !did_action('wp')) return $enabled;
    $post=is_singular()?get_queried_object():null;
    if($post && (has_shortcode($post->post_content,'contact-form-7') || has_block('contact-form-7/contact-form-selector',$post))) return $enabled;
    if(wb_form(wb_route())) return true;
    // Keep other integrations opt-in, including sidebars rendered by child themes.
    foreach(wp_get_sidebars_widgets() as $area=>$widgets){
        if($area==='wp_inactive_widgets' || empty($widgets) || !is_registered_sidebar($area)) continue;
        foreach($widgets as $widget){
            if(strpos($widget,'wpcf7')!==false) return $enabled;
            if(preg_match('/^(text|block|custom_html)-(\d+)$/',$widget,$m)){
                $data=get_option('widget_'.$m[1])[$m[2]]??[];
                if(strpos(wp_json_encode($data),'contact-form-7')!==false) return $enabled;
            }
        }
    }
    return apply_filters('maxlab_has_contact_form',false);
}
add_filter('wpcf7_load_js','wb_cf_assets');
add_filter('wpcf7_load_css','wb_cf_assets');
function wb_qr(){
    if(!function_exists('ml_qr_src') || !ml_option('qr_enabled',1) || !($src=ml_qr_src())) return;
    $title=ml_option('qr_title_'.wb_lang())?:wb_t('Sản phẩm MaxLab','MaxLab 제품');
    $caption=ml_option('qr_caption_'.wb_lang())?:wb_t('Quét mã QR để khám phá sản phẩm MaxLab.','QR 코드를 스캔하여 MaxLab 제품을 확인하세요.');
    $size=min(240,max(140,absint(ml_option('qr_size',160))));
    echo '<a class="ml-qr" href="'.esc_url(ml_option('qr_url')?:ML_QR_URL).'"><img src="'.esc_url($src).'" width="'.$size.'" height="'.$size.'" alt="'.esc_attr('QR · '.$title).'"><span><strong>'.esc_html($title).'</strong>'.esc_html($caption).'</span></a>';
}
function wb_consult($where,$heading='',$block=[]){
    $form=wb_form($where);
    $page=$where==='contact';
    $get=function($field,$vi,$ko){return wb_get($field.'_'.wb_lang())?:wb_t($vi,$ko);};
    echo '<div class="ml-consult'.($form?'':' without-form').'"><div>';
    if($page){
        echo '<h2>'.esc_html($get('company_title','Công ty Cổ phần Thiết bị Maxlab','Công ty Cổ phần Thiết bị Maxlab')).'</h2><strong>'.wb_t('(Đại diện tại Việt Nam)','(베트남 대표)').'</strong>';
        $text=$get('company_intro','Khám phá sự vượt trội thông qua các sản phẩm của chúng tôi. Hãy liên hệ với chúng tôi ngay hôm nay để tìm hiểu về các giải pháp hiện có và chọn ra sản phẩm phù hợp nhất với doanh nghiệp của bạn.','Maxlab의 제품과 기술을 만나보세요. 지금 문의하시면 귀사에 적합한 솔루션과 제품을 안내해 드립니다.');
    }else{
        $title=wb_get('home_heading_'.wb_lang());
        echo $title?'<h2>'.esc_html($title).'</h2>':$heading;
        $text=($block['body']??'')?:$get('consult_intro','Để lại thông tin, đội ngũ MaxLab sẽ liên hệ và tư vấn giải pháp phù hợp với nhu cầu của bạn.','연락처를 남겨 주시면 MaxLab이 적합한 솔루션을 안내해 드립니다.');
    }
    echo '<p>'.esc_html($text).'</p><div class="ml-info">';
    wb_contact($form?'consult':'');
    if($page){
        if($fax=wb_get('fax')) echo '<span>FAX · '.esc_html($fax).'</span>';
        if($url=wb_get('website')) echo '<a href="'.esc_url($url).'">'.esc_html(wp_parse_url($url,PHP_URL_HOST)).'</a>';
    }
    echo '</div>';
    if($page) wb_qr();
    elseif(!$form){
        if(!empty($block['button'])) echo '<a class="btn" href="'.esc_url($block['link']?:wb_link('contact')).'">'.esc_html($block['button']).'</a>';
        else wb_cta();
    }
    echo '</div>';
    if($form){
        echo '<div class="ml-panel" id="ml-form">';
        if($page) echo '<h2>'.esc_html($get('consult_title','Gửi yêu cầu tư vấn','상담 신청')).'</h2>';
        echo do_shortcode('[contact-form-7 id="'.absint($form->id()).'"]');
        echo '</div>';
    }
    echo '</div>';
}
