<?php
defined('ABSPATH') || exit;
$slides=wb_read('slides',get_queried_object_id());
if(!is_array($slides)){
    $slides=[];
    foreach(['hero','second','third'] as $s){
        if($s!=='hero'&&!wb_get($s)&&!($s==='second'&&wb_get('lab_slide'))) continue;
        $slides[]=['name'=>$s,'enabled'=>true,'desktop'=>wb_get($s),'title'=>wb_copy($s.'_title',[$title,$title]),'body'=>wb_copy($s.'_text',[$body,$body])];
    }
}
$slides=array_values(array_filter($slides,function($s){return !empty($s['enabled']);}));
?>
<section class="hero">
<?php foreach($slides as $j=>$s):
$name=($s['title']??'')?:$title;
$color=sanitize_hex_color($s['color']??'')?:'inherit';
$align=($s['align']??'')==='right'?' right':'';
$alpha=min(100,absint($s['overlay']??0))/100;
$h=$j?'h2':$tag;
?>
<div class="slide<?=$align?>" style="--ink:<?=esc_attr($color)?>;--shade:<?=$alpha?>" <?=$j?'hidden':''?>>
<?php if($j) echo '<template>';?>
<picture>
<?php if(!empty($s['mobile'])) echo '<source media="(max-width:850px)" srcset="'.esc_url(wp_get_attachment_image_url($s['mobile'],'large')).'">';
if(empty($s['desktop'])&&($s['name']??'')==='second'&&wb_get('lab_slide')) echo '<img width="1050" height="700" loading="lazy" alt="'.esc_attr($name).'" src="'.esc_url(get_theme_file_uri('lab.webp')).'">';
else wb_pic('hero',($s['alt']??'')?:$name,($s['desktop']??0)?:($block['image']??0),!$j);?>
</picture>
<?php if($j) echo '</template>';?>
<div class="wrap"><div class="pitch">
<span class="eyebrow">DFAIC &nbsp; / &nbsp; SPECTRUM</span>
<<?=$h?>><?=esc_html($name)?></<?=$h?>>
<p><?=esc_html(($s['body']??'')?:$body)?></p>
<div class="actions"><a class="btn" href="<?=!empty($s['url'])?esc_url($s['url']):wb_link('products')?>"><?=esc_html(($s['primary']??'')?:wb_t('Khám phá sản phẩm','제품 보기'))?><?php wb_icon('next');?></a>
<a class="btn" href="<?=!empty($s['link'])?esc_url($s['link']):wb_link('contact')?>"><?=esc_html(($s['secondary']??'')?:wb_t('Liên hệ tư vấn','상담 문의'))?></a></div>
</div></div></div>
<?php endforeach;if(count($slides)>1) foreach($slides as $j=>$slide) echo '<button class="pager" data-slide="'.$j.'">'.($j+1).'</button>';?>
</section>
