<?php
defined('ABSPATH') || exit;

// Preserve the stored rank on edits, including content imports and translation copies.
add_filter('wp_insert_post_data',function($data,$input){
    if($data['post_type']!=='wb_device'||$data['post_status']!=='publish'||!get_option('ml_order_active')) return $data;
    $old=empty($input['ID'])?null:get_post($input['ID']);
    if($old && $old->post_status==='publish') $data['menu_order']=$old->menu_order;
    else{
        global $wpdb;
        $data['menu_order']=1+(int)$wpdb->get_var("SELECT MAX(menu_order) FROM {$wpdb->posts} WHERE post_type='wb_device' AND post_status='publish'");
    }
    return $data;
},PHP_INT_MAX,2);

add_filter('pll_sync_post_fields',function($fields,$id){
    if(get_post_type($id)==='wb_device' && get_option('ml_order_active')) unset($fields['menu_order']);
    return $fields;
},10,2);

// Polylang's optional page-order sync also writes menu_order directly on edits.
add_action('pll_save_post',function($id,$post,$translations){
    if($post->post_type!=='wb_device'||!get_option('ml_order_active')||!in_array('menu_order',get_option('polylang')['sync']??[],true)) return;
    foreach($translations as $other){
        if($other && $other!=$id && get_post_type($other)==='wb_device') $GLOBALS['ml_keep_rank'][$id][$other]=(int)get_post_field('menu_order',$other);
    }
},1,3);
add_action('pll_save_post',function($id){
    global $wpdb;
    foreach($GLOBALS['ml_keep_rank'][$id]??[] as $other=>$rank){
        if($wpdb->update($wpdb->posts,['menu_order'=>$rank],['ID'=>$other,'post_type'=>'wb_device','menu_order'=>(int)get_post_field('menu_order',$id)])) clean_post_cache($other);
    }
    unset($GLOBALS['ml_keep_rank'][$id]);
},PHP_INT_MAX);

if(!is_admin()) return;
require_once __DIR__.'/order-screen.php';

function ml_order_state(){
    $state=['vi'=>[],'ko'=>[],'links'=>[],'sync'=>(bool)get_option('ml_order_sync',true)];
    foreach(['vi','ko'] as $lang){
        $query=new WP_Query(['post_type'=>'wb_device','post_status'=>'publish','has_password'=>false,'lang'=>$lang,
            'posts_per_page'=>-1,'no_found_rows'=>true,'orderby'=>['menu_order'=>'ASC','date'=>'DESC','ID'=>'ASC']]);
        foreach($query->posts as $p){
            if(pll_get_post_language($p->ID)!==$lang) continue;
            $state[$lang][$p->ID]=(int)$p->menu_order;
        }
    }
    foreach($state['vi'] as $id=>$rank){
        $ko=pll_get_post($id,'ko');
        if($ko && isset($state['ko'][$ko])) $state['links'][$id]=(int)$ko;
    }
    return $state;
}
function ml_order_version($state){
    return hash('sha256',wp_json_encode([$state,get_option('ml_order_revision','')]));
}
// Replace only occupied slots. New or untranslated items retain their positions.
function ml_order_slots($all,$ordered){
    $set=array_flip($ordered);
    $i=0;
    foreach($all as &$id) if(isset($set[$id])) $id=$ordered[$i++];
    return $all;
}
function ml_order_plan($state,$lang,$ids,$sync,$restore){
    if($restore){
        $previous=get_option('ml_order_previous',[]);
        if(!$previous) throw new RuntimeException('Chưa có bản sao thứ tự.');
        $plan=[];
        foreach($previous as $key=>$list){
            $plan[$key]=ml_order_slots(array_keys($state[$key]),array_values(array_intersect($list,array_keys($state[$key]))));
        }
        return $plan;
    }
    if(!is_array($ids) || count($ids)!==count($state[$lang]) || array_values($ids)!==$ids) throw new RuntimeException('Danh sách không đầy đủ.');
    $seen=[];
    foreach($ids as $id){
        if(!is_int($id)||isset($seen[$id])||!isset($state[$lang][$id])) throw new RuntimeException('ID trùng hoặc sai phạm vi.');
        $seen[$id]=true;
    }
    $plan=[$lang=>$ids];
    if($sync){
        $other=$lang==='vi'?'ko':'vi';
        $links=$lang==='vi'?$state['links']:array_flip($state['links']);
        $mapped=[];
        foreach($ids as $id) if(isset($links[$id])) $mapped[]=$links[$id];
        if($mapped) $plan[$other]=ml_order_slots(array_keys($state[$other]),$mapped);
    }
    return $plan;
}
function ml_order_save($lang,$ids,$sync,$version,$restore=false){
    global $wpdb;
    if(!current_user_can('manage_options') || !wbc_live() || !in_array($lang,['vi','ko'],true)) throw new RuntimeException('Kiểm tra quyền và Polylang VI/KO.');
    // The unique option_name index arbitrates simultaneous saves, even with persistent object caching.
    $token=time().':'.wp_generate_uuid4();
    $lock=$wpdb->get_var("SELECT option_value FROM {$wpdb->options} WHERE option_name='ml_order_busy'");
    if($lock && (int)$lock<time()-600) $wpdb->delete($wpdb->options,['option_name'=>'ml_order_busy','option_value'=>$lock]);
    $claim=$wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES ('ml_order_busy',%s,'no')",$token);
    if($wpdb->query($claim)!==1) throw new RuntimeException('Đang có người lưu. Hãy thử lại.');
    $changes=[];$previous=[];$transaction=false;
    try{
        $state=ml_order_state();
        if(!hash_equals(ml_order_version($state),$version)) throw new RuntimeException('Danh sách đã thay đổi. Tải lại trước khi sắp xếp.');
        $plan=ml_order_plan($state,$lang,$ids,$sync,$restore);
        foreach($plan as $key=>$list){
            $previous[$key]=array_keys($state[$key]);
            foreach($list as $index=>$id){
                if(!current_user_can('edit_post',$id)) throw new RuntimeException('Không có quyền sửa #'.$id);
                if($state[$key][$id]!==$index+1) $changes[$id]=[$state[$key][$id],$index+1];
            }
        }
        if($wpdb->query('START TRANSACTION')===false) throw new RuntimeException('Không mở được giao dịch.');
        $transaction=true;
        foreach(array_chunk($changes,50,true) as $batch){
            foreach($batch as $id=>[$old,$rank]){
                $match=['ID'=>$id,'post_type'=>'wb_device','post_status'=>'publish','menu_order'=>$old];
                if($wpdb->update($wpdb->posts,['menu_order'=>$rank],$match)!==1) throw new RuntimeException('Không thể cập nhật #'.$id.'. Hãy tải lại.');
            }
        }
        $options=['ml_order_revision'=>wp_generate_uuid4(),'ml_order_active'=>1];
        if(!$restore) $options['ml_order_sync']=(int)$sync;
        if($changes) $options['ml_order_previous']=$previous;
        foreach($options as $name=>$value){
            if(!update_option($name,$value,$name==='ml_order_active') && (string)maybe_serialize(get_option($name))!==(string)maybe_serialize($value)) throw new RuntimeException('Không ghi được bản sao.');
        }
        if($wpdb->query('COMMIT')===false) throw new RuntimeException('Giao dịch không hoàn tất.');
        $transaction=false;
    }finally{
        if($transaction){
            $wpdb->query('ROLLBACK');
            foreach(array_keys($options??[]) as $name) wp_cache_delete($name,'options');
            wp_cache_delete('alloptions','options');
            wp_cache_delete('notoptions','options');
        }
        foreach($changes as $id=>$pair) clean_post_cache($id);
        $wpdb->delete($wpdb->options,['option_name'=>'ml_order_busy','option_value'=>$token]);
    }
}
add_action('wp_ajax_ml_save_order',function(){
    check_ajax_referer('ml_save_order','nonce');
    $restore=($_POST['restore']??'')==='1';
    try{
        ml_order_save(sanitize_key($_POST['language']??''),json_decode(wp_unslash($_POST['ids']??''),true),
            ($_POST['sync']??'')==='1',sanitize_text_field(wp_unslash($_POST['version']??'')),$restore);
        wp_send_json_success(['message'=>$restore?'Đã khôi phục thứ tự sản phẩm.':'Đã cập nhật thứ tự sản phẩm.']);
    }catch(Throwable $e){
        wp_send_json_error(['message'=>$e instanceof RuntimeException?$e->getMessage():'Không thể lưu. Kiểm tra lại danh sách.'],409);
    }
});
