<?php
defined('ABSPATH') || exit;
$pages=get_option('wb_pages',[]);
$id=get_queried_object_id();
$route=is_page()?array_search($id,$pages):false;
$menu=['home'=>wb_t('Trang chủ','홈'),'products'=>wb_t('Sản phẩm','제품'),'news'=>wb_t('Tin tức','소식'),'contact'=>wb_t('Liên hệ','문의')];
$phone=get_theme_mod('wb_phone','');
$zalo=preg_replace('/\D/','',get_theme_mod('wb_zalo',''));
$email=get_theme_mod('wb_email','');
$links=[
    [wb_t('Gọi ngay','전화'),$phone,$phone?'tel:'.preg_replace('/[^0-9+]/','',$phone):'','M5 3h4l2 5-3 2q2 4 6 6l2-3 5 2v4q0 3-5 2Q4 17 3 6q0-3 2-3Z'],
    ['Zalo',$zalo,$zalo?'https://zalo.me/'.$zalo:'',''],
    ['Email',$email,$email?'mailto:'.$email:'','M2 5h20v14H2ZM2 5l10 8L22 5']
];
function wb_picture($hero=false){
    $pic=$hero?get_theme_mod('wb_hero'):get_post_thumbnail_id();
    if($pic) echo wp_get_attachment_image($pic,$hero?'large':'medium_large',false,['loading'=>$hero?'eager':'lazy']);
    else echo '<img src="'.esc_url(get_theme_file_uri('lab.webp')).'" alt="" width="1050" height="700" '.($hero?'fetchpriority="high"':'loading="lazy"').'>';
}
function wb_catalog($key,$label,$home){
    $page=max(1,absint($_GET['wb_p']??1));
    $query=new WP_Query(['post_type'=>$key==='products'?'wb_device':'wb_news','post_status'=>'publish',
        'posts_per_page'=>$home?3:9,'paged'=>$home?1:$page,'no_found_rows'=>$home]);
    $url=wb_url(get_option('wb_pages')[$key]);
    echo '<section class="catalog '.$key.'">';
    if($home) echo '<div class="row"><h2>'.$label.'</h2><a href="'.esc_url($url).'">'.wb_t('Xem tất cả','전체 보기').' →</a></div>';
    echo '<div class="grid">';
    if(!$query->have_posts()) echo '<p>'.wb_t('Đang cập nhật.','준비 중입니다.').'</p>';
    while($query->have_posts()){
        $query->the_post();
        echo '<a class="card" href="'.esc_url(wb_url(get_the_ID())).'">';
        if(has_post_thumbnail()) wb_picture();
        elseif($key==='products'){
            $codes=['d1'=>'XRF','d2'=>'OES','d3'=>'ICP-MS'];
            $sample=get_post_meta(get_the_ID(),'_wb_sample',true);
            if(isset($codes[$sample])) echo '<span class="code">'.$codes[$sample].'</span>';
        }
        echo '<div><small>'.($key==='news'?esc_html(get_the_date('d.m.Y')):wb_t('Thiết bị phân tích','분석 장비')).'</small><h3>'.esc_html(wb_title(get_the_ID())).' →</h3></div></a>';
    }
    wp_reset_postdata();
    echo '</div>';
    if(!$home){
        if($page>1) echo '<a href="'.esc_url(add_query_arg('wb_p',$page-1,$url)).'">← '.wb_t('Trang trước','이전').' </a>';
        if($page<$query->max_num_pages) echo '<a href="'.esc_url(add_query_arg('wb_p',$page+1,$url)).'">'.wb_t('Trang sau','다음').' →</a>';
    }
    echo '</section>';
}
?><!doctype html>
<html lang="<?= wb_lang() ?>"><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<header><div class="wrap row">
<a class="brands" href="<?= esc_url(wb_url(0)) ?>">
<?php foreach(['brand'=>'DFAIC','company'=>'Web Bư'] as $key=>$name){
    echo '<b>'.(wp_get_attachment_image(get_theme_mod('wb_'.$key),'medium',false,['alt'=>$name])?:$name).'</b>';
} ?></a>
<nav><?php foreach($pages as $key=>$pid){ ?>
<a <?= $key===$route?'aria-current="page"':'' ?> href="<?= esc_url(wb_url($pid)) ?>"><?= $menu[$key] ?></a>
<?php } ?></nav>
<div class="langs"><?php foreach(['vi'=>'VI','ko'=>'한국어'] as $lang=>$label){ ?>
<a lang="<?= $lang ?>" class="<?= wb_lang()===$lang?'active':'' ?>" href="<?= esc_url(add_query_arg('wb_lang',$lang)) ?>"><?= $label ?></a>
<?php } ?></div></div></header>
<main class="wrap">
<?php if(is_404()){echo '<h1>404</h1>';}
elseif(is_singular()&&have_posts()){
    the_post();
    $translation=get_post_meta($id,'_wb_body',true);
    $body=function() use($translation){
        if(wb_lang()==='ko'&&$translation&&!post_password_required()) echo apply_filters('the_content',$translation);
        else the_content();
    };
    if($route==='home'){ ?>
    <section class="hero"><div><small>DFAIC &nbsp; / &nbsp; SPECTROMETRY</small>
    <h1><?= esc_html(wb_title($id)) ?></h1>
    <?php $body(); ?>
    <a class="btn" href="<?= esc_url(wb_url($pages['products'])) ?>"><?= wb_t('Xem sản phẩm','제품 보기') ?> &nbsp; →</a></div>
    <?php wb_picture(true); ?></section>
    <?php foreach(['products','news'] as $key) wb_catalog($key,$menu[$key],true);
    $video=get_theme_mod('wb_movie')?wp_get_attachment_url(get_theme_mod('wb_movie')):false;
    if(!$video&&get_option('wb_demo')&&!get_theme_mod('wb_hide_demo')) $video=get_theme_file_uri('demo.mp4');
    if($video) echo '<details><summary>▷ &nbsp; '.wb_t('Video giới thiệu','소개 영상').'</summary><video controls playsinline preload="none" src="'.esc_url($video).'"></video></details>';
    } else {
        echo '<article><h1>'.esc_html(wb_title($id)).'</h1>';
        if(has_post_thumbnail()) the_post_thumbnail('large');
        $body();
        if(is_singular('wb_device')&&!empty($pages['contact'])) echo '<a class="btn" href="'.esc_url(wb_url($pages['contact'])).'">'.$menu['contact'].' →</a>';
        if($route==='contact'){
            echo '<p>'.esc_html(get_theme_mod('wb_'.wb_lang(),'')).'</p>';
            foreach($links as [$label,$value,$url]){
                echo '<p class="line">'.$label.' &nbsp; '.($url?'<a href="'.esc_url($url).'">'.esc_html($value).'</a>':wb_t('Đang cập nhật','준비 중')).'</p>';
            }
        }
        echo '</article>';
        if(in_array($route,['news','products'],true)) wb_catalog($route,$menu[$route],false);
    }
} else {
    while(have_posts()){the_post();echo '<h2><a href="'.esc_url(wb_url(get_the_ID())).'">'.esc_html(wb_title(get_the_ID())).'</a></h2>';}
    the_posts_navigation();
} ?>
</main>
<aside><?php foreach($links as [$label,$value,$url,$icon]){
    if(!$url) continue;
    echo '<a href="'.esc_url($url).'" aria-label="'.$label.'" title="'.$label.'">'.($icon?'<svg viewBox="0 0 24 24" width="22" fill="none" stroke="currentColor" stroke-width="1.7"><path d="'.$icon.'"/></svg>':'Zalo').'</a>';
} ?></aside>
<footer><div class="wrap">© <?= esc_html(wp_date('Y').' '.get_bloginfo('name')) ?></div></footer>
<?php wp_footer(); ?></body></html>
