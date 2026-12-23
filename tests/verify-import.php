<?php
// Run from a local WP-CLI eval-file session after the demo import.
if ( PHP_SAPI !== 'cli' || ! defined('ABSPATH') || wp_get_environment_type() !== 'local' ) {
    exit(1);
}
if ( ! function_exists('wbc_live') || ! wbc_live() || ! wbc_acf() ) {
    throw new RuntimeException('Chưa có đủ dependency hoặc chưa nâng cấp.');
}
function wbc_assert_pairs() {
    $pages = get_option('wb_pages', []);
    foreach ( ['home','products','news','contact'] as $key ) {
        $id = $pages[$key] ?? 0;
        if ( ! $id || ! pll_get_post($id,'ko') ) {
            throw new RuntimeException('Trang thiếu bản dịch ' . $key);
        }
    }
    foreach ( ['vi','ko'] as $lang ) {
        $home = pll_get_post($pages['home'],$lang);
        if ( count((array) wbc_field('blocks',$home)) !== 9 ) {
            throw new RuntimeException('Kiểm tra bố cục ' . $lang);
        }
        foreach ( ['wb_device'=>9,'wb_news'=>6] as $type=>$expected ) {
            $ids = get_posts(['post_type'=>$type,'lang'=>$lang,'numberposts'=>-1,'fields'=>'ids','suppress_filters'=>false]);
            if (count($ids) !== $expected) throw new RuntimeException('Số lượng sai ' . $type . ' ' . $lang);
            foreach ($ids as $id) {
                $other = pll_get_post($id,$lang==='vi'?'ko':'vi');
                if (!$other || pll_get_post($other,$lang)!=$id) throw new RuntimeException('Liên kết lỗi #' . $id);
                if ($type==='wb_device' && !has_term('',WBC_TAX,$id)) throw new RuntimeException('Thiếu nhóm #' . $id);
            }
        }
        $terms = get_terms(['taxonomy'=>WBC_TAX,'hide_empty'=>false,'lang'=>$lang]);
        if (is_wp_error($terms) || count($terms)!==6) throw new RuntimeException('Kiểm tra nhóm ' . $lang);
        foreach($terms as $term) {
            if(!pll_get_term($term->term_id,$lang==='vi'?'ko':'vi')) throw new RuntimeException('Thiếu dịch nhóm');
        }
    }
}
wbc_assert_pairs();
echo "19 cặp nội dung, 6 cặp danh mục, 9 khối mỗi trang chủ.\n";
