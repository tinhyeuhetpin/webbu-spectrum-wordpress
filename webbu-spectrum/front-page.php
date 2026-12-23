<?php
if(!is_page()||get_queried_object_id()!= (get_option('wb_pages')['home']??0)){require __DIR__.'/index.php';return;}
get_header();
$sections=wb_sections();
$i=0;$wb_order=[];
foreach($sections as $k=>$row) {++$i;$wb_order[$k]=wb_get('order_'.$k)?:10*$i;}
asort($wb_order,SORT_NUMERIC);
$first=true;
foreach($wb_order as $k=>$position):
    if(wb_get('hide_'.$k)||($k==='video' && wb_get('hide_demo') && !wb_get('movie') && !wb_get('youtube'))) continue;
    $r=$sections[$k];
    $title=wb_copy($k.'_title',$r);
    $body=isset($r[2])?wb_copy($k.'_text',array_slice($r,2)):'';
    $tag=$first?'h1':'h2';
    $first=false;
    $heading='<'.$tag.'>'.esc_html($title).'</'.$tag.'>';
    if($k==='hero'):
        $slides=['hero'=>$title];
        foreach(['second','third'] as $s) if(wb_get($s)||($s==='second'&&wb_get('lab_slide'))) $slides[$s]=wb_copy($s.'_title',[$title,$title]); ?>
<section class="hero">
<?php foreach($slides as $s=>$name):?>
<div class="slide" <?=$s==='hero'?'':'hidden'?>>
<?php if($s==='second'&&!wb_get($s)) echo '<img width="1050" height="700" loading="lazy" alt="'.esc_attr($name).'" src="'.esc_url(get_theme_file_uri('lab.webp')).'">';
else wb_pic('hero',$name,wb_get($s),$s==='hero');?>
<div class="wrap"><div class="pitch">
<span class="eyebrow">DFAIC &nbsp; / &nbsp; SPECTRUM</span>
<?=$s==='hero'?$heading:'<h2>'.esc_html($name).'</h2>'?>
<p><?=esc_html($s==='hero'?$body:wb_copy($s.'_text',[$body,$body]))?></p>
<div class="actions"><a class="btn" href="<?=wb_link('products')?>"><?=wb_t('Khám phá sản phẩm','제품 보기')?><?php wb_icon('next');?></a><?php wb_cta();?></div>
</div></div></div>
<?php endforeach;if(count($slides)>1) foreach(array_keys($slides) as $j=>$slide) echo '<button class="pager" data-slide="'.$j.'">'.($j+1).'</button>';?>
</section>
<?php continue;endif;?>
<section class="band <?=$k?>"><div class="wrap">
<?php if(in_array($k,['about','service','solutions','video'])):?>
<div class="split">
<?php if($k==='video') wb_video(); elseif($k==='solutions'&&!wb_get($k)) echo '<img width="1050" height="700" loading="lazy" src="'.esc_url(get_theme_file_uri('lab.webp')).'" alt="'.esc_attr($title).'">';
else wb_pic($k,$title,wb_get($k));?>
<div><?=$heading?>
<?php foreach(explode("\n",$body) as $line){
    $bits=explode('|',$line,2);
    if(isset($bits[1])) echo '<h3>'.esc_html($bits[0]).'</h3>';
    echo '<p>'.esc_html(end($bits)).'</p>';
}
if($k==='about'){echo '<strong>'.nl2br(esc_html(wb_copy('stats',['','']))).'</strong>';wb_cta();}?>
</div></div>
<?php elseif($k==='groups'):?>
<?=$heading?><div class="grid">
<?php foreach(wb_groups() as $key=>$g):?>
<a class="family" href="<?=wb_link('products',$key)?>">
<div><b><?=$g[0]?></b><h3><?=esc_html(wb_copy($key,[$g[1],$g[2]]))?></h3><p><?=esc_html(wb_copy($key.'_desc',array_slice($g,3)))?></p><?php wb_icon('next');?></div>
<?php wb_pic($key,wb_group($key),wb_get($key.'_pic'));?></a>
<?php endforeach;?></div>
<?php elseif($k==='contact'): echo $heading;wb_contact();wb_cta();
else: ?>
<div class="row"><?=$heading?><a href="<?=wb_link($k)?>"><?=wb_t('Xem tất cả','전체 보기')?><?php wb_icon('next');?></a></div>
<?php wb_catalog($k==='news',true);endif;?>
</div></section>
<?php endforeach;get_footer();?>

