<?php
defined('ABSPATH') || exit;
function wb_meta($id,$k){
    return get_post_meta($id,'_wb_'.$k,true);
}
function wb_body($id){
    if(wb_poly()) return get_post_field('post_content',$id);
    return wb_t('',wb_meta($id,'body'))?:get_post_field('post_content',$id);
}
function wb_cover($id){
    $k=wb_meta($id,'sample');
    return ['d1'=>'xrf','d2'=>'oes','d3'=>'icpms','n1'=>'a4','n2'=>'a3','p7'=>'oes','p8'=>'handheld','p9'=>'libs'][$k]??($k?:wb_meta($id,'group'));
}
function wb_catalog($news=false,$home=false,$exclude=0,$selected=[]){
    $type=$news?'wb_news':'wb_device';
    $page=max(1,absint($_GET['wb_p']??1));
    $args=['post_type'=>$type,'post_status'=>'publish','posts_per_page'=>$exclude?3:($home&&$news?4:6),'no_found_rows'=>$home,'paged'=>$home?1:$page,'orderby'=>['menu_order'=>'ASC','date'=>'DESC','ID'=>'ASC']];
    if($exclude){
        $args['post__not_in']=[$exclude];
        $group=wb_meta($exclude,'group');
        if(!$news && wb_poly()){
            $selected=wb_read('related',$exclude);
            $group=false;
            if(!$selected){
                $ids=wp_get_object_terms($exclude,WBC_TAX,['fields'=>'ids']);
                if(!$ids||is_wp_error($ids)) return;
                $args['tax_query'][]=['taxonomy'=>WBC_TAX,'terms'=>$ids];
            }
        }
        if(!$news && $group) $args['meta_query'][]=['key'=>'_wb_group','value'=>$group];
    }
    if(!$news&&!$home){
        $group=wb_poly() && is_tax(WBC_TAX)?get_queried_object()->slug:sanitize_title($_GET['group']??'');
        if(wb_poly() && isset(wbc_groups()[$group])) $group.='-'.wb_lang();
        $term=sanitize_text_field(wp_unslash($_GET['find']??''));
        if(isset(wb_terms()[$group])) $args['tax_query'][]=['taxonomy'=>WBC_TAX,'terms'=>[wb_terms()[$group]->term_id]];
        elseif(isset(wb_groups()[$group])) $args['meta_query'][]=['key'=>'_wb_group','value'=>$group];
        if($term!==''){
            $ids=get_posts(['post_type'=>$type,'s'=>$term,'search_columns'=>['post_title'],'fields'=>'ids','numberposts'=>-1]);
            $matches=get_posts(['post_type'=>$type,'fields'=>'ids','numberposts'=>-1,'meta_query'=>['relation'=>'OR',['key'=>'wbc_model','value'=>$term,'compare'=>'LIKE'],['key'=>'_wb_title','value'=>$term,'compare'=>'LIKE'],['key'=>'_wb_model','value'=>$term,'compare'=>'LIKE']]]);
            $args['post__in']=array_merge($ids,$matches)?:[0];
        }
        $action=wb_poly()?wb_link('products'):esc_url(home_url('/'));
        echo '<form class="filter" action="'.$action.'">';
        if(!wb_poly()) echo '<input type="hidden" name="page_id" value="'.intval(wb_route_id('products')).'"><input type="hidden" name="wb_lang" value="'.wb_lang().'">';
        echo '<select name="group" aria-label="'.wb_t('Dòng máy','제품군').'"><option value="">'.wb_t('Tất cả dòng máy','전체 제품').'</option>';
        foreach(wb_families() as $k=>$g) echo '<option value="'.$k.'" '.selected($group,$k,false).'>'.esc_html(wb_group($k)).'</option>';
        echo '</select><input name="find" aria-label="Model" placeholder="'.wb_t('Tên hoặc model','제품명 또는 모델').'" value="'.esc_attr($term).'"><button class="btn">'.wb_t('Tìm kiếm','검색').'</button></form>';
    }
    if(wb_poly()) $args['lang']=wb_lang();
    if($selected){
        $args['post__in']=wb_related_ids($selected)?:[0];
        $args['orderby']='post__in';
    }elseif(!$news && $home && !$exclude && wb_poly()){
        $picks=get_posts(['post_type'=>'wb_device','fields'=>'ids','lang'=>wb_lang(),'suppress_filters'=>false,
            'meta_query'=>[['key'=>'wbc_featured','value'=>1],['relation'=>'OR',
                'priority'=>['key'=>'wbc_priority','compare'=>'EXISTS','type'=>'NUMERIC'],
                ['key'=>'wbc_priority','compare'=>'NOT EXISTS']]],
            'numberposts'=>6,'orderby'=>['priority'=>'ASC','menu_order'=>'ASC','ID'=>'ASC']]);
        if($picks){$args['post__in']=$picks;$args['orderby']='post__in';}
    }
    $q=new WP_Query($args);
    if(!$q->posts && $exclude && isset($args['meta_query'])){
        unset($args['meta_query']);
        $q=new WP_Query($args);
    }
    if(!$q->posts){
        if(!$exclude) echo '<p>'.wb_t('Chưa có nội dung phù hợp.','결과가 없습니다.').'</p>';
        return;
    }
    if($exclude) echo '<h2>'.($news?wb_t('Tin liên quan','관련 소식'):wb_t('Sản phẩm khác','다른 제품')).'</h2>';
    echo '<div class="grid '.($news?'articles':'machines').' '.($home&&!$exclude&&$news?'lead':($news&&!$exclude?'listing':'')).'">';
    foreach($q->posts as $p){
        $id=$p->ID;
        $key=wb_meta($id,'group');
        $title=wb_title($id);
        $label=$news?wb_t('Kiến thức','기술 자료').' · '.get_the_date('d/m/Y',$id):(isset(wb_groups()[$key])?wb_group($key):wb_t('Thiết bị','장비'));
        if(wb_poly()&&!$news){
            $terms=get_the_terms($id,WBC_TAX);
            $label=$terms&&!is_wp_error($terms)?$terms[0]->name:wb_t('Thiết bị','장비');
        }
        if($news && wb_read('topic',$id)) $label=wb_read('topic',$id).' · '.get_the_date('d/m/Y',$id);
        $summary=wb_read($news?'lead':'summary',$id)?:wb_body($id);
        echo '<a class="card" href="'.esc_url(wb_url($id)).'">';
        wb_pic(wb_cover($id),$title,get_post_thumbnail_id($id));
        echo '<div><small>'.esc_html($label).'</small><h3>'.esc_html($title).'</h3><p>'.esc_html(wp_html_excerpt(strip_shortcodes(wp_strip_all_tags(post_password_required($id)?'':$summary)),118,'…')).'</p><b>'.wb_t('Xem chi tiết','자세히 보기');wb_icon('next');echo '</b></div></a>';
    }
    echo '</div>';
    if(!$home) echo '<div class="pages">'.wp_kses_post(paginate_links(['base'=>add_query_arg('wb_p','%#%'),'format'=>'','prev_text'=>wb_t('Trước','이전'),'next_text'=>wb_t('Sau','다음'),'current'=>$page,'total'=>$q->max_num_pages])).'</div>';
}
