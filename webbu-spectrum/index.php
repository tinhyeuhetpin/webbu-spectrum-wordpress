<?php
get_header();
$id=get_queried_object_id();
$route=is_page()?array_search($id,get_option('wb_pages',[])):false;
$news=is_singular('wb_news');
$product=is_singular('wb_device');
$title=is_singular()?wb_title($id):(is_404()?'404':get_bloginfo('name'));
$back=$news?'news':'products';
?>
<div class="banner"><div class="wrap"><a href="<?=wb_link('home')?>"><?=wb_nav()['home']?></a>
<?php if($news||$product) echo ' / <a href="'.wb_link($back).'">'.wb_nav()[$back].'</a>';?>
<h1><?=esc_html($title)?></h1></div></div>
<div class="wrap band">
<?php if(is_singular()){
the_post();
if($route==='contact'){
    echo '<div class="split inquiry">';
    wb_pic('about',wb_t('Phòng thí nghiệm','실험실'));
    echo '<div>';wb_logo();
    echo '<h2>'.wb_t('Tư vấn lựa chọn thiết bị','장비 선정 상담').'</h2>';
    wb_contact();
}
if($product) echo '<div class="split detail"><div class="gallery">';
if($news||$product){
    wb_pic(wb_cover($id),$title,get_post_thumbnail_id($id),true);
    if($product){
        $images=array_filter(array_map('absint',explode(',',wb_meta($id,'gallery'))));
        if(!$images && !has_post_thumbnail() && preg_match('/^p[1-6]$/',wb_meta($id,'sample'))){
            $group=wb_meta($id,'group');
            foreach([wb_cover($id),$group] as $pic){echo '<button class="thumb">';wb_pic($pic,$title);echo '</button>';}
            echo '<p>'.wb_t('Ảnh minh họa dòng máy, không thể hiện cấu hình thực tế.','제품군 예시 이미지로 실제 구성과 다를 수 있습니다.').'</p>';
        }
        if($images){
            array_unshift($images,get_post_thumbnail_id($id));
            foreach($images as $img){echo '<button class="thumb">';wb_pic(wb_cover($id),$title,$img);echo '</button>';}
        }
        echo '</div><div><h2>'.esc_html(wb_meta($id,'model')?:$title).'</h2>';
    }else echo '<p>'.esc_html(get_the_date('d/m/Y')).'</p>';
}
echo '<article>'.apply_filters('the_content',post_password_required()?get_the_password_form():wb_body($id)).'</article>';
if($route==='contact'){
    echo '<h3>'.wb_t('Thông tin cần chuẩn bị','상담 준비 사항').'</h3><ul>';
    foreach([wb_t('Dạng mẫu và vật liệu nền','시료 형태와 매질'),wb_t('Nguyên tố và khoảng hàm lượng dự kiến','분석 원소와 예상 농도 범위'),wb_t('Số mẫu cần kiểm tra mỗi ngày','일일 검사 시료 수')] as $item) echo '<li>'.$item.'</li>';
    echo '</ul></div></div>';
}
if($product){
    foreach(['features'=>wb_t('Đặc điểm','특징'),'uses'=>wb_t('Ứng dụng','응용'),'spec'=>wb_t('Thông số kỹ thuật','기술 사양')] as $k=>$v){
        $text=wb_t('',wb_meta($id,$k.'_ko'))?:wb_meta($id,$k);
        if($text) echo '<h3>'.$v.'</h3>'.nl2br(esc_html($text));
    }
    if(wb_meta($id,'pdf')) echo '<p><a href="'.esc_url(wb_meta($id,'pdf')).'">Catalogue PDF</a></p>';
    if(wb_meta($id,'clip')) echo '<video controls preload="none" src="'.esc_url(wb_meta($id,'clip')).'"></video>';
    wb_cta();echo '</div></div>';
}
if($news||$product){
    echo '<p><a href="'.wb_link($back).'">'.wb_nav()[$back].'</a></p>';
    wb_catalog($news,true,$id);
}
if($route==='products'||$route==='news') wb_catalog($route==='news');
}else{while(have_posts()):the_post();?><h2><a href="<?=esc_url(wb_url(get_the_ID()))?>"><?=esc_html(wb_title(get_the_ID()))?></a></h2><?php endwhile;the_posts_pagination();}?>
</div><?php get_footer();?>

