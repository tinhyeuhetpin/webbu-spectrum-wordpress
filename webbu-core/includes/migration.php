<?php
defined('ABSPATH') || exit;

function wbc_sources(){
    $ids=array_values(array_filter(array_map('absint',(array)get_option('wb_pages',[]))));
    $ids=array_merge($ids,get_posts(['post_type'=>['wb_device','wb_news'],'post_status'=>['publish','draft','pending','private'],
        'fields'=>'ids','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC','lang'=>'','suppress_filters'=>true]));
    return array_values(array_filter(array_unique($ids),function($id){
        if(!in_array(get_post_type($id),['page','wb_device','wb_news'],true) || in_array(get_post_status($id),['trash','auto-draft'],true)) return false;
        return get_post($id) && (!wbc_pll()||in_array(pll_get_post_language($id),[false,'','vi'],true));
    }));
}
function wbc_fill($id,$key,$value){
    if($value===null||$value===''||$value===[]) return;
    $name='wbc_'.$key;
    if($id==='wbc_global'){
        if(get_option('wbc_global_'.$name,null)!==null) return;
    }elseif(metadata_exists(is_object($id)?'term':'post',is_object($id)?$id->term_id:$id,$name)) return;
    update_field('field_wbc_root_'.$key,$value,$id);
}
function wbc_old($key,$l,$default=''){
    $mods=get_option('theme_mods_webbu-spectrum',[]);
    return $mods['wb_'.$key.'_'.$l]??$default;
}
function wbc_terms(){
    $map=get_option('wbc_categories',[]);
    $mods=get_option('theme_mods_webbu-spectrum',[]);
    foreach(wbc_groups() as $key=>$row){
        foreach(['vi'=>1,'ko'=>2] as $lang=>$i){
            $id=$map[$key][$lang]??0;
            if($id && term_exists($id,WBC_TAX)) continue;
            $slug=$key.'-'.$lang;
            $existing=get_term_by('slug',$slug,WBC_TAX);
            if($existing){
                if(pll_get_term_language($existing->term_id)!==$lang) throw new RuntimeException('Kiểm tra slug '.$slug);
                $id=$existing->term_id;
            }else{
                $term=wp_insert_term(wbc_old($key,$lang)?:$row[$i],WBC_TAX,[
                    'slug'=>$slug,'description'=>wbc_old($key.'_desc',$lang)?:$row[$i+2]]);
                if(is_wp_error($term)) throw new RuntimeException('Kiểm tra danh mục '.$slug);
                $id=(int)$term['term_id'];
                pll_set_term_language($id,$lang);
                $obj=get_term($id,WBC_TAX);
                wbc_fill($obj,'short_label',$row[0]);
                wbc_fill($obj,'picture',$mods['wb_'.$key.'_pic']??0);
                wbc_fill($obj,'sort',count($map)*10+$i);
                wbc_fill($obj,'visible',1);
                update_term_meta($id,'_wbc_key',$key);
            }
            $map[$key][$lang]=$id;
            update_option('wbc_categories',$map,false);
        }
        foreach($map[$key] as $lang=>$id){
            $other=$lang==='vi'?'ko':'vi';
            $linked=pll_get_term($id,$other);
            if($linked && $linked!=$map[$key][$other]) throw new RuntimeException('Đã có bản dịch khác cho '.$key);
        }
        pll_save_term_translations($map[$key]);
    }
    return $map;
}
function wbc_home($id,$lang){
    $m=get_option('theme_mods_webbu-spectrum',[]);
    $i=$lang==='vi'?0:1;
    $blocks=[];$rank=[];$slides=[];
    foreach(wbc_sections() as $key=>$r){
        $rank[$key]=($m['wb_order_'.$key]??0)?:10*(count($rank)+1);
        $b=['acf_fc_layout'=>$key,'enabled'=>empty($m['wb_hide_'.$key])?1:0,'name'=>$r[0],
            'title'=>wbc_old($key.'_title',$lang)?:$r[$i],'body'=>wbc_old($key.'_text',$lang)?:($r[2+$i]??''),
            'image'=>$m['wb_'.$key]??0];
        if($key==='products'){
            $b['selection_mode']='automatic';
            $b['fill']=1;
        }
        if(in_array($key,['solutions','service'])){
            foreach(explode("\n",$b['body']) as $line){
                $parts=explode('|',$line,2);
                $b['items'][]=['title'=>count($parts)>1?trim($parts[0]):'','body'=>trim(end($parts))];
            }
            $b['body']='';
        }
        if($key==='hero'){
            foreach(['hero','second','third'] as $slide){
                $image=$m['wb_'.$slide]??0;
                if(!$image && $slide!=='hero') continue;
                $slides[]=['name'=>$slide,'enabled'=>1,'desktop'=>$image,'title'=>wbc_old($slide.'_title',$lang)?:$b['title'],
                    'body'=>wbc_old($slide.'_text',$lang)?:$b['body']];
            }
        }
        $blocks[$key]=$b;
    }
    asort($rank,SORT_NUMERIC);
    wbc_fill($id,'blocks',array_values(array_replace($rank,$blocks)));
    wbc_fill($id,'slides',$slides);
}
function wbc_device($src,$id,$l,$terms,&$notes){
    $old=function($key)use($src){return get_post_meta($src,'_wb_'.$key,true);};
    $key=$old('group');
    if(isset($terms[$key][$l]) && !has_term('',WBC_TAX,$id)){
        $result=wp_set_object_terms($id,[(int)$terms[$key][$l]],WBC_TAX);
        if(is_wp_error($result)) throw new RuntimeException('Lỗi gán nhóm #'.$id);
    }elseif(!isset($terms[$key][$l])) $notes[]='Kiểm tra nhóm #'.$id;
    wbc_fill($id,'model',$old('model')?: (preg_match('/^p[1-6]$/',$old('sample'))?get_the_title($src):''));
    $gallery=array_filter(array_map('absint',explode(',',(string)$old('gallery'))));
    $images=array_filter($gallery,'wp_attachment_is_image');
    if(count($images)!==count($gallery)) $notes[]='Ảnh cần kiểm tra #'.$id;
    wbc_fill($id,'gallery',array_values($images));
    $suffix=$l==='ko'?'_ko':'';
    foreach(['uses','features'] as $name){
        $text=$old($name.$suffix);
        if($text) wbc_fill($id,$name,[['body'=>$text]]);
    }
    if($old('spec'.$suffix)) $notes[]='Thông số dạng văn bản #'.$id;
    if($old('pdf')) wbc_fill($id,'documents',[['title'=>'Catalogue','url'=>esc_url_raw($old('pdf')),'kind'=>'catalogue']]);
    if($old('clip')){
        $file=attachment_url_to_postid($old('clip'));
        if($file && get_post_mime_type($file)==='video/mp4') wbc_fill($id,'clip',$file);
        else $notes[]='Kiểm tra MP4 #'.$id;
    }
}
function wbc_migrate_one($src,$terms,&$notes){
    $post=get_post($src);
    $pages=get_option('wb_pages',[]);
    $route=array_search($src,$pages);
    if(!pll_get_post_language($src)) pll_set_post_language($src,'vi');
    if(pll_get_post_language($src)!=='vi') throw new RuntimeException('Kiểm tra ngôn ngữ #'.$src);
    $ko=pll_get_post($src,'ko');
    $fresh=false;
    if(!$ko){
        $title=trim(get_post_meta($src,'_wb_title',true));
        $body=trim(get_post_meta($src,'_wb_body',true));
        $prior=get_posts(['post_type'=>$post->post_type,'post_status'=>array_keys(get_post_stati()),'meta_key'=>'_wbc_from','meta_value'=>$src,'lang'=>'','numberposts'=>1]);
        if($prior){
            $ko=$prior[0]->ID;
            if($prior[0]->post_status==='trash'||(pll_get_post($ko,'vi') && pll_get_post($ko,'vi')!=$src)) throw new RuntimeException('Kiểm tra liên kết #'.$src);
        }elseif($title||$body){
            $ready=$title && ($body || (in_array($route,['home','products','news'],true) && !trim($post->post_content)));
            $meta=['_wbc_from'=>$src];
            foreach(['_thumbnail_id','_wb_sample','_wb_group','_wb_version','_wb_clip'] as $key) $meta[$key]=get_post_meta($src,$key,true);
            $ko=wp_insert_post(wp_slash(['post_type'=>$post->post_type,'post_status'=>$ready && $post->post_status==='publish' && !$post->post_password?'publish':'draft',
                'post_title'=>$title,'post_content'=>$body,'post_name'=>$route?:sanitize_title($post->post_name.'-ko'),
                'menu_order'=>$post->menu_order,'meta_input'=>$meta]),true);
            if(is_wp_error($ko)) throw new RuntimeException('Lỗi tạo bản Hàn #'.$src);
            $fresh=true;
        }else $notes[]='Thiếu bản Hàn #'.$src;
        if($ko){
            pll_set_post_language($ko,'ko');
            pll_save_post_translations(['vi'=>$src,'ko'=>$ko]);
            if(pll_get_post($src,'ko')!=$ko) throw new RuntimeException('Kiểm tra cặp #'.$src);
        }
    }
    foreach(['vi'=>$src,'ko'=>$ko] as $lang=>$id){
        if(!$id || ($lang==='ko' && !$fresh && !get_post_meta($id,'_wbc_from',true))) continue;
        if($route==='home') wbc_home($id,$lang);
        if($post->post_type==='wb_device') wbc_device($src,$id,$lang,$terms,$notes);
    }
    return (int)$ko;
}
