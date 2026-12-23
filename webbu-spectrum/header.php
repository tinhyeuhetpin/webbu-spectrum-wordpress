<!doctype html>
<html lang="<?=wb_lang()?>"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?></head><body <?php body_class(); ?> id="top">
<?php wp_body_open(); ?>
<div class="bar <?=!wb_get('topbar_enabled',1)?'bar-off':(!wb_get('topbar_mobile_enabled',1)?'bar-mobile-off':'')?>" style="<?=wb_bar_style()?>"><div class="wrap row">
<span><?=esc_html(wb_get(wb_t('topbar_text','topbar_text_ko'))?:wb_t('Thiết bị phân tích quang phổ','분광 분석 장비'))?></span>
<?php wb_contact('bar'); ?>
<div class="drop"><button aria-expanded="false"><?php wb_icon('globe');echo wb_t('Tiếng Việt','한국어');wb_icon('down');?></button>
<div hidden><?php wb_switcher();?></div></div>
</div></div>
<header><div class="wrap row"><?php wb_logo(); ?>
<button class="toggle" aria-expanded="false" aria-label="Menu"><?php wb_icon('menu');?></button>
<nav><?php foreach(wb_nav() as $k=>$v): ?>
<div class="drop"><a <?=wb_route()===$k||($k==='products'&&(is_tax('wb_product_category')||is_singular('wb_device')))||($k==='news'&&is_singular('wb_news'))?'aria-current="page"':''?> href="<?=wb_link($k)?>"><?=$v?></a>
<?php if($k==='products'): ?><button aria-label="<?=wb_t('Danh mục','제품 분류')?>" aria-expanded="false"><?php wb_icon('down');?></button>
<div hidden><?php foreach(wb_families() as $key=>$g) echo '<a href="'.wb_link('products',$key).'">'.esc_html(wb_group($key)).'</a>';?></div>
<?php endif;?></div><?php endforeach;?>
<?php if(!wb_get('topbar_enabled',1)||!wb_get('topbar_mobile_enabled',1)):?>
<div class="drop <?=wb_get('topbar_enabled',1)?'mobile-language':''?>"><button aria-expanded="false"><?=wb_t('Tiếng Việt','한국어')?><?php wb_icon('down');?></button><div hidden><?php wb_switcher();?></div></div>
<?php endif;?></nav>
</div></header><main>
