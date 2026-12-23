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
    if(!wb_poly()) return add_query_arg('wb_lang',$lang);
    $url=wb_target($lang,is_singular()?get_queried_object_id():0,is_tax(WBC_TAX)?get_queried_object_id():0);
    if(!$url) return false;
    foreach(['find','wb_p','group'] as $key){
        if(empty($_GET[$key])||!is_string($_GET[$key])) continue;
        $v=sanitize_text_field(wp_unslash($_GET[$key]));
        if($key==='group'){
            $term=get_term_by('slug',$v,WBC_TAX);
            $to=$term?pll_get_term($term->term_id,$lang):0;
            if(!$to) continue;
            $v=get_term($to)->slug;
        }
        $url=add_query_arg($key,rawurlencode($v),$url);
    }
    return $url;
}
function wb_switcher(){
    foreach(['vi'=>'Tiếng Việt','ko'=>'한국어'] as $l=>$name){
        $url=wb_switch($l);
        if(!$url) echo '<span lang="'.$l.'" aria-disabled="true">'.$name.' · '.wb_t('Chưa có bản dịch','번역 없음').'</span>';
        else echo '<a lang="'.$l.'" aria-current="'.(wb_lang()===$l?'true':'false').'" href="'.esc_url($url).'">'.$name.'</a>';
    }
}
add_action('template_redirect',function(){
    if(!wb_poly()||is_admin()||!in_array($_SERVER['REQUEST_METHOD']??'',['GET','HEAD'],true)) return;
    $lang=$_GET['wb_lang']??'';
    $explicit=in_array($lang,['vi','ko'],true);
    if(!$explicit && !isset($_GET['wb_device']) && !isset($_GET['wb_news'])) return;
    $id=is_singular()?get_queried_object_id():0;
    foreach(['wb_device','wb_news'] as $type){
        if(!isset($_GET[$type])) continue;
        $post=get_page_by_path(sanitize_title(wp_unslash((string)$_GET[$type])),OBJECT,$type);
        if(!$post) return;
        $id=$post->ID;
    }
    if(!$id && isset($_GET['page_id'])) $id=absint($_GET['page_id']);
    if(!$id && trim(wp_parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH),'/')==='') $id=get_option('wb_pages')['home']??0;
    if(!$id) return;
    $url=wb_target($explicit?$lang:(pll_get_post_language($id)?:'vi'),$id);
    if(!$url) return;
    foreach(['find','group','wb_p'] as $key) if(isset($_GET[$key])) $url=add_query_arg($key,rawurlencode(sanitize_text_field(wp_unslash($_GET[$key]))),$url);
    if(wp_safe_redirect($url,302)) exit;
},-20);
function wb_terms(){
    static $cache=[];
    if(!wb_poly()) return [];
    $l=wb_lang();
    if(!isset($cache[$l])){
        $terms=get_terms(['taxonomy'=>WBC_TAX,'hide_empty'=>false,'lang'=>$l]);
        if(is_wp_error($terms)) return [];
        usort($terms,function($a,$b){return (int)get_term_meta($a->term_id,'wbc_sort',true)<=>(int)get_term_meta($b->term_id,'wbc_sort',true);});
        $cache[$l]=array_column($terms,null,'slug');
    }
    return $cache[$l];
}
function wb_families($home=false){
    $out=[];
    $base=wb_groups();
    foreach(wb_terms() as $slug=>$term){
        if($home && get_term_meta($term->term_id,'wbc_visible',true)==='0') continue;
        $key=get_term_meta($term->term_id,'_wbc_key',true);
        $out[$slug]=[$base[$key][0]??$term->name,$term->name,$term->name,$term->description,$term->description,$key,get_term_meta($term->term_id,'wbc_picture',true)];
    }
    return wb_poly()?$out:$base;
}
function wb_related_ids($selection){
    $ids=[];
    foreach((array)$selection as $id){
        $id=absint($id);
        if($id && wb_poly()) $id=pll_get_post($id,wb_lang());
        if($id && get_post_status($id)==='publish') $ids[]=$id;
    }
    return array_values(array_unique($ids));
}
