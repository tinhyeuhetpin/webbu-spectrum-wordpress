<?php
defined('ABSPATH') || exit;
function wb_poly(){
    return function_exists('wbc_live') && wbc_live();
}
function wb_read($field,$id=false){
    return function_exists('wbc_field')?wbc_field($field,$id):null;
}
function wb_route_id($key){
    $id=get_option('wb_pages')[$key]??0;
    return $id && wb_poly()?pll_get_post($id,wb_lang()):$id;
}
function wb_route(){
    foreach(array_keys(wb_nav()) as $key) if(wb_route_id($key)==get_queried_object_id() && is_page()) return $key;
    return false;
}
function wb_target($lang,$id=0,$term=0){
    if(!wb_poly()) return add_query_arg('wb_lang',$lang);
    if($term){
        $other=pll_get_term($term,$lang);
        $url=$other?get_term_link((int)$other,WBC_TAX):false;
        return is_wp_error($url)?false:$url;
    }
    $other=$id?pll_get_post($id,$lang):0;
    if(!$other || get_post_status($other)!=='publish') return false;
    return get_permalink($other);
}
function wb_switch($lang){
    if(!wb_poly()) return false;
    if(is_front_page()) return wb_target($lang,get_queried_object_id())?pll_home_url($lang):false;
    $url=wb_target($lang,is_singular()?get_queried_object_id():0,is_tax(WBC_TAX)?get_queried_object_id():0);
    if(!$url) return false;
    foreach(['find','wb_p','group'] as $key){
        if(empty($_GET[$key])||!is_string($_GET[$key])) continue;
        $v=sanitize_text_field(wp_unslash($_GET[$key]));
        if($key==='group'){
            $term=wb_family(sanitize_title($v));
            $to=$term?pll_get_term($term['term_id'],$lang):0;
            if(!$to || !($translated=get_term($to,WBC_TAX)) || is_wp_error($translated)) return false;
            $v=$translated->slug;
        }
        $url=add_query_arg($key,rawurlencode($v),$url);
    }
    return $url;
}
function wb_switcher(){
    if(!wb_get('language_enabled',1) || !wb_poly()) return;
    $mode=wb_get('language_mode','flags');
    $dropdown=$mode==='dropdown';
    $size=['small'=>24,'large'=>36][wb_get('language_size')]??30;
    $label=wb_get('language_label')?:'Ngôn ngữ / 언어:';
    echo '<div class="ml-languages" role="navigation" aria-label="'.esc_attr($label).'">';
    if(wb_get('language_show_label',1)) echo '<span class="ml-label">'.esc_html($label).'</span>';
    if($dropdown){
        echo '<div class="drop"><button aria-expanded="false">'.wb_t('Tiếng Việt','한국어');
        wb_icon('down');
        echo '</button><div hidden>';
    }
    foreach(['vi'=>'Tiếng Việt','ko'=>'한국어'] as $l=>$name){
        $url=wb_switch($l);
        $hint=$name.($url?'':' · '.wb_t('Chưa có bản dịch','번역 없음'));
        $attrs=' lang="'.$l.'" title="'.esc_attr($hint).'" aria-label="'.esc_attr($hint).'"';
        if($url) echo '<a'.$attrs.' hreflang="'.$l.'"'.(wb_lang()===$l?' aria-current="page"':'').' href="'.esc_url($url).'">';
        else echo '<span role="link" aria-disabled="true"'.$attrs.'>';
        if(!$dropdown){
            $flag=$l==='vi'?'vn':'kr';
            echo '<img src="'.esc_url(get_theme_file_uri('assets/images/flags/'.$flag.'.svg')).'" width="'.$size.'" height="'.($size*2/3).'" alt="">';
        }
        if($mode==='names'||$dropdown) echo esc_html($name);
        echo $url?'</a>':'</span>';
    }
    if($dropdown) echo '</div></div>';
    echo '</div>';
}
add_action('template_redirect',function(){
    if(!wb_poly()||is_admin()||!in_array($_SERVER['REQUEST_METHOD']??'',['GET','HEAD'],true)) return;
    $lang=$_GET['wb_lang']??'';
    $explicit=in_array($lang,['vi','ko'],true);
    if(!$explicit && !isset($_GET['wb_device']) && !isset($_GET['wb_news'])) return;
    $id=is_singular()?get_queried_object_id():0;
    foreach(['wb_device','wb_news'] as $type){
        if(!isset($_GET[$type]) || !is_string($_GET[$type])) continue;
        $post=get_page_by_path(sanitize_title(wp_unslash((string)$_GET[$type])),OBJECT,$type);
        if(!$post) return;
        $id=$post->ID;
    }
    if(!$id && isset($_GET['page_id'])) $id=absint($_GET['page_id']);
    if(!$id && trim(wp_parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH),'/')==='') $id=get_option('wb_pages')['home']??0;
    if(!$id) return;
    $url=wb_target($explicit?$lang:(pll_get_post_language($id)?:'vi'),$id);
    if(!$url) return;
    foreach(['find','group','wb_p'] as $key) if(isset($_GET[$key]) && is_string($_GET[$key])) $url=add_query_arg($key,rawurlencode(sanitize_text_field(wp_unslash($_GET[$key]))),$url);
    if(wp_safe_redirect($url,302)) exit;
},-20);
