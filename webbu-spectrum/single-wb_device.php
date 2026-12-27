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
$plain=wb_get('show_product_summary',1)?trim(wp_strip_all_tags(strip_shortcodes($source))):'';
$docs=wb_device_docs($id);
$sections=wb_device_sections($id,$body,$docs);
?>
<div class="ml-overview">
<?php wb_device_gallery($id,$title);?>
<div class="ml-summary">
<?php foreach(wb_product_groups($id) as $group):?>
<a class="ml-tag" href="<?=esc_url($group['url'])?>"><?=esc_html($group['display_title'])?></a>
<?php endforeach;?>
<h1><?=esc_html($title)?></h1>
<?php
$mode=wb_device_text(wb_read('certificate_mode',$id));
$default=wb_t('Có chứng nhận xuất xứ (CO) và chất lượng (CQ) chính hãng.','원산지증명서(CO) 및 품질증명서(CQ)가 제공됩니다.');
$certificate=$mode==='custom'?wb_device_text(wb_read('certificate_text',$id)):
    ($mode==='hide'||!wb_get('show_product_certificate',1)?'':wb_get('product_certificate_'.wb_lang(),$default));
if($certificate!==''):?>
<div class="ml-certificate"><?php if(wb_get('show_certificate_icon',1)):?><span aria-hidden="true">✓</span><?php endif;?><?=esc_html($certificate)?></div>
<?php endif;?>
<?php if(wb_get('show_product_facts',0)) foreach(['Model'=>strcasecmp(trim($title),$model)?$model:'',wb_t('Thương hiệu','브랜드')=>wb_read('maker',$id),wb_t('Xuất xứ','원산지')=>wb_read('origin',$id)] as $label=>$v){
    if(wb_device_text($v)!=='') echo '<div class="ml-fact">'.esc_html($label).' <strong>'.esc_html($v).'</strong></div>';
}?>
<?php if($plain!==''):?>
<div class="ml-abstract">
<p id="ml-abstract-text"><?=esc_html($plain)?></p>
<button type="button" hidden aria-controls="ml-abstract-text" aria-expanded="false" data-less="<?=wb_t('Thu gọn','접기')?>"><?=wb_t('Xem thêm','더 보기')?></button>
</div>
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
