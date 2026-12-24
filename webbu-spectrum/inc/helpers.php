<?php
defined('ABSPATH') || exit;
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('wb-font',get_theme_file_uri('assets/'.wb_lang().'.css'),[],'2.3.0','(min-width:851px)');
    wp_enqueue_script('wb-ui',get_theme_file_uri('assets/ui.js'),[],'2.3.0',true);
});
add_action('wp',function(){
    if(defined('WPSEO_VERSION')||defined('RANK_MATH_VERSION')||defined('AIOSEO_VERSION')||defined('SEOPRESS_VERSION')) return;
    remove_action('wp_head','rel_canonical');
    add_action('wp_head',function(){
        if(wb_tax() && is_tax('wb_product_category')){ $link=get_term_link(get_queried_object()); if(is_wp_error($link)) return; echo '<link rel="canonical" href="'.esc_url($link).'">';return;}
        if(!is_singular()) return;
        $desc=is_front_page()?wb_copy('hero_text',array_slice(wb_sections()['hero'],2)):wp_trim_words(wp_strip_all_tags(strip_shortcodes(wb_body(get_queried_object_id()))),30,'…');
        if(!post_password_required()) echo '<meta name="description" content="'.esc_attr($desc?:wb_title(get_queried_object_id()).' · '.get_bloginfo('name')).'">';

        $url=get_permalink(get_queried_object_id());
        foreach(['group','wb_p'] as $k) if(!empty($_GET[$k]) && is_string($_GET[$k])) $url=add_query_arg($k,sanitize_key($_GET[$k]),$url);
        if(!wb_poly()) foreach(['vi','ko'] as $l) echo '<link rel="alternate" hreflang="'.$l.'" href="'.esc_url(add_query_arg('wb_lang',$l,$url)).'">';
        echo '<link rel="canonical" href="'.esc_url(wb_poly()?$url:add_query_arg('wb_lang',wb_lang(),$url)).'">';
    });
});
function wb_nav(){
    return ['home'=>wb_t('Trang chủ','홈'),'products'=>wb_t('Sản phẩm','제품'),'news'=>wb_t('Tin tức','소식'),'contact'=>wb_t('Liên hệ','문의')];
}
function wb_link($key,$group=''){
    if($group && ($family=wb_family($group))) return esc_url($family['url']);
    $url=wb_url(wb_route_id($key));
    return esc_url($group?add_query_arg('group',$group,$url):$url);
}
function wb_icon($k){
    $paths=['globe'=>'M2 12a10 10 0 1 0 20 0 10 10 0 1 0-20 0M2 12h20M12 2q-9 10 0 20 9-10 0-20','down'=>'M6 9l6 6 6-6','next'=>'M3 12h17m-7-7 7 7-7 7','menu'=>'M2 5h20M2 12h20M2 19h20','up'=>'M5 13l7-7 7 7M12 6v15','phone'=>'M5 3h4l2 5-3 2q2 4 6 6l2-3 5 2v4q0 3-5 2Q4 17 3 6q0-3 2-3Z','email'=>'M2 5h20v14H2ZM2 5l10 8L22 5','zalo'=>'M3 17a10 9 0 1 1 5 3L2 22zM8 8h8l-8 8h8','play'=>'M7 4l12 8-12 8z'];
    echo '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="'.$paths[$k].'"/></svg>';
}
function wb_logo($dark=false){
    $vars='';
    foreach(['height'=>'h','mobile_height'=>'m','gap'=>'space'] as $key=>$v) if(wb_get($key)) $vars.='--logo-'.$v.':'.absint(wb_get($key)).'px;';
    echo '<a class="logos" style="'.esc_attr($vars).'" href="'.wb_link('home').'">';
    foreach(['brand'=>'DFAIC','company'=>wb_get('short_name')?:wb_get('name')?:wb_brand()] as $k=>$v) echo '<strong>'.(wp_get_attachment_image(absint(($dark?wb_get($k.'_dark'):0)?:wb_get($k)),'medium',false,['alt'=>$v,'loading'=>'eager'])?:esc_html($v)).'</strong>';
    echo '</a>';
}
function wb_pic($key,$alt,$id=0,$first=false){
    $a=wb_t('Minh họa · ','예시 · ').$alt;
    if($id && ($img=wp_get_attachment_image(absint($id),$first?'full':'large',false,['alt'=>$alt,'loading'=>$first?'eager':'lazy','fetchpriority'=>$first?'high':'auto']))){echo $img;return;}
    if(!preg_match('/^(hero|about|service|poster|a[1-6]|p[1-6]|oes|xrf|handheld|icpoes|icpms|libs)$/D',$key)) $key='about';
    $url=get_theme_file_uri('assets/'.$key);
    [$w,$h]=$key==='hero'?[1920,635]:(preg_match('/^(about|service|poster|a\d)$/',$key)?[504,333]:[410,305]);
    echo '<img width="'.$w.'" height="'.$h.'" alt="'.esc_attr($a).'" src="'.esc_url($url.'.webp').'" srcset="'.esc_url($url.'-sm.webp').' '.($key==='hero'?1080:280).'w, '.esc_url($url.'.webp').' '.$w.'w" sizes="'.($key==='hero'?'100vw':'(max-width:700px) 95vw, 42vw').'" '.($first?'fetchpriority="high" loading="eager"':'loading="lazy"').'>';
}
function wb_contact($mode=''){
    $phone=trim(wb_get('phone'));$z=preg_replace('/\D/','',wb_get('zalo'));$e=wb_get('email');
    foreach(['phone'=>[$phone,'tel:'.preg_replace('/[^+0-9]/','',$phone),wb_t('Gọi điện','전화')],'email'=>[is_email($e)?$e:'','mailto:'.$e,wb_t('Gửi email','이메일')],'zalo'=>[$z,'https://zalo.me/'.$z,'Zalo'],'up'=>['top','#top',wb_t('Về đầu trang','맨 위로')]] as $k=>[$value,$url,$label]){
        if($mode==='consult' && !wb_get('form_show_'.$k,1)) continue;
        if($mode==='bar' && !wb_get('topbar_show_'.$k,1)) continue;
        if(!$value||($mode==='float'?wb_get('no_'.$k):$k==='up')||($mode==='bar'&&$k==='zalo')) continue;
        echo '<a class="'.$k.'" aria-label="'.$label.'" title="'.$label.'" href="'.esc_url($url).'">';wb_icon($k);
        if($mode!=='float') echo esc_html(($k==='zalo'?'Zalo ':'').$value);
        echo '</a>';
    }
    if(!$mode || $mode==='consult'){
        foreach([wb_get(wb_lang()),wb_copy('hours',['',''])] as $v) if($v) echo '<p>'.esc_html($v).'</p>';
        if(wb_get('map')) echo '<a href="'.esc_url(wb_get('map')).'">'.wb_t('Mở bản đồ','지도 보기').'</a>';
    }
}
function wb_cta(){
    echo '<a class="btn" href="'.wb_link('contact').'">'.wb_t('Liên hệ tư vấn','상담 문의').'</a>';
}
function wb_video($block=[]){
    $url=(wb_get('movie')?wp_get_attachment_url(absint(wb_get('movie'))):false)?:(!wb_get('hide_demo')?get_theme_file_uri('demo.mp4'):'');
    if(isset($block['url'])) $url=$block['url'];
    if(!empty($block['movie'])) $url=wp_get_attachment_url($block['movie']);
    $video=!empty($block['youtube'])?$block['youtube']:(isset($block['url'])||!empty($block['movie'])?'':wb_get('youtube'));
    $embed=preg_match('~^https?://(?:www\.|m\.)?(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([\w-]{11})~',$video,$m);
    if(!$embed&&!$url) return;
    echo '<button class="player" aria-label="'.wb_t('Mở video','영상 열기').'" data-'.($embed?'youtube="'.$m[1]:'mp4="'.esc_url($url)).'">';
    wb_pic('poster','Video',($block['image']??0)?:wb_get('poster'));wb_icon('play');echo '</button>';
}

function wb_bar_style(){
    $css='--bar-height:'.min(80,max(36,(int)wb_get('topbar_height',42))).'px;';
    foreach(['background','text_color','phone_color','email_color','hover_color'] as $key){
        if($color=sanitize_hex_color(wb_get('topbar_'.$key))) $css.='--bar-'.$key.':'.$color.';';
    }
    return esc_attr($css);
}
