<?php
if(wb_route()!=='home'){require __DIR__.'/index.php';return;}
get_header();
$sections=wb_sections();
$i=0;$wb_order=[];
foreach($sections as $k=>$row) {++$i;$wb_order[$k]=wb_get('order_'.$k)?:10*$i;}
asort($wb_order,SORT_NUMERIC);
$sections['stats']=['Số liệu','통계'];
$blocks=wb_read('blocks',get_queried_object_id());
$custom=is_array($blocks);
if($custom) $wb_order=array_column($blocks,null,'acf_fc_layout');
$first=true;
foreach($wb_order as $k=>$position):
    if(!isset($sections[$k])) continue;
    $block=$custom?$position:[];
    if(($custom?empty($block['enabled']):wb_get('hide_'.$k))||($k==='video' && wb_get('hide_demo') && !wb_get('movie') && !wb_get('youtube'))) continue;
    $r=$sections[$k];
    $title=wb_copy($k.'_title',$r);
    $body=isset($r[2])?wb_copy($k.'_text',array_slice($r,2)):'';
    if($custom){
        $title=$block['title']?:$r[wb_lang()==='vi'?0:1];
        $body=$block['body']??'';
    }
    $tag=$first?'h1':'h2';
    $first=false;
    $heading='<'.$tag.'>'.esc_html($title).'</'.$tag.'>';
    if($k==='hero'){require __DIR__.'/inc/banner.php';continue;}?>
<section class="band <?=$k?>"><div class="wrap">
<?php if(in_array($k,['about','service','solutions','video'])):?>
<div class="split">
<?php if($k==='video') wb_video($block); elseif($k==='solutions'&&empty($block['image'])&&!wb_get($k)) echo '<img width="1050" height="700" loading="lazy" src="'.esc_url(get_theme_file_uri('lab.webp')).'" alt="'.esc_attr($title).'">';
else wb_pic($k,$title,$block['image']??wb_get($k));?>
<div><?=$heading?>
<?php foreach($block['items']??[] as $item){
    if(!empty($item['image'])) wb_pic('about',$item['title'],$item['image']);
    echo '<h3>'.esc_html($item['title']).'</h3><p>'.esc_html($item['body']).'</p>';
}
foreach(explode("\n",$body) as $line){
    $bits=explode('|',$line,2);
    if(isset($bits[1])) echo '<h3>'.esc_html($bits[0]).'</h3>';
    echo '<p>'.esc_html(end($bits)).'</p>';
}
if($k==='about'){echo '<strong>'.nl2br(esc_html(wb_copy('stats',['','']))).'</strong>';wb_cta();}?>
</div></div>
<?php elseif($k==='stats'):
echo $heading;
foreach($block['items']??[] as $item) echo '<h3>'.esc_html($item['title']).'</h3><p>'.esc_html($item['body']).'</p>';
elseif($k==='groups'):?>
<?=$heading?><div class="grid">
<?php foreach(wb_families(true) as $key=>$g):?>
<a class="family" href="<?=wb_link('products',$key)?>">
<div><b><?=esc_html($g[0])?></b><h3><?=esc_html(wb_copy($key,[$g[1],$g[2]]))?></h3><p><?=esc_html(wb_copy($key.'_desc',array_slice($g,3)))?></p><?php wb_icon('next');?></div>
<?php wb_pic($g[5]??$key,wb_group($key),$g[6]??wb_get($key.'_pic'));?></a>
<?php endforeach;?></div>
<?php elseif($k==='contact'): echo $heading;wb_contact();if(!empty($block['button'])) echo '<a class="btn" href="'.esc_url($block['link']?:wb_link('contact')).'">'.esc_html($block['button']).'</a>';else wb_cta();
else: ?>
<div class="row"><?=$heading?><a href="<?=wb_link($k)?>"><?=wb_t('Xem tất cả','전체 보기')?><?php wb_icon('next');?></a></div>
<?php wb_catalog($k==='news',true,0,$block['selected']??[]);endif;?>
</div></section>
<?php endforeach;get_footer();?>
