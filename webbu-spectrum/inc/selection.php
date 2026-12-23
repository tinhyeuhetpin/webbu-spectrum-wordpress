<?php
defined('ABSPATH') || exit;
function wb_public_args($type){
    $args=['post_type'=>$type,'post_status'=>'publish','has_password'=>false,'ignore_sticky_posts'=>true,'suppress_filters'=>false];
    if(wb_poly()) $args['lang']=wb_lang();
    elseif(get_option('wbc_schema')){
        // Polylang can be temporarily offline. Keep using its stored language relationships.
        if(taxonomy_exists('language')) $args['tax_query'][]=['taxonomy'=>'language','field'=>'slug','terms'=>[wb_lang()]];
        else $args['wb_offline_language']=wb_lang();
    }
    return $args;
}
add_filter('posts_where',function($where,$query){
    $lang=$query->get('wb_offline_language');
    if(!in_array($lang,['vi','ko'],true) || !in_array($query->get('post_type'),['wb_news','wb_device'],true) || function_exists('pll_get_post_language')) return $where;
    global $wpdb;
    return $where.$wpdb->prepare(" AND EXISTS (SELECT 1 FROM {$wpdb->term_relationships} r
        JOIN {$wpdb->term_taxonomy} t ON t.term_taxonomy_id=r.term_taxonomy_id
        JOIN {$wpdb->terms} l ON l.term_id=t.term_id
        WHERE r.object_id={$wpdb->posts}.ID AND t.taxonomy='language' AND l.slug=%s)",$lang);
},10,2);
function wb_valid_picks($ids,$type){
    $valid=[];
    foreach((array)$ids as $id){
        $id=absint($id);
        if(!$id || isset($valid[$id])) continue;
        $p=get_post($id);
        if(!$p || $p->post_type!==$type || $p->post_status!=='publish' || $p->post_password) continue;
        if(wb_poly() && pll_get_post_language($id)!==wb_lang()) continue;
        $valid[$id]=$id;
    }
    return array_values($valid);
}
function wb_latest($type,$limit,$except=[],$featured=false){
    if($limit<1) return [];
    $args=wb_public_args($type)+['fields'=>'ids','numberposts'=>$limit,'post__not_in'=>$except,'orderby'=>['date'=>'DESC','ID'=>'DESC']];
    if($featured){
        $args['meta_query'][]=['key'=>'wbc_featured','value'=>1];
        $args['meta_query'][]=['relation'=>'OR','priority'=>['key'=>'wbc_priority','compare'=>'EXISTS','type'=>'NUMERIC'],['key'=>'wbc_priority','compare'=>'NOT EXISTS']];
        $args['orderby']=['priority'=>'ASC','menu_order'=>'ASC']+$args['orderby'];
    }
    return get_posts($args);
}
function wb_home_picks($b,$news){
    $type=$news?'wb_news':'wb_device';
    $legacy=wb_valid_picks($b['selected']??[],$type);
    if($news){
        $limit=min(12,absint($b['secondary_count']??3));
        $main=wb_valid_picks([$b['featured_news']??0],$type);
        if(!$main && empty($b['secondary_mode']) && $legacy) $main=[array_shift($legacy)];
        if(!$main) $main=wb_latest($type,1);
        if(!$main) return [];
        $manual=($b['secondary_mode']??($legacy?'manual':'automatic'))==='manual';
        $ids=$manual?array_diff(wb_valid_picks($b['secondary_news']??$legacy,$type),$main):[];
        if(!$manual || !empty($b['fill'])) $ids=array_merge($ids,wb_latest($type,$limit-count($ids),array_merge($main,$ids)));
        return array_merge($main,array_slice($ids,0,$limit));
    }
    $limit=max(1,min(48,absint($b['count']??6)));
    $manual=($b['selection_mode']??($legacy?'manual':'automatic'))==='manual';
    $ids=$manual?$legacy:wb_latest($type,$limit,[],true);
    if($b['fill']??!$manual) $ids=array_merge($ids,wb_latest($type,$limit-count($ids),$ids));
    return array_slice($ids,0,$limit);
}
function wb_find_devices($args,$term){
    $query=new WP_Query();
    $filter=function($where,$current)use($query,$term){
        if($current!==$query) return $where;
        global $wpdb;
        $like='%'.$wpdb->esc_like($term).'%';
        $keys=wb_poly()?"'wbc_model','_wb_model'":"'wbc_model','_wb_model','_wb_title'";
        return $where.$wpdb->prepare(" AND ({$wpdb->posts}.post_title LIKE %s OR EXISTS (
            SELECT 1 FROM {$wpdb->postmeta} ml WHERE ml.post_id={$wpdb->posts}.ID
            AND ml.meta_key IN ($keys) AND ml.meta_value LIKE %s))",$like,$like);
    };
    add_filter('posts_where',$filter,10,2);
    try{$query->query($args);}finally{remove_filter('posts_where',$filter,10);}
    return $query;
}
