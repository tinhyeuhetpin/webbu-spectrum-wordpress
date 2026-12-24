<?php
defined('ABSPATH') || exit;

function wbc_backup(){
    global $wpdb;
    if(!defined('FQDB')||!class_exists('SQLite3')||!is_file(FQDB)) throw new RuntimeException('Cần sao lưu DB bằng công cụ máy chủ ngoài SQLite.');
    $dir=realpath(sys_get_temp_dir());
    if(!$dir || stripos(wp_normalize_path($dir).'/',wp_normalize_path(ABSPATH))===0) throw new RuntimeException('Kiểm tra thư mục sao lưu riêng.');
    $file=tempnam($dir,'wbc');
    if(!$file) throw new RuntimeException('Không thể tạo tệp sao lưu.');
    $source=new SQLite3(FQDB,SQLITE3_OPEN_READONLY);
    $target=new SQLite3($file);
    $table=str_replace('"','""',$wpdb->options);
    // Never restore the lock held by this backup or a reference to an older backup.
    if(!$source->backup($target)
        || !$target->exec("DELETE FROM \"$table\" WHERE option_name IN ('wbc_running','wbc_backup')")
        || $target->querySingle('PRAGMA integrity_check')!=='ok') throw new RuntimeException('Không xác minh được bản sao.');
    $target->close();$source->close();
    update_option('wbc_backup',['file'=>$file,'hash'=>hash_file('sha256',$file)],false);
}
function wbc_fingerprint($id){
    $post=get_post($id,ARRAY_A);
    $meta=get_post_meta($id);
    unset($meta['_edit_lock']);
    return hash('sha256',serialize([$post,$meta,wp_get_object_terms($id,WBC_TAX,['fields'=>'ids'])]));
}
function wbc_process($action){
    if(!current_user_can('manage_options')||!current_user_can('publish_posts')||!current_user_can('publish_pages')) wp_die('403');
    if(!wbc_acf()||!wbc_pll()||!defined('POLYLANG_PRO')) throw new RuntimeException('Kiểm tra hai plugin Pro và ngôn ngữ.');
    if(!in_array(wp_get_environment_type(),['local','development','staging'],true)) throw new RuntimeException('Chỉ chạy trên bản thử.');
    if(!add_option('wbc_running',time(),'','no')) throw new RuntimeException('Có tác vụ đang chạy. Kiểm tra khóa wbc_running.');
    try{
        if($action==='backup'){wbc_backup();return;}
        $backup=get_option('wbc_backup');
        if(!$backup||!is_file($backup['file'])||!hash_equals($backup['hash'],hash_file('sha256',$backup['file']))) throw new RuntimeException('Hãy tạo backup hợp lệ trước.');
        $state=get_option('wbc_progress',[]);
        if($action==='rollback'){
            foreach($state['created']??[] as $id=>$hash){
                if(!get_post($id)||!get_post_meta($id,'_wbc_from',true)||wbc_fingerprint($id)!==$hash){
                    $state['notes'][]='Giữ bài đã sửa #'.$id;
                    continue;
                }
                wp_update_post(['ID'=>$id,'post_status'=>'draft']);
                $state['notes'][]='Chuyển về nháp #'.$id;
            }
            update_option('wbc_history',$state,false);
            delete_option('wbc_schema');delete_option('wbc_progress');
            return;
        }
        if(!in_array($action,['new','supplement','migrate','repair'],true)) return;
        if(version_compare(get_option('wbc_schema','0'),WBC_VERSION,'>')) throw new RuntimeException('Schema mới hơn plugin.');
        if(empty($state['pending'])){
            if($action==='new' && get_option('wb_pages')) throw new RuntimeException('Đã có trang. Dùng Bổ sung.');
            if(in_array($action,['new','supplement'],true)) wbc_plan(true);
            $state['pending']=wbc_sources();
            $state['notes']=$state['notes']??[];
            $state['notes'][]='Bắt đầu '.count($state['pending']).' bản gốc.';
            update_option('wbc_progress',$state,false);
        }
        $terms=wbc_terms();
        $mods=get_option('theme_mods_webbu-spectrum',[]);
        foreach(array_merge(wbc_shared(),['vi','ko','hours_vi','hours_ko','intro_vi','intro_ko']) as $key){
            wbc_fill('wbc_global',$key,$mods['wb_'.$key]??null);
        }
        foreach(array_slice($state['pending'],0,25) as $src){
            $existing=pll_get_post($src,'ko');
            $id=wbc_migrate_one($src,$terms,$state['notes']);
            if(!$existing && $id && get_post_meta($id,'_wbc_from',true)==$src) $state['created'][$id]=wbc_fingerprint($id);
            $state['map'][$src]=$id;
            array_shift($state['pending']);
            update_option('wbc_progress',$state,false);
        }
        if(!$state['pending']){
            update_option('wbc_schema',WBC_VERSION,false);
            $state['notes'][]='Đã xử lý '.count($state['map']??[]).' mục và '.count($terms).' cặp nhóm.';
            update_option('wbc_progress',$state,false);
        }
    }finally{delete_option('wbc_running');}
}
require_once __DIR__.'/upgrade.php';
function wbc_tools($demo){
    if(!current_user_can('manage_options')) return;
    if(!$demo && get_option('wbc_schema')){
        require_once __DIR__.'/v23.php';
        ml_upgrade_page();
        wbc_upgrade_screen();
        if(wp_get_environment_type()==='production' || !defined('FQDB')) return;
        echo '<h2>Công cụ cũ · v2 → 2.1 trên bản thử</h2>';
    }
    if($demo && (wp_get_environment_type()==='production' || !defined('FQDB'))){
        wbc_host_screen();
        return;
    }
    $actions=$demo?['new'=>'Khởi tạo mới','supplement'=>'Bổ sung mẫu']:['migrate'=>'Nâng cấp / tiếp tục','repair'=>'Bổ sung liên kết thiếu','rollback'=>'Rollback mềm'];
    $actions=['preview'=>'Dry-run','backup'=>'Backup SQLite']+$actions;
    $action=sanitize_key($_POST['operation']??'preview');
    if(isset($_POST['operation'])){
        check_admin_referer('wbc_operation');
        if(isset($actions[$action]) && $action!=='preview' && isset($_POST['confirm'])){
            try{wbc_process($action);echo '<p>Đã xử lý yêu cầu.</p>';}
            catch(RuntimeException $e){echo '<p>'.esc_html($e->getMessage()).'</p>';}
        }elseif($action!=='preview') echo '<p>Chưa ghi dữ liệu. Hãy đánh dấu xác nhận.</p>';
    }
    $state=get_option('wbc_progress',get_option('wbc_history',[]));
    echo '<p>Schema '.esc_html(get_option('wbc_schema','v2')).' · Còn '.count($state['pending']??[]).' mục trong lô. Mỗi lượt tối đa 25 mục.</p>';
    if($backup=get_option('wbc_backup')) echo '<p>Backup trong thư mục tạm máy chủ · '.esc_html(basename($backup['file'])).'</p>';
    echo '<form method="post">';
    wp_nonce_field('wbc_operation');
    if($demo) echo '<p><label><input type="checkbox" name="front"> Đặt trang chủ MaxLab thay trang hiện tại</label></p>';
    echo '<p>Rollback mềm chuyển các bản Hàn mới chưa chỉnh sửa về nháp, giữ dữ liệu gốc và các trường đã bổ sung. Khôi phục đầy đủ cần bản sao riêng.</p><p><label><input type="checkbox" name="confirm"> Xác nhận thao tác ghi trên bản thử. Nhập mẫu sẽ xuất bản nội dung.</label></p>';
    foreach($actions as $key=>$label) echo '<button class="button" name="operation" value="'.$key.'">'.$label.'</button> ';
    echo '</form><h2>Nhật ký</h2>';
    foreach($state['notes']??[] as $note) echo '<p>'.esc_html($note).'</p>';
    echo '<h2>Xem trước</h2>';
    if($demo) wbc_plan(false);
    elseif(wbc_pll()) foreach(wbc_sources() as $id){
        $ko=pll_get_post($id,'ko');
        echo '<p>#'.intval($id).' '.esc_html(get_the_title($id)).' · '.($ko?'Giữ KO #'.intval($ko):((get_post_meta($id,'_wb_title',true)||get_post_meta($id,'_wb_body',true))?'Tạo bản Hàn theo dữ liệu cũ':'Cần dịch')).'</p>';
    }
}
