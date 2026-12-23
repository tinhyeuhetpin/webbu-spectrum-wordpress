<?php
defined('ABSPATH') || exit;

// Each operation is a single leaf. Never serialize and rewrite the entire flexible layout.
function wbc_upgrade_plan(){
    if(!wbc_live() || !wbc_acf()) throw new RuntimeException('Cần dữ liệu 2.1, ACF Pro và Polylang với VI, KO.');
    $plan=[];
    $add=function($type,$id,$key,$new,$ref='')use(&$plan){
        $old=$type==='mod'?get_theme_mod($key):($type==='option'?get_option($key,null):(metadata_exists($type,$id,$key)?get_metadata($type,$id,$key,true):null));
        if($old!==null && $ref) return;
        $plan[]=[$type,$id,$key,$old,$new];
        if($ref && !metadata_exists($type,$id,'_'.$key)) $plan[]=[$type,$id,'_'.$key,null,$ref];
    };
    if(get_option('blogname')==='Web Bư') $add('option',0,'blogname',WBC_BRAND);
    foreach(['name','short_name'] as $name){
        $key='wbc_global_wbc_'.$name;
        if(get_option($key)==='Web Bư') $add('option',0,$key,WBC_BRAND);
        if(get_theme_mod('wb_'.$name)==='Web Bư') $add('mod',0,'wb_'.$name,WBC_BRAND);
    }
    foreach(get_option('wbc_categories',[]) as $key=>$pair){
        $default=wbc_groups()[$key][0]??'';
        foreach($pair as $id){
            if($default && get_term_meta($id,'_wbc_key',true)===$key && term_exists($id,WBC_TAX)){
                $add('term',$id,'wbc_short_label',$default,'field_wbc_root_short_label');
            }
        }
    }
    $home=get_option('wb_pages')['home']??0;
    foreach(['vi','ko'] as $lang){
        $id=$home?pll_get_post($home,$lang):0;
        if(!$id) continue;
        foreach((array)get_post_meta($id,'wbc_blocks',true) as $i=>$layout){
            $prefix='wbc_blocks_'.$i.'_';
            if($layout==='about'){
                $text=wbc_sections()['about'][$lang==='vi'?2:3];
                $old=str_replace(['MaxLab은','MaxLab'],['웹부는','Web Bư'],$text);
                if(get_post_meta($id,$prefix.'body',true)===$old) $add('post',$id,$prefix.'body',$text);
            }
            if(!in_array($layout,['news','products'],true)) continue;
            $mode=$layout==='news'?'secondary_mode':'selection_mode';
            if(metadata_exists('post',$id,$prefix.$mode)) continue;
            $picks=[];
            foreach((array)get_post_meta($id,$prefix.'selected',true) as $post_id){
                $p=$post_id?get_post(absint($post_id)):null;
                if($p && $p->post_type===($layout==='news'?'wb_news':'wb_device') && $p->post_status==='publish' && !$p->post_password && pll_get_post_language($p->ID)===$lang) $picks[$p->ID]=(string)$p->ID;
            }
            $data=[$mode=>$picks?'manual':'automatic'];
            if($layout==='products') $data['fill']=$picks?'0':'1';
            elseif($picks){
                if(!metadata_exists('post',$id,$prefix.'featured_news')) $data['featured_news']=array_shift($picks);
                $data['secondary_news']=array_values($picks);
                $data['secondary_count']=(string)max(3,min(12,count($picks)));
            }
            foreach($data as $name=>$value) $add('post',$id,$prefix.$name,$value,'field_wbc_block_'.$layout.'_'.$name);
        }
    }
    return $plan;
}
function wbc_upgrade_run($rollback=false){
    if(!current_user_can('manage_options')) wp_die('403');
    if(!add_option('wbc_running',time(),'','no')) throw new RuntimeException('Có tác vụ đang chạy.');
    try{
        $snapshot=get_option('wbc_220_snapshot',[]);
        if(!$rollback){
            $plan=wbc_upgrade_plan();
            if(!$plan) return 'Không có thay đổi mới.';
            if($snapshot) throw new RuntimeException('Đã có bản lưu 2.2. Hãy kiểm tra trước khi áp dụng thêm.');
            $layouts=[];
            foreach($plan as $op) if($op[0]==='post') $layouts[$op[1]]=get_post_meta($op[1],'wbc_blocks',true);
            update_option('wbc_220_layouts',$layouts,false);
            if(!add_option('wbc_220_snapshot',$plan,'','no')) throw new RuntimeException('Không lưu được bản sao.');
        }else{
            foreach(get_option('wbc_220_layouts',[]) as $id=>$layout){
                if(get_post_meta($id,'wbc_blocks',true)!==$layout) throw new RuntimeException('Bố cục đã đổi. Hãy đối chiếu bản sao trước khi hoàn tác.');
            }
            foreach($snapshot as [$type,$id,$key,$old,$new]){
                if(!in_array($type,['post','term'],true)) continue;
                $current=metadata_exists($type,$id,$key)?get_metadata($type,$id,$key,true):null;
                if($current!==$new && $current!==$old) throw new RuntimeException('Trường đã được sửa. Giữ nguyên dữ liệu và kiểm tra bản sao.');
            }
            $plan=array_reverse($snapshot);
        }
        $done=0;
        $skip=0;
        foreach($plan as [$type,$id,$key,$old,$new]){
            $current=$type==='option'?get_option($key,null):($type==='mod'?get_theme_mod($key):(metadata_exists($type,$id,$key)?get_metadata($type,$id,$key,true):null));
            if($rollback && $current===$old) continue;
            if($current!==($rollback?$new:$old)){++$skip;continue;}
            $value=$rollback?$old:$new;
            if($type==='option') $ok=update_option($key,$value);
            elseif($type==='mod'){set_theme_mod($key,$value);$ok=get_theme_mod($key)===$value;}
            elseif($value===null) $ok=delete_metadata($type,$id,$key);
            else $ok=update_metadata($type,$id,$key,wp_slash($value));
            if($ok) ++$done;
            else ++$skip;
        }
        if($rollback && !$skip) delete_option('wbc_220_snapshot');
        return ($rollback?'Hoàn tác':'Đã cập nhật').' '.$done.' giá trị và tham chiếu ACF. Bỏ qua '.$skip.' mục thay đổi hoặc không ghi được.';
    }finally{delete_option('wbc_running');}
}
function wbc_upgrade_screen(){
    if(!current_user_can('manage_options')) return;
    echo '<h2>Nâng cấp dữ liệu 2.1 → 2.2</h2><p>Giữ ID và liên kết. Chỉ đổi tên mặc định chính xác, bổ sung nhãn còn thiếu và chuyển lựa chọn cũ. Không nhập mẫu.</p>';
    try{
        if(isset($_POST['ml_action'])){
            check_admin_referer('ml_upgrade');
            $action=sanitize_key(wp_unslash($_POST['ml_action']));
            if(!in_array($action,['apply','undo'],true) || ($_POST['ml_backup']??'')!=='1') throw new RuntimeException('Hãy xác nhận đã sao lưu trước.');
            $result=wbc_upgrade_run($action==='undo');
            update_option('wbc_220_report',current_time('mysql').' · '.$result,false);
        }
        if($report=get_option('wbc_220_report')) echo '<p><strong>'.esc_html($report).'</strong></p>';
        $plan=wbc_upgrade_plan();
        echo '<h3>Xem trước · '.count($plan).' thay đổi</h3><ul>';
        foreach($plan as [$type,$id,$key]) echo '<li>'.esc_html($type.' #'.$id.' · '.$key).'</li>';
        echo '</ul><form method="post">';
        wp_nonce_field('ml_upgrade');
        echo '<p><label><input type="checkbox" required name="ml_backup" value="1"> Tôi đã sao lưu và kiểm tra khả năng phục hồi cơ sở dữ liệu cùng tệp. Xác nhận thao tác đã chọn.</label></p>';
        if($plan) echo '<button class="button button-primary" name="ml_action" value="apply">Áp dụng 2.2</button> ';
        if(get_option('wbc_220_snapshot')) echo '<button class="button" name="ml_action" value="undo">Hoàn tác 2.2</button>';
        echo '</form><hr>';
    }catch(RuntimeException $e){echo '<p>'.esc_html($e->getMessage()).'</p>';}
}
