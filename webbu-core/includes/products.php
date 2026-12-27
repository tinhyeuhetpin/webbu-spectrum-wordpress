<?php
defined('ABSPATH') || exit;
function ml_export_row($p){
    $id=$p->ID;
    $values=[];
    foreach(['features','uses','specs','documents'] as $key) $values[$key]=wp_json_encode(wbc_field($key,$id)?:[],JSON_UNESCAPED_UNICODE);
    $images=array_filter(array_merge([get_post_thumbnail_id($id)],wbc_field('gallery',$id)?:[]));
    return [$id,wbc_field('model',$id)?:get_post_meta($id,'_wb_model',true),$p->post_title,wbc_pll()?pll_get_post_language($id):'vi',
        implode(',',wp_get_object_terms($id,WBC_TAX,['fields'=>'slugs'])),wbc_field('maker',$id),wbc_field('origin',$id),wbc_field('summary',$id),
        $p->post_content,$values['features'],$values['uses'],$values['specs'],implode(',',$images),$values['documents'],wbc_field('clip',$id)?:wbc_field('video_url',$id),$p->post_status];
}
function ml_media_id($v,$type){
    if(!$v) return 0;
    if(!ctype_digit((string)$v) || get_post_type($v)!=='attachment' || strpos((string)get_post_mime_type($v),$type)!==0) throw new RuntimeException('Sai ID Media '.$type);
    return (int)$v;
}
function ml_product_data($row,$update){
    $lang=$row['lang']??'';
    $title=sanitize_text_field($row['title']??'');
    $model=sanitize_text_field($row['model']??'');
    if(!$title || $model==='' || !in_array($lang,['vi','ko'],true)) throw new RuntimeException('Thiếu tên, model hoặc ngôn ngữ vi/ko.');
    $id=absint($row['id']??0);
    $matches=get_posts(['post_type'=>'wb_device','post_status'=>['publish','pending','draft','private','future'],'lang'=>$lang,'suppress_filters'=>false,
        'fields'=>'ids','numberposts'=>2,'meta_query'=>['relation'=>'OR',['key'=>'wbc_model','value'=>$model],['key'=>'_wb_model','value'=>$model]]]);
    if(count($matches)>1 || ($matches && (!$update || ($id && $id!=$matches[0])))) throw new RuntimeException('Trùng model trong ngôn ngữ này.');
    if(!$update && $id) throw new RuntimeException('Tạo mới cần bỏ trống ID.');
    if($update){
        $id=$id?:($matches[0]??0);
        if(!$id || get_post_type($id)!=='wb_device' || !current_user_can('edit_post',$id) || get_post_status($id)==='trash' || pll_get_post_language($id)!==$lang) throw new RuntimeException('Sai ID, quyền hoặc ngôn ngữ.');
    }
    $fields=['model'=>$model];
    foreach(['maker','origin','summary'] as $key) if(($row[$key]??'')!=='') $fields[$key]=sanitize_textarea_field($row[$key]);
    $terms=[];
    if(!empty($row['terms'])) foreach(explode(',',$row['terms']) as $slug){
        $term=get_term_by('slug',trim($slug),WBC_TAX);
        if(!$term || pll_get_term_language($term->term_id)!==$lang) throw new RuntimeException('Sai nhóm '.$slug);
        $terms[]=$term->term_id;
    }
    $images=[];
    if(!empty($row['images'])) foreach(explode(',',$row['images']) as $img) $images[]=ml_media_id(trim($img),'image/');
    if(!empty($row['video'])){
        if(ctype_digit($row['video'])) $fields['clip']=ml_media_id($row['video'],'video/');
        elseif(preg_match('~^https://(www\.)?(youtube\.com|youtu\.be)/~i',$row['video'])) $fields['video_url']=esc_url_raw($row['video']);
        else throw new RuntimeException('Video cần ID hoặc YouTube.');
    }
    foreach(['features'=>['title','body','image'],'uses'=>['title','body','image'],'specs'=>['code','section','label','value','unit','note'],'documents'=>['title','kind','pdf','url','language','body']] as $key=>$allowed){
        if(empty($row[$key])) continue;
        $list=json_decode($row[$key],true,8);
        if($key==='documents' && ctype_digit($row[$key])) $list=[['pdf'=>$row[$key],'kind'=>'catalogue']];
        if(!is_array($list) || count($list)>100) throw new RuntimeException('Cần mảng JSON cho '.$key);
        foreach($list as $part){
            if(!is_array($part) || array_diff(array_keys($part),$allowed)) throw new RuntimeException('Cột lặp không đúng '.$key);
            foreach($part as $k=>$val){
                if(!is_scalar($val) && $val!==null) throw new RuntimeException('Giá trị lồng không hợp lệ.');
                if($k==='pdf'||$k==='image') $part[$k]=ml_media_id($val,$k==='pdf'?'application/pdf':'image/');
                else $part[$k]=$k==='url'?esc_url_raw($val,['http','https']):sanitize_textarea_field($val);
            }
            $fields[$key][]=$part;
        }
    }
    $post=['post_type'=>'wb_device','post_title'=>$title];
    if($id) $post['ID']=$id;
    else $post['post_status']='draft';
    if(isset($row['content']) && trim($row['content'])!=='') $post['post_content']=wp_kses_post($row['content']);
    return compact('lang','model','title','id','post','terms','fields','images');
}
function ml_save_product($item){
    $post=wp_slash($item['post']);
    $id=$item['id']?wp_update_post($post,true):wp_insert_post($post,true);
    if(is_wp_error($id)) throw new RuntimeException($id->get_error_message());
    if(!$item['id']) pll_set_post_language($id,$item['lang']);
    if($item['terms']) wp_set_object_terms($id,$item['terms'],WBC_TAX);
    if($item['images']){
        set_post_thumbnail($id,$item['images'][0]);
        $item['fields']['gallery']=array_slice($item['images'],1);
    }
    foreach($item['fields'] as $name=>$value) update_field('field_wbc_root_'.$name,$value,$id);
    if(get_post_meta($id,'wbc_model',true)!==$item['model']) throw new RuntimeException('Cần kiểm tra model #'.$id);
    return $id;
}
