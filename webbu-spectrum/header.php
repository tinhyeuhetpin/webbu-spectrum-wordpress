<!doctype html>
<html lang="<?=wb_lang()?>"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?></head><body <?php body_class(); ?> id="top">
<?php wp_body_open(); ?>
<div class="bar"><div class="wrap row">
<span><?=wb_t('Thiết bị phân tích quang phổ','분광 분석 장비')?></span>
<?php wb_contact('bar'); ?>
<div class="drop"><button aria-expanded="false"><?php wb_icon('globe');echo wb_t('Tiếng Việt','한국어');wb_icon('down');?></button>
<div hidden><?php foreach(['vi'=>'Tiếng Việt','ko'=>'한국어'] as $l=>$name) echo '<a lang="'.$l.'" aria-current="'.(wb_lang()===$l?'true':'false').'" href="'.esc_url(add_query_arg('wb_lang',$l)).'">'.$name.'</a>';?></div></div>
</div></div>
<header><div class="wrap row"><?php wb_logo(); ?>
<button class="toggle" aria-expanded="false" aria-label="Menu"><?php wb_icon('menu');?></button>
<nav><?php foreach(wb_nav() as $k=>$v): ?>
<div class="drop"><a href="<?=wb_link($k)?>"><?=$v?></a>
<?php if($k==='products'): ?><button aria-label="<?=wb_t('Danh mục','제품 분류')?>" aria-expanded="false"><?php wb_icon('down');?></button>
<div hidden><?php foreach(wb_groups() as $key=>$g) echo '<a href="'.wb_link('products',$key).'">'.esc_html(wb_group($key)).'</a>';?></div>
<?php endif;?></div><?php endforeach;?></nav>
</div></header><main>

