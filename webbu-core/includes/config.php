<?php
defined('ABSPATH') || exit;
function ml_config_schema(){
    $schema=['global'=>[],'vi'=>[],'ko'=>[]];
    foreach(wbc_schema_fields() as $group){
        $where=$group['location'][0][0]['param'];
        foreach($group['fields'] as $field){
            if($where==='options_page') $schema['global'][$field['name']]=$field;
            if($where==='page_type') foreach(['vi','ko'] as $l) $schema[$l][$field['name']]=$field;
        }
    }
    return $schema;
}
function ml_config_home($lang){
    $vi=get_option('wb_pages')['home']??0;
    $id=$vi && wbc_live()?pll_get_post($vi,$lang):0;
    if(!$id || !current_user_can('edit_post',$id)) throw new RuntimeException('Thiếu trang chủ hoặc quyền sửa '.$lang);
    return $id;
}
function ml_config_export(){
    if(!wbc_acf()) throw new RuntimeException('Cần ACF Pro.');
    $data=['schema'=>'maxlab/2.3','site'=>get_option('home'),'fields'=>[]];
    foreach(ml_config_schema() as $scope=>$fields){
        $id=$scope==='global'?0:ml_config_home($scope);
        foreach($fields as $name=>$f){
            $data['fields'][$scope][$name]=$id?get_field($name,$id,false):get_option('wbc_global_'.$name,null);
        }
    }
    return $data;
}
function ml_config_validate($v,$field,$scope){
    $type=$field['type'];
    if($v===null || $v===false || $v==='') return $v;
    if(in_array($type,['repeater','flexible_content'],true)){
        if(!is_array($v) || count($v)>100) throw new RuntimeException('Danh sách không hợp lệ.');
        $seen=[];
        foreach($v as $i=>$row){
            if(!is_int($i)||!is_array($row)) throw new RuntimeException('Dòng không hợp lệ.');
            if($type==='flexible_content'){
                $layout=$row['acf_fc_layout']??'';
                $sub=$field['layouts']['layout_wbc_'.$layout]['sub_fields']??[];
                if(!$sub || isset($seen[$layout])) throw new RuntimeException('Khối trùng hoặc không hợp lệ.');
                $seen[$layout]=1;unset($row['acf_fc_layout']);
            }else $sub=$field['sub_fields'];
            $allowed=array_column($sub,null,'key');
            foreach($row as $k=>$value){
                if(!isset($allowed[$k])) throw new RuntimeException('Trường con ngoài danh sách.');
                $v[$i][$k]=ml_config_validate($value,$allowed[$k],$scope);
            }
        }
        return $v;
    }
    if($type==='relationship'){
        if(!is_array($v)) throw new RuntimeException('Danh sách bài không hợp lệ.');
        foreach($v as $id) ml_config_validate($id,['type'=>'post_object']+$field,$scope);
        return $v;
    }
    if(!is_scalar($v) || is_serialized((string)$v)) throw new RuntimeException('Dữ liệu không hợp lệ.');
    if($v && in_array($type,['image','file'],true) && (get_post_type(absint($v))!=='attachment'||($type==='image' && !wp_attachment_is_image(absint($v))))) throw new RuntimeException('Thiếu Media #'.absint($v));
    if($v && $type==='taxonomy' && (!term_exists((int)$v,WBC_TAX)||pll_get_term_language((int)$v)!==$scope)) throw new RuntimeException('Thiếu hoặc sai nhóm #'.absint($v));
    if($v && $type==='post_object' && (get_post_type(absint($v))!==$field['post_type'][0] || get_post_status(absint($v))!=='publish' || pll_get_post_language((int)$v)!==$scope)) throw new RuntimeException('Thiếu hoặc sai bài #'.absint($v));
    if($v && $type==='select' && preg_match('/^wbc_form_/',$field['name'])){
        if(!ml_cf_ready() || get_post_type(absint($v))!=='wpcf7_contact_form' || get_post_status(absint($v))!=='publish') throw new RuntimeException('Thiếu form #'.absint($v));
    }elseif(in_array($type,['select','button_group'],true) && !isset($field['choices'][$v])) throw new RuntimeException('Lựa chọn không hợp lệ.');
    if($type==='true_false' && !in_array((string)$v,['0','1'],true)) throw new RuntimeException('Công tắc không hợp lệ.');
    if(in_array($type,['range','number'],true) && (!is_numeric($v)||$v<($field['min']??0)||$v>($field['max']??10000))) throw new RuntimeException('Số ngoài giới hạn.');
    if($type==='color_picker' && !sanitize_hex_color($v)) throw new RuntimeException('Sai màu.');
    if($type==='url' && !preg_match('~^https?://~i',$v)) throw new RuntimeException('URL cần http hoặc https.');
    if($type==='email' && !is_email($v)) throw new RuntimeException('Sai email.');
    return is_string($v)?wp_strip_all_tags($v):$v;
}
function ml_config_plan($data){
    $current=ml_config_export();
    if(($data['schema']??'')!==$current['schema'] || ($data['site']??'')!==$current['site']) throw new RuntimeException('Khác website hoặc schema. Không tự ghép ID. Hãy chọn lại tài nguyên trên website đích.');
    $diff=[];
    foreach(ml_config_schema() as $scope=>$fields){
        $values=$data['fields'][$scope]??null;
        // Older 2.3 snapshots predate the five switcher controls.
        if($scope==='global' && is_array($values)){
            foreach(array_keys(ml_product_settings()) as $key){
                $name='wbc_'.$key;
                if(!array_key_exists($name,$values)) $values[$name]=$current['fields'][$scope][$name];
            }
            foreach(['enabled','mode','label','show_label','size'] as $suffix){
                $name='wbc_language_'.$suffix;
                if(!array_key_exists($name,$values)) $values[$name]=$current['fields'][$scope][$name];
            }
        }
        if(!is_array($values) || array_diff_key($values,$fields) || array_diff_key($fields,$values)) throw new RuntimeException('Danh sách trường không khớp.');
        foreach($values as $key=>$value){
            $clean=ml_config_validate($value,$fields[$key],$scope);
            if($current['fields'][$scope][$key]!==$clean) $diff[$scope][$key]=$clean;
        }
    }
    return $diff;
}
function ml_config_apply($data,$undo=false){
    if(!current_user_can('manage_options')) wp_die('403');
    $changes=ml_config_plan($data);
    if(!$changes) return;
    $schema=ml_config_schema();
    if(!$undo){
        $backup=ml_config_export();
        update_option('ml_restore_backup',$backup,false);
        if(get_option('ml_restore_backup')!==$backup) throw new RuntimeException('Chưa lưu được bản sao.');
    }
    foreach($changes as $scope=>$values) foreach($values as $key=>$value){
        if($scope!=='global') update_field($schema[$scope][$key]['key'],$value,ml_config_home($scope));
        elseif($value===null) delete_option('wbc_global_'.$key);
        else update_option('wbc_global_'.$key,$value,false);
    }
}
function ml_config_screen(){
    echo '<p>Chỉ khôi phục trên cùng website. Tệp chứa thông tin cấu hình doanh nghiệp. Giữ bản sao ngoài thư mục công khai.</p>';
    ml_transfer_form('ml_json','Sao lưu cấu hình');
    echo '<button class="button" name="op" value="export">Tải JSON</button></form>';
    ml_transfer_form('ml_json','Khôi phục');
    echo '<input type="file" name="file" accept=".json"><button class="button" name="op" value="preview">Xem trước</button></form>';
    if(get_option('ml_restore_backup')){
        ml_transfer_form('ml_json','Phục hồi bản trước lần ghi cuối');
        echo '<button class="button" name="op" value="undo">Xem trước hoàn tác</button></form>';
    }
}
add_action('admin_post_ml_json',function(){
    ml_check_access();
    $key='ml_json_'.get_current_user_id();
    $op=sanitize_key($_POST['op']??'');
    try{
        if($op==='export'){
            $json=wp_json_encode(ml_config_export(),JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
            nocache_headers();header('Content-Type: application/json');header('Content-Disposition: attachment; filename="maxlab-config.json"');echo $json;exit;
        }
        header('Content-Type: text/html; charset=utf-8');
        if($op==='apply'){
            $state=get_transient($key);
            if(!$state || ($_POST['confirm']??'')!=='1' || !hash_equals($state['token'],sanitize_text_field($_POST['token']??''))) throw new RuntimeException('Hãy xem trước và xác nhận lại.');
            if($state['hash']!==md5(wp_json_encode(ml_config_export()))) throw new RuntimeException('Dữ liệu đã đổi. Hãy xem trước lại.');
            ml_config_apply($state['data'],$state['undo']);
            delete_transient($key);echo '<p>Đã xử lý. Kiểm tra lại từng ngôn ngữ và xóa cache.</p>';
        }else{
            $undo=$op==='undo';
            if($undo) $data=get_option('ml_restore_backup');
            else{
                [$path,$ext]=ml_upload();
                if($ext!=='json') throw new RuntimeException('Chỉ nhận JSON.');
                $data=json_decode(file_get_contents($path),true,18,JSON_THROW_ON_ERROR);
            }
            $changes=ml_config_plan($data);
            echo '<h2>Xem trước thay đổi</h2>';
            foreach($changes as $scope=>$items) foreach($items as $name=>$value) echo '<p>'.esc_html($scope.' · '.$name.' → '.wp_html_excerpt(wp_json_encode($value,JSON_UNESCAPED_UNICODE),180,'…')).'</p>';
            if(!$changes) echo 'Không có thay đổi.';
            else{
                $token=wp_generate_uuid4();
                $hash=md5(wp_json_encode(ml_config_export()));
                set_transient($key,compact('token','data','undo','hash'),900);
                ml_transfer_form('ml_json','Xác nhận');
                echo '<input type="hidden" name="token" value="'.esc_attr($token).'"><label><input required type="checkbox" name="confirm" value="1"> Đồng ý thay các mục đã liệt kê</label><button name="op" value="apply">Khôi phục</button></form>';
            }
        }
    }catch(Throwable $e){echo esc_html($e->getMessage());}
    echo '<p><a href="'.esc_url(admin_url('admin.php?page=ml-tools&tab=json')).'">Về công cụ</a></p>';exit;
});
