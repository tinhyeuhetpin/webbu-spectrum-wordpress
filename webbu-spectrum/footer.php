</main>
<footer><div class="wrap foot">
<div><?php wb_logo(true);?><p><?=esc_html(wb_copy('intro',['Giải pháp phân tích thành phần vật liệu cho nghiên cứu và sản xuất.','연구 및 생산을 위한 소재 분석 솔루션.']))?></p></div>
<div><h3><?=wb_t('Khám phá','바로가기')?></h3><?php foreach(wb_nav() as $k=>$v) echo '<a href="'.wb_link($k).'">'.$v.'</a>';?></div>
<div><h3><?=wb_t('Danh mục sản phẩm','제품 분류')?></h3><?php foreach(wb_families() as $k=>$g) echo '<a href="'.wb_link('products',$k).'">'.esc_html($g[0]).(($g[5]??$k)==='handheld'?wb_t(' cầm tay',' 휴대용'):'').'</a>';?></div>
<div><h3><?=wb_t('Liên hệ','문의')?></h3><?php wb_contact();foreach(['facebook'=>'Facebook','linkedin'=>'LinkedIn'] as $key=>$label) if(wb_get($key)) echo '<a href="'.esc_url(wb_get($key)).'">'.$label.'</a>';?><a href="<?=wb_link('contact')?>"><?=wb_t('Chuẩn bị thông tin tư vấn','상담 준비 사항')?></a></div>
</div><div class="wrap copy">© <?=esc_html(wp_date('Y').' '.(wb_get('name')?:wb_brand()))?></div></footer>
<aside class="float"><?php wb_contact('float');?></aside>
<?php wp_footer();?></body></html>
