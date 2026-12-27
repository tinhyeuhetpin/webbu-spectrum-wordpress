<?php
defined('ABSPATH') || exit;
get_header();
the_post();
$id=get_the_ID();
$title=wb_title($id);
?>
<div class="banner ml-crumb"><div class="wrap">
<a href="<?=wb_link('home')?>"><?=wb_nav()['home']?></a> / <a href="<?=wb_link('products')?>"><?=wb_nav()['products']?></a>
</div></div>
<div class="wrap ml-product">
<?php if(post_password_required()): ?>
<h1><?=esc_html($title)?></h1>
<?=get_the_password_form()?>
<?php else:
$body=wb_body($id);
$model=wb_device_text(wb_device_value($id,'model','model'));
$source=wb_device_text(wb_read('summary',$id));
if($source==='') $source=trim(get_post_field('post_excerpt',$id,'raw'));
$plain=wp_strip_all_tags(strip_shortcodes($source!==''?$source:$body));
$short=wp_trim_words($plain,44,'…');
if($source==='' && $short===$plain && strpos($plain,'. ')!==false) $short=explode('. ',$plain,2)[0].'.';
if(mb_strlen($short)>360) $short=mb_substr($short,0,355).'…';
$extended=mb_substr($short,-1)==='…' && $short!==$plain;
$docs=wb_device_docs($id);
$sections=wb_device_sections($id,$body,$extended && trim($body)!==$source?$source:'',$docs);
?>
<div class="ml-overview">
<?php wb_device_gallery($id,$title);?>
<div class="ml-summary">
<?php foreach(wb_product_groups($id) as $group):?>
<a class="ml-tag" href="<?=esc_url($group['url'])?>"><?=esc_html($group['display_title'])?></a>
<?php endforeach;?>
<h1><?=esc_html($title)?></h1>
<?php foreach(['Model'=>strcasecmp(trim($title),$model)?$model:'',wb_t('Thương hiệu','브랜드')=>wb_read('maker',$id),wb_t('Xuất xứ','원산지')=>wb_read('origin',$id)] as $label=>$v){
    if(wb_device_text($v)!=='') echo '<div class="ml-fact">'.esc_html($label).' <strong>'.esc_html($v).'</strong></div>';
}?>
<?php if($short!==''):?>
<p><?=esc_html($short)?> <?php if($extended && isset($sections['description'])):?><a href="#product-description"><?=wb_t('Xem đầy đủ','더 보기')?></a><?php endif;?></p>
<?php endif;?>
<div class="ml-buttons"><?php wb_cta();
foreach($docs as $doc) if($doc['kind']==='catalogue'){
    echo '<a class="btn ml-download" data-ml-doc="catalogue" href="'.esc_url($doc['url']).'">'.wb_t('Tải catalogue','카탈로그 다운로드').'</a>';
    break;
}?></div>
<?php if($phone=wb_get('phone')):?><a class="ml-call" href="tel:<?=esc_attr(preg_replace('/[^+0-9]/','',$phone))?>"><?php wb_icon('phone');?> <?=esc_html($phone)?></a><?php endif;?>
</div></div>
<?php if(count($sections)>1):?>
<div class="ml-jumps" role="navigation" aria-label="<?=wb_t('Nội dung sản phẩm','제품 정보')?>">
<?php foreach($sections as $key=>[$label]):?><a href="#product-<?=$key?>"><?=$label?></a><?php endforeach;?>
</div>
<?php endif;?>
<?php foreach($sections as $key=>[$label,$html]):?>
<section id="product-<?=$key?>" class="ml-section">
<h2 id="title-<?=$key?>"><?=$label?></h2>
<div class="ml-copy"><?=$html?></div>
</section>
<?php endforeach;?>
<div class="ml-end"><?php wb_cta();?><a href="<?=wb_link('products')?>"><?=wb_t('Xem tất cả sản phẩm','전체 제품')?> →</a></div>
<?php wb_catalog(false,true,$id); endif;?>
</div>
<?php get_footer(); ?>
