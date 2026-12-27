<?php
defined('ABSPATH') || exit;
function ml_can_copy($id){
    $type=get_post_type_object('wb_device');
    return $type && get_post_type($id)==='wb_device' && current_user_can('edit_post',$id) && current_user_can($type->cap->create_posts);
}
add_filter('post_row_actions',function($links,$post){
    if(ml_can_copy($post->ID)){
        $url=wp_nonce_url(admin_url('admin-post.php?action=ml_copy&source='.$post->ID),'ml_copy_'.$post->ID);
        $links['ml_copy']='<a href="'.esc_url($url).'">Nhân bản</a>';
    }
    return $links;
},10,2);
function ml_duplicate($id){
    if(!is_admin() || !ml_can_copy($id)) wp_die('403');
    $p=get_post($id);
    $new=wp_insert_post(wp_slash(['post_type'=>'wb_device','post_title'=>$p->post_title.' (Bản sao)',
        'post_status'=>'draft','post_content'=>$p->post_content,'post_excerpt'=>$p->post_excerpt]),true);
    if(is_wp_error($new)) return $new;
    if(wbc_pll() && ($lang=pll_get_post_language($id))) pll_set_post_language($new,$lang);
    $terms=wp_get_object_terms($id,WBC_TAX,['fields'=>'ids']);
    if(!is_wp_error($terms)) wp_set_object_terms($new,array_map('intval',$terms),WBC_TAX);
    foreach(get_post_meta($id) as $key=>$values){
        if(!preg_match('/^(?:_thumbnail_id$|_?wbc_(?:maker|origin|gallery|clip|video_url|cover|features|uses|specs|documents|summary|related|spec_source|certificate_mode|certificate_text)(?:_|$)|_wb_(?:group|features|uses|gallery|clip|pdf|spec)$)/',$key)) continue;
        foreach(get_post_meta($id,$key,false) as $value) add_post_meta($new,$key,wp_slash($value));
    }
    update_post_meta($new,'wbc_featured','0');
    return $new;
}
add_action('admin_post_ml_copy',function(){
    $id=absint($_GET['source']??0);
    check_admin_referer('ml_copy_'.$id);
    $copy=ml_duplicate($id);
    if(is_wp_error($copy)) wp_die(esc_html($copy->get_error_message()));
    wp_safe_redirect(get_edit_post_link($copy,'raw'));exit;
});
function ml_is_home($id){
    $home=get_option('wb_pages')['home']??0;
    return $id && $home && ($home==$id || (wbc_pll() && pll_get_post($home,'ko')==$id));
}
add_action('admin_enqueue_scripts',function($screen){
    $id=absint($_GET['post']??0);
    if($screen!=='post.php' || !ml_is_home($id) || !current_user_can('edit_post',$id) || !wbc_acf()) return;
    wp_enqueue_script('ml-editor',plugins_url('editor.js',__FILE__),['acf-input'],WBC_PLUGIN_VERSION,true);
    wp_localize_script('ml-editor','mlEditor',['url'=>get_permalink($id),'nonce'=>wp_create_nonce('ml_preview_'.$id)]);
});
function ml_preview_rows($rows,$field){
    $result=[];
    foreach((array)$rows as $key=>$row){
        if(!is_array($row) || $key==='acfcloneindex') continue;
        $out=[];
        if($field['type']==='flexible_content'){
            $layout=sanitize_key($row['acf_fc_layout']??'');
            $fields=$field['layouts']['layout_wbc_'.$layout]['sub_fields']??[];
            if(!$fields) continue;
            $out['acf_fc_layout']=$layout;
        }else $fields=$field['sub_fields'];
        foreach($fields as $f){
            $v=$row[$f['key']]??'';
            if($f['type']==='repeater') $v=ml_preview_rows($v,$f);
            elseif($f['type']==='relationship') $v=array_map('absint',(array)$v);
            elseif(in_array($f['type'],['image','file','number','taxonomy','post_object','true_false'],true)) $v=absint($v);
            else $v=is_string($v)?sanitize_textarea_field($v):'';
            $out[$f['name']]=$v;
        }
        $result[]=$out;
    }
    return $result;
}
add_action('template_redirect',function(){
    if(!isset($_POST['ml_preview'])) return;
    nocache_headers();
    $id=get_queried_object_id();
    if(!is_page() || !current_user_can('edit_post',$id) || !ml_is_home($id) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ml_preview'])),'ml_preview_'.$id)) wp_die('403','',['response'=>403]);
    if(empty($_POST['ml_complete'])) wp_die('Dữ liệu vượt giới hạn máy chủ. Hãy kiểm tra max_input_vars.');
    $raw=wp_unslash($_POST['ml_acf']??[]);
    foreach(wbc_schema_fields() as $group) foreach($group['fields'] as $field){
        if(in_array($field['name'],['wbc_blocks','wbc_slides'],true) && isset($raw[$field['key']])){
            $GLOBALS['ml_preview_values'][$field['name']]=ml_preview_rows($raw[$field['key']],$field);
        }
    }
    add_action('wp_body_open',function(){echo '<div style="text-align:center;background:#ffefa9">MaxLab · Xem trước, chưa lưu</div>';});
},-30);
add_action('admin_bar_menu',function($bar){
    $id=get_queried_object_id();
    if(is_admin() || !is_page() || !ml_is_home($id) || !current_user_can('edit_post',$id)) return;
    $bar->add_node(['id'=>'ml-quick','title'=>'MaxLab · Sửa nhanh','href'=>'#ml-quick']);
},95);
add_action('template_redirect',function(){
    if(!is_user_logged_in() || !is_admin_bar_showing() || !is_page() || !ml_is_home(get_queried_object_id()) || !current_user_can('edit_post',get_queried_object_id())) return;
    nocache_headers();
    if(!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE',true);
    add_action('wp_enqueue_scripts',function(){
        wp_enqueue_script('ml-quick',plugins_url('quick.js',__FILE__),[],WBC_PLUGIN_VERSION,true);
        wp_localize_script('ml-quick','mlQuick',['page'=>get_edit_post_link(get_queried_object_id(),'raw'),
            'options'=>current_user_can('manage_options')?admin_url('admin.php?page=wb-'):'']);
    });
});
