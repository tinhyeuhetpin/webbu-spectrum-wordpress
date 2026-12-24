<?php
defined('ABSPATH') || exit;
function ml_check_page(){
    if(!current_user_can('manage_options')) return;
    $page=max(1,absint($_GET['batch']??1));
    $report=function($label,$url,$required=[],$tips=[]){
        $state=$required?'Cần xử lý':($tips?'Khuyến nghị':'Đã hoàn thành');
        echo '<tr><td>'.esc_html($state).'</td><td><a href="'.esc_url($url).'">'.esc_html($label).'</a></td><td>'.esc_html(implode(' · ',array_merge($required,$tips))).'</td></tr>';
    };
    echo '<div class="wrap"><h1>Kiểm tra nội dung · Lô '.$page.'</h1><table class="widefat striped"><thead><tr><th>Trạng thái</th><th>Mở để sửa</th><th>Cần bổ sung</th></tr></thead><tbody>';
    if($page===1){
        $missing=[];
        foreach(['phone'=>'Hotline','email'=>'Email'] as $key=>$label) if(!ml_option($key,get_theme_mod('wb_'.$key))) $missing[]=$label;
        if(!ml_qr_src() || !ml_option('qr_enabled',1)) $missing[]='QR';
        foreach(['vi','ko'] as $lang){
            foreach(['home','contact'] as $place) if(!ml_form($place,$lang)) $missing[]='Form '.$place.' '.$lang;
            $home=get_option('wb_pages')['home']??0;
            $id=$home && wbc_pll()?pll_get_post($home,$lang):0;
            if($id) foreach(wbc_field('slides',$id)?:[] as $i=>$slide){
                if(empty($slide['mobile'])) $report('Banner '.$lang.' #'.($i+1),get_edit_post_link($id,'raw'),[],['Ảnh mobile']);
            }
        }
        $report('Liên hệ',admin_url('admin.php?page=wb-contact'),$missing);
    }
    $query=new WP_Query(['post_type'=>['wb_device','wb_news'],'post_status'=>['publish','draft','pending','private'],'lang'=>'','orderby'=>'ID','order'=>'ASC','posts_per_page'=>25,'paged'=>$page]);
    foreach($query->posts as $p){
        $id=$p->ID;
        $required=[];$tips=[];
        if(!wp_attachment_is_image(get_post_thumbnail_id($id))) $required[]='Ảnh đại diện';
        $to=wbc_pll()?pll_get_post($id,pll_get_post_language($id)==='vi'?'ko':'vi'):0;
        if(!$to || get_post_status($to)!=='publish') $required[]='Bản dịch công khai';
        if($p->post_type==='wb_device'){
            if(!wbc_field('model',$id) && !get_post_meta($id,'_wb_model',true)) $required[]='Model';
            if(!has_term('',WBC_TAX,$id)) $required[]='Danh mục';
            if(!wbc_field('summary',$id)) $tips[]='Mô tả ngắn';
            foreach(function_exists('get_field') ? (get_field('wbc_documents',$id,false)?:[]) : [] as $doc){
                $pdf=absint($doc['field_wbc_root_documents_pdf']??0);
                if($pdf && (get_post_mime_type($pdf)!=='application/pdf' || !is_file((string)get_attached_file($pdf)))) $required[]='PDF #'.$pdf;
            }
        }
        $report($p->post_title,get_edit_post_link($id,'raw'),$required,$tips);
    }
    $terms=get_terms(['taxonomy'=>WBC_TAX,'lang'=>'','hide_empty'=>false,'number'=>26,'offset'=>25*($page-1),'orderby'=>'id']);
    foreach(array_slice($terms,0,25) as $term) $report($term->name,get_edit_term_link($term->term_id,WBC_TAX),[],wp_attachment_is_image(get_term_meta($term->term_id,'wbc_picture',true))?[]:['Ảnh nhóm']);
    echo '</tbody></table>';
    if($page>1) echo '<a class="button" href="?page=ml-check&amp;batch='.($page-1).'">Trước</a> ';
    if($page<$query->max_num_pages || count($terms)>25) echo '<a class="button" href="?page=ml-check&amp;batch='.($page+1).'">Tiếp</a>';
    echo '</div>';
}
