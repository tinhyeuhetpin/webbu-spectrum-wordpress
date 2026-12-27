<?php
get_header();
$id=get_queried_object_id();
$route=wb_route();
$category=wb_tax() && is_tax('wb_product_category');
$news=is_singular('wb_news');
$title=is_singular()?wb_title($id):(is_404()?'404':get_bloginfo('name'));
if($category) $title=wb_group(get_queried_object()->slug)?:single_term_title('',false);
$back=$news?'news':'products';
?>
<div class="banner"><div class="wrap"><a href="<?=wb_link('home')?>"><?=wb_nav()['home']?></a>
<?php if($news||$category) echo ' / <a href="'.wb_link($back).'">'.wb_nav()[$back].'</a>';
?>
<h1><?=esc_html($title)?></h1></div></div>
<div class="wrap band">
<?php if($category){
    $term=get_queried_object();
    if($pic=wb_family($term->slug)['banner_id']??0) wb_pic('hero',$title,$pic,true);
    echo wp_kses_post(term_description());
    wb_catalog();
}elseif(is_singular()){
the_post();
if($route==='contact') wb_consult('contact');
if($news){
    wb_pic(wb_cover($id),$title,get_post_thumbnail_id($id),true);
    if(wb_get('show_single_news_date',false)) echo '<p>'.esc_html(get_the_date('d/m/Y')).'</p>';
}
echo '<article>'.apply_filters('the_content',post_password_required()?get_the_password_form():wb_body($id)).'</article>';


if($news){
    echo '<p><a href="'.wb_link($back).'">'.wb_nav()[$back].'</a></p>';
    wb_catalog($news,true,$id);
}
if($route==='products'||$route==='news') wb_catalog($route==='news');
}else{while(have_posts()):the_post();?><h2><a href="<?=esc_url(wb_url(get_the_ID()))?>"><?=esc_html(wb_title(get_the_ID()))?></a></h2><?php endwhile;the_posts_pagination();}?>
</div><?php get_footer();?>
