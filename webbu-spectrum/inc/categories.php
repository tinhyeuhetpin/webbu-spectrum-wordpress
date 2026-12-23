<?php
defined('ABSPATH') || exit;
function wb_tax(){
    return taxonomy_exists('wb_product_category');
}
function wb_families(){
    static $cache=[];
    $lang=wb_lang();
    $key=$lang.':'.wp_cache_get_last_changed('terms').':'.did_action('updated_term_meta').':'.did_action('added_term_meta').':'.did_action('deleted_term_meta');
    if(isset($cache[$key])) return $cache[$key];
    $base=wb_groups();
    $out=[];
    if(wb_tax()){
        $args=['taxonomy'=>'wb_product_category','hide_empty'=>false];
        if(wb_poly()) $args['lang']=$lang;
        $terms=get_terms($args);
        if(is_wp_error($terms)) return [];
        $map=get_option('wbc_categories',[]);
        $languages=[];
        foreach($map as $pair) foreach($pair as $l=>$id) $languages[$id]=$l;
        if(!function_exists('pll_get_term_language') && get_option('wbc_schema')){
            // Read existing Polylang relationships only while the taxonomy API is unavailable.
            global $wpdb;
            $rows=$wpdb->get_results($wpdb->prepare("SELECT r.object_id, l.slug FROM {$wpdb->term_relationships} r
                INNER JOIN {$wpdb->term_taxonomy} t ON t.term_taxonomy_id=r.term_taxonomy_id
                INNER JOIN {$wpdb->terms} l ON l.term_id=t.term_id WHERE t.taxonomy=%s",'term_language'));
            foreach($rows as $row) $languages[$row->object_id]=preg_replace('/^pll_/','',$row->slug);
        }
        if($terms) update_termmeta_cache(wp_list_pluck($terms,'term_id'));
        foreach($terms as $term){
            $id=$term->term_id;
            $meta=function($name)use($id){return get_term_meta($id,'wbc_'.$name,true);};
            $language=function_exists('pll_get_term_language')?pll_get_term_language($id):($meta('language')?:($languages[$id]??'vi'));
            if(($language?:'vi')!==$lang) continue;
            $url=get_term_link($term);
            if(is_wp_error($url)) continue;
            $legacy=get_term_meta($id,'_wbc_key',true);
            $label=metadata_exists('term',$id,'wbc_short_label')?$meta('short_label'):($base[$legacy][0]??'');
            $out[$term->slug]=['term_id'=>$id,'slug'=>$term->slug,'name'=>$term->name,'short_label'=>$label,
                'display_title'=>$meta('display_title')?:$term->name,'description'=>$term->description,
                'short_description'=>$meta('short_description')?:wp_strip_all_tags($term->description),
                'image_id'=>absint($meta('picture')),'banner_id'=>absint($meta('banner')),'sort'=>(int)$meta('sort'),
                'visible'=>$meta('visible')!=='0','show_label'=>$meta('show_label')!=='0','url'=>$url,
                'language'=>$lang,'legacy'=>$legacy,'count'=>$term->count];
        }
        // Include parents of non-empty children without loading all product relationships.
        $parents=wp_list_pluck($terms,'parent','term_id');
        $slugs=wp_list_pluck($terms,'slug','term_id');
        foreach($out as $family){
            if(!$family['count']) continue;
            $parent=$parents[$family['term_id']]??0;
            while($parent && isset($slugs[$parent],$out[$slugs[$parent]]) && !$out[$slugs[$parent]]['count']){
                $out[$slugs[$parent]]['count']=1;
                $parent=$parents[$parent]??0;
            }
        }
        uasort($out,function($a,$b){
            return ($a['sort']<=>$b['sort'])?:strnatcasecmp($a['name'],$b['name'])?:($a['term_id']<=>$b['term_id']);
        });
        if($terms || get_option('wbc_schema')) return $cache[$key]=$out;
    }
    foreach($base as $slug=>$row){
        $name=wb_copy($slug,[$row[1],$row[2]]);
        $out[$slug]=['term_id'=>0,'slug'=>$slug,'name'=>$name,'short_label'=>$row[0],'display_title'=>$name,
            'short_description'=>wb_copy($slug.'_desc',array_slice($row,3)),'image_id'=>wb_get($slug.'_pic'),
            'visible'=>true,'show_label'=>true,'url'=>add_query_arg('group',$slug,wb_url(wb_route_id('products'))),
            'legacy'=>$slug,'language'=>$lang,'count'=>1];
    }
    return $cache[$key]=$out;
}
function wb_family($slug){
    $all=wb_families();
    if(isset($all[$slug])) return $all[$slug];
    foreach($all as $g) if($slug!=='' && $g['legacy']===$slug) return $g;
    return null;
}
function wb_product_groups($id){
    if(!wb_tax()) return array_filter([wb_family(wb_meta($id,'group'))]);
    $terms=get_the_terms($id,'wb_product_category');
    if(!$terms || is_wp_error($terms)) return [];
    return array_values(array_intersect_key(wb_families(),array_flip(wp_list_pluck($terms,'slug'))));
}
function wb_home_groups($block){
    $all=wb_families();
    if(($block['selection_mode']??'')!=='manual'){
        return array_filter($all,function($g)use($block){
            return $g['visible'] && ($g['count'] || ($block['show_empty_categories']??true));
        });
    }
    $by_id=array_column($all,null,'term_id');
    $out=[];
    foreach(($block['cards']??[])?:[] as $row){
        $id=absint($row['category']??0);
        if(!$id || empty($row['enabled']) || !isset($by_id[$id]) || isset($out[$id])) continue;
        $g=$by_id[$id];
        foreach(['short_label','display_title','short_description'] as $field){
            if(trim($row[$field]??'')!=='') $g[$field]=$row[$field];
        }
        if(!empty($row['image'])) $g['image_id']=$row['image'];
        if(in_array($row['label_mode']??'',['show','hide'],true)) $g['show_label']=$row['label_mode']==='show';
        $out[$id]=$g;
    }
    return $out;
}
function wb_group_card($g,$block){
    $title=$g['display_title'];
    echo '<a class="family" href="'.esc_url($g['url']).'"><div>';
    if(($block['show_labels']??true) && $g['show_label'] && $g['short_label']!=='' && strcasecmp($g['short_label'],$title)!==0){
        echo '<b>'.esc_html($g['short_label']).'</b>';
    }
    echo '<h3>'.esc_html($title).'</h3>';
    if(($block['show_descriptions']??true) && $g['short_description']!=='') echo '<p>'.esc_html($g['short_description']).'</p>';
    wb_icon('next');
    echo '</div>';
    if($g['image_id'] || $g['legacy']) wb_pic($g['legacy'],$title,$g['image_id']);
    echo '</a>';
}
