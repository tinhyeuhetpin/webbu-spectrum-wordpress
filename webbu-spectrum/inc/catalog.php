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
require_once __DIR__.'/selection.php';
function wb_catalog($news=false,$home=false,$exclude=0,$selected=[],$block=[]){
    $term='';
    $type=$news?'wb_news':'wb_device';
    $page=max(1,absint($_GET['wb_p']??1));
    $args=wb_public_args($type)+['posts_per_page'=>$exclude?3:($home?max(1,count($selected)):6),'no_found_rows'=>$home,'paged'=>$home?1:$page,'orderby'=>['menu_order'=>'ASC','date'=>'DESC','ID'=>'ASC']];
    if($exclude){
        $args['post__not_in']=[$exclude];
        if(!$news){
            $selected=array_values(array_diff(wb_valid_picks(wb_read('related',$exclude),$type),[$exclude]));
            if(!$selected && wb_tax()){
                $ids=array_column(wb_product_groups($exclude),'term_id');
                if(!$ids) return;
                $args['tax_query'][]=['taxonomy'=>'wb_product_category','terms'=>$ids];
            }elseif(!$selected && ($group=wb_meta($exclude,'group'))) $args['meta_query'][]=['key'=>'_wb_group','value'=>$group];
        }
    }
    if(!$news&&!$home){
        $group=is_tax('wb_product_category')?get_queried_object()->slug:sanitize_title(wp_unslash(is_string($_GET['group']??'')?($_GET['group']??''):'invalid'));
        $family=wb_family($group);
        if($family) $group=$family['slug'];
        $term=sanitize_text_field(wp_unslash($_GET['find']??''));
        if(!empty($family['term_id'])) $args['tax_query'][]=['taxonomy'=>'wb_product_category','terms'=>[$family['term_id']]];
        elseif($family) $args['meta_query'][]=['key'=>'_wb_group','value'=>$group];
        elseif($group!=='' || (isset($_GET['group']) && $_GET['group']!=='')) $args['post__in']=[0];
        $action=wb_poly()?wb_link('products'):esc_url(home_url('/'));
        echo '<form class="filter" action="'.$action.'">';
        if(!wb_poly()) echo '<input type="hidden" name="page_id" value="'.intval(wb_route_id('products')).'"><input type="hidden" name="wb_lang" value="'.wb_lang().'">';
        echo '<select name="group" aria-label="'.wb_t('Dòng máy','제품군').'"><option value="">'.wb_t('Tất cả dòng máy','전체 제품').'</option>';
        foreach(wb_families() as $k=>$g) echo '<option value="'.esc_attr($k).'" '.selected($group,$k,false).'>'.esc_html(wb_group($k)).'</option>';
        echo '</select><input name="find" aria-label="Model" placeholder="'.wb_t('Tên hoặc model','제품명 또는 모델').'" value="'.esc_attr($term).'"><button class="btn">'.wb_t('Tìm kiếm','검색').'</button><a href="'.wb_link('products').'">'.wb_t('Xóa lọc','초기화').'</a></form>';
    }
    if($selected){
        $args['post__in']=$selected;
        unset($args['post__not_in']);
        $args['orderby']='post__in';
    }
    $q=$term!==''?wb_find_devices($args,$term):new WP_Query($args);
    if(!$q->posts){
        if(!$exclude) echo '<p>'.wb_t('Chưa có nội dung phù hợp.','결과가 없습니다.').'</p>';
        return;
    }
    if($exclude) echo '<h2>'.($news?wb_t('Tin liên quan','관련 소식'):wb_t('Sản phẩm khác','다른 제품')).'</h2>';
    echo '<div class="grid '.($news?'articles':'machines').' '.($home&&!$exclude&&$news?'lead lead-'.count($q->posts):($news&&!$exclude?'listing':'')).'" style="--rows:'.max(1,count($q->posts)-1).'">';
    foreach($q->posts as $position=>$p){
        $id=$p->ID;
        $title=wb_title($id);
        $class='';
        if($news){
            $topic=wb_read('topic',$id)?:wb_t('Tin tức','소식');
            if($exclude || !$home) $block['show_date']=wb_get($exclude?'show_related_news_date':'show_archive_news_date',1);
            $label=implode(' · ',array_filter([($block['show_topic']??true)?$topic:'',($block['show_date']??true)?get_the_date('d/m/Y',$id):'']));
            if($home && !$exclude) $class=$position?' news-secondary':' news-featured';
        }else $label=wb_product_groups($id)[0]['display_title']??wb_t('Thiết bị','장비');
        $summary=wb_read($news?'lead':'summary',$id)?:wb_body($id);
        echo '<a class="card'.$class.'" href="'.esc_url(wb_url($id)).'">';
        wb_pic(wb_cover($id),$title,get_post_thumbnail_id($id));
        echo '<div>'.($label!==''?'<small>'.esc_html($label).'</small>':'').'<h3>'.esc_html($title).'</h3>';
        if($summary && ($block['show_excerpt']??true)) echo '<p>'.esc_html(wp_html_excerpt(strip_shortcodes(wp_strip_all_tags($summary)),118,'…')).'</p>';
        echo '<b>'.wb_t('Xem chi tiết','자세히 보기');wb_icon('next');echo '</b></div></a>';
    }
    echo '</div>';
    if(!$home) echo '<div class="pages">'.wp_kses_post(paginate_links(['base'=>add_query_arg('wb_p','%#%'),'format'=>'','prev_text'=>wb_t('Trước','이전'),'next_text'=>wb_t('Sau','다음'),'current'=>$page,'total'=>$q->max_num_pages])).'</div>';
}
