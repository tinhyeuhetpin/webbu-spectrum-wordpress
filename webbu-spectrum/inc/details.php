<?php
defined('ABSPATH') || exit;

// Empty ACF values are intentional once the field exists.
function wb_device_value($id,$key,$old){
    $value=wb_read($key,$id);
    if(metadata_exists('post',$id,'wbc_'.$key) || ($value!==null && $value!==false && $value!=='' && $value!==[])) return $value;
    $source=absint(get_post_meta($id,'_wbc_from',true))?:$id;
    return wb_meta($source,$old);
}
function wb_device_text($v){
    return is_scalar($v)?trim((string)$v):'';
}
function wb_device_rows($rows,$keys){
    $result=[];
    foreach((array)$rows as $row){
        if(!is_array($row)) continue;
        $line=[];
        foreach($keys as $key) $line[$key]=wb_device_text($row[$key]??'');
        if(count(array_diff($line,['']))) $result[]=$line;
    }
    return $result;
}
function wb_device_gallery($id,$title){
    $raw=wb_device_value($id,'gallery','gallery');
    if(is_string($raw)) $raw=explode(',',$raw);
    if(is_object($raw)||isset($raw['ID'])||isset($raw['id'])) $raw=[$raw];
    $ids=[];
    foreach(array_merge([get_post_thumbnail_id($id)],(array)$raw) as $item){
        if(is_object($item)) $item=(array)$item;
        if(is_array($item)) $item=$item['ID']??$item['id']??0;
        if(is_scalar($item)&&ctype_digit((string)$item)&&$item>0) $ids[(int)$item]=(int)$item;
    }
    if($ids) _prime_post_caches(array_values($ids),false,true);
    $images=[];
    foreach($ids as $img){
        if(get_post_type($img)!=='attachment'||get_post_status($img)==='trash'||!wp_attachment_is_image($img)) continue;
        $main=wp_get_attachment_image($img,'large',false,[
            'alt'=>get_post_meta($img,'_wp_attachment_image_alt',true)?:$title,
            'sizes'=>'(max-width: 850px) 91vw, (max-width: 1400px) 42vw, 590px',
            'loading'=>'eager','fetchpriority'=>$images?'auto':'high'
        ]);
        if($main) $images[$img]=$main;
    }
    echo '<div class="ml-gallery"><div class="ml-stage">';
    if($images){
        echo '<a data-main target="_blank" rel="noopener" aria-label="'.wb_t('Xem ảnh lớn','큰 이미지 보기').'" href="'.esc_url(wp_get_attachment_url(array_key_first($images))).'">'.reset($images).'</a>';
    }elseif(preg_match('/^p[1-9]$/',wb_meta($id,'sample'))) wb_pic(wb_cover($id),$title,0,true);
    else echo '<span>'.wb_t('Chưa có ảnh thiết bị','제품 이미지 준비 중').'</span>';
    echo '</div>';
    if(count($images)>1){
        echo '<div class="ml-thumbs">';
        $i=0;
        foreach($images as $img=>$main){
            ++$i;
            echo '<button type="button" aria-label="'.wb_t('Xem ảnh ','이미지 ').$i.'" aria-pressed="'.($i===1?'true':'false').'" data-large="'.esc_url(wp_get_attachment_url($img)).'">';
            echo wp_get_attachment_image($img,'thumbnail',false,['alt'=>'','loading'=>'lazy','sizes'=>'76px']);
            echo '<template>'.$main.'</template></button>';
        }
        echo '</div>';
    }
    echo '</div>';
}
function wb_device_specs($rows){
    $columns=['section'=>wb_t('Nhóm','분류'),'label'=>wb_t('Thông số','항목'),'value'=>wb_t('Giá trị','값'),'unit'=>wb_t('Đơn vị','단위'),'note'=>wb_t('Ghi chú','비고')];
    $rows=wb_device_rows($rows,array_keys($columns));
    if(!$rows) return;
    echo '<div class="ml-scroll" tabindex="0" role="region" aria-labelledby="title-specifications"><table><thead><tr>';
    foreach($columns as $key=>$label){
        if(!array_diff(array_column($rows,$key),[''])) unset($columns[$key]);
        else echo '<th scope="col">'.$label.'</th>';
    }
    echo '</tr></thead><tbody>';
    foreach($rows as $row){
        echo '<tr>';
        foreach($columns as $key=>$label) echo '<td>'.nl2br(esc_html($row[$key])).'</td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
function wb_device_docs($id){
    $rows=wb_device_value($id,'documents','pdf');
    if(is_scalar($rows) && $rows) $rows=[['kind'=>'catalogue',(is_numeric($rows)?'pdf':'url')=>$rows]];
    $docs=[];
    foreach(wb_device_rows($rows,['pdf','url','kind','title','language','body']) as $row){
        $file=absint($row['pdf']);
        $url=$file && get_post_mime_type($file)==='application/pdf'?wp_get_attachment_url($file):$row['url'];
        if(!$url || !preg_match('~^https?://~i',$url) || !wp_parse_url($url,PHP_URL_HOST) || preg_match('/\s/',$url) || !esc_url($url)) continue;
        $row['url']=$url;
        $docs[]=$row;
    }
    return $docs;
}
function wb_device_sections($id,$body,$docs){
    $sections=[];
    $add=function($key,$label)use(&$sections){
        $html=trim(ob_get_clean());
        if($html!=='') $sections[$key]=[$label,$html];
    };
    ob_start();
    if(trim($body)!==''){
        // Preserve editor markup and attributes. The product title owns level one.
        $html=apply_filters('the_content',$body);
        if(stripos($html,'<h1')!==false){
            $tokens=wp_html_split($html);
            foreach($tokens as $i=>$token){
                if($i%2 && preg_match('~^</?h1(?=[\s>])~i',$token)) $tokens[$i]=substr_replace($token,'2',($token[1]==='/'?3:2),1);
            }
            $html=implode('',$tokens);
        }
        echo $html;
    }
    $add('description',wb_t('Giới thiệu','제품 소개'));
    foreach(['features'=>wb_t('Đặc điểm','특징'),'uses'=>wb_t('Ứng dụng','응용'),'specs'=>wb_t('Thông số kỹ thuật','기술 사양')] as $field=>$label){
        if($field==='specs'){
            if(!wb_get('show_product_specifications',1)) continue;
            if(in_array(wb_read('spec_source',$id),['content','off'],true)) continue;
        }
        ob_start();
        $items=wb_device_value($id,$field,($field==='specs'?'spec':$field).wb_t('','_ko'));
        if(is_string($items) && trim($items)!=='') echo '<p>'.nl2br(esc_html($items)).'</p>';
        elseif($field==='specs') wb_device_specs($items);
        else foreach(wb_device_rows($items,['title','body','image']) as $line){
            $picture=absint($line['image'])?wp_get_attachment_image(absint($line['image']),'medium'):false;
            if(!$picture && $line['title']==='' && $line['body']==='') continue;
            echo '<div class="ml-point">'.$picture.'<div>';
            if($line['title']!=='' && $line['title']!==$label) echo '<h3>'.esc_html($line['title']).'</h3>';
            if($line['body']!=='') echo '<p>'.nl2br(esc_html($line['body'])).'</p>';
            echo '</div></div>';
        }
        $add(['features'=>'features','uses'=>'applications','specs'=>'specifications'][$field],$label);
    }
    ob_start();
    foreach($docs as $doc){
        $kind=$doc['kind']==='catalogue'?'catalogue':'pdf';
        echo '<p><a class="ml-doc" data-ml-doc="'.$kind.'" href="'.esc_url($doc['url']).'">'.esc_html(($doc['title']?:$doc['kind']?:'PDF').' '.$doc['language']).'</a> '.esc_html($doc['body']).'</p>';
    }
    $add('documents',wb_t('Tài liệu','자료'));
    ob_start();
    $clip=wb_device_value($id,'clip','clip');
    $url=is_numeric($clip)?wp_get_attachment_url((int)$clip):esc_url_raw(wb_device_text($clip),['http','https']);
    wb_video(['url'=>$url?:'','youtube'=>wb_device_text(wb_read('video_url',$id)),'image'=>wb_read('cover',$id)]);
    $add('video',wb_t('Video','동영상'));
    return $sections;
}
