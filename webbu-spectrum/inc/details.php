<?php
defined('ABSPATH') || exit;
function wb_details($id){
    $legacy=get_post_meta($id,'_wbc_from',true)?:$id;
    foreach(['maker'=>wb_t('Thương hiệu','브랜드'),'origin'=>wb_t('Xuất xứ','원산지'),'summary'=>''] as $field=>$label){
        if($v=wb_read($field,$id)) echo '<p><strong>'.esc_html($label).'</strong> '.esc_html($v).'</p>';
    }
    foreach(['features'=>wb_t('Đặc điểm','특징'),'uses'=>wb_t('Ứng dụng','응용'),'specs'=>wb_t('Thông số kỹ thuật','기술 사양')] as $key=>$label){
        $rows=wb_read($key,$id);
        if(!$rows){
            $old=$key==='specs'?'spec':$key;
            $text=wb_meta($legacy,$old.wb_t('','_ko'));
            if($text && !metadata_exists('post',$id,'wbc_'.$key)) echo '<h3>'.$label.'</h3><p>'.nl2br(esc_html($text)).'</p>';
            continue;
        }
        $rows=array_filter($rows,function($row){return is_array($row) && array_filter($row,function($v){return $v!==null && $v!==false && $v!=='';});});
        if(!$rows) continue;
        echo '<h3>'.$label.'</h3>';
        if($key==='specs'){
            echo '<div class="spec"><table><thead><tr>';
            foreach([wb_t('Nhóm','그룹'),wb_t('Thông số','항목'),wb_t('Giá trị','값'),wb_t('Đơn vị','단위'),wb_t('Ghi chú','메모')] as $col) echo '<th>'.$col.'</th>';
            echo '</tr></thead><tbody>';
            foreach($rows as $row){
                echo '<tr>';
                foreach(['section','label','value','unit','note'] as $name) echo '<td>'.esc_html($row[$name]??'').'</td>';
                echo '</tr>';
            }
            echo '</tbody></table></div>';
        }else foreach($rows as $row){
            if(!empty($row['image'])) wb_pic('about',$row['title'],$row['image']);
            echo '<strong>'.esc_html($row['title']).'</strong><p>'.nl2br(esc_html($row['body'])).'</p>';
        }
    }
    $docs=wb_read('documents',$id);
    if($docs) foreach($docs as $doc){
        $url=$doc['pdf']?wp_get_attachment_url($doc['pdf']):$doc['url'];
        if($url) echo '<p><a data-ml-doc="'.($doc['kind']==='catalogue'?'catalogue':'pdf').'" href="'.esc_url($url).'">'.esc_html(($doc['title']?:$doc['kind']).' '.$doc['language']).'</a> '.esc_html($doc['body']).'</p>';
    }elseif(!metadata_exists('post',$id,'wbc_documents') && wb_meta($legacy,'pdf')) echo '<p><a data-ml-doc="catalogue" href="'.esc_url(wb_meta($legacy,'pdf')).'">Catalogue PDF</a></p>';
    $clip=wb_read('clip',$id);
    $url=$clip?wp_get_attachment_url($clip):wb_meta($id,'clip');
    if($url||wb_read('video_url',$id)) wb_video(['url'=>$url,'youtube'=>wb_read('video_url',$id),'image'=>wb_read('cover',$id)]);
}
