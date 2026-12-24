<?php
defined('ABSPATH') || exit;

function ml_changes($contact){
    $changes=[];
    if($contact){
        foreach(['phone'=>'0986.666.914','email'=>'marketing@maxlab-jsc.com','fax'=>'0111199422','website'=>'https://maxlab-jsc.com/'] as $name=>$value){
            $old=ml_option($name,null);
            if($old!==$value) $changes[]=[0,$name,$old,$value];
        }
    }
    $ids=get_posts(['post_type'=>'wb_news','fields'=>'ids','lang'=>'','post_status'=>['publish','draft','pending','private','future'],
        'numberposts'=>-1,'meta_query'=>[['key'=>'wbc_topic','compare'=>'IN','value'=>['Kiến thức','기술 자료']]]]);
    foreach($ids as $id){
        $topic=get_post_meta($id,'wbc_topic',true);
        $lang=wbc_pll()?pll_get_post_language($id):'';
        if($topic==='Kiến thức' && $lang==='vi') $changes[]=[$id,'topic',$topic,'Tin tức'];
        if($topic==='기술 자료' && $lang==='ko' && get_post_meta($id,'_wb_sample',true)) $changes[]=[$id,'topic',$topic,'소식'];
    }
    return $changes;
}
function ml_run_upgrade($undo,$contact){
    if(!current_user_can('manage_options')) wp_die('403');
    if(!add_option('wbc_running',time(),'','no')) wp_die('Đang có tác vụ khác.');
    try{
        $saved=get_option('ml_snapshot_230',[]);
        $changes=$undo?$saved:ml_changes($contact);
        if(!$changes) return 'Không có thay đổi.';
        if(!$undo && !update_option('ml_snapshot_230',array_merge($saved,$changes),false)) return 'Không lưu được bản sao.';
        $done=$skip=0;
        foreach($changes as [$id,$key,$old,$new]){
            $value=$undo?$old:$new;
            $actual=$id?get_post_meta($id,'wbc_topic',true):ml_option($key,null);
            if($actual===$value) continue;
            if($actual!==($undo?$new:$old) || ($id && (get_post_type($id)!=='wb_news'||!current_user_can('edit_post',$id)))){++$skip;continue;}
            $option='wbc_global_wbc_'.$key;
            $ok=$id?update_post_meta($id,'wbc_topic',$value):($value===null?delete_option($option):update_option($option,$value,false));
            if($ok) ++$done;
            else ++$skip;
        }
        if($undo && !$skip) delete_option('ml_snapshot_230');
        return ($undo?'Đã hoàn tác ':'Đã áp dụng ').$done.' mục. Bỏ qua '.$skip.' mục khác biệt hoặc không ghi được.';
    }finally{delete_option('wbc_running');}
}
function ml_upgrade_page(){
    if(!current_user_can('manage_options')) return;
    echo '<h2>Nâng cấp 2.2 → 2.3</h2><p>Xem trước nhãn tin và thông tin liên hệ chính thức. Cập nhật liên hệ sẽ thay giá trị đang dùng nếu bạn chọn. Giữ nguyên Zalo.</p>';
    if(isset($_POST['ml_230'])){
        check_admin_referer('ml_230');
        if(($_POST['ml_confirm']??'')==='yes' && in_array($_POST['ml_230'],['apply','undo'],true)){
            $result=ml_run_upgrade($_POST['ml_230']==='undo',isset($_POST['ml_contact']));
            update_option('ml_report_230',current_time('mysql').' · '.$result,false);
        }
    }
    echo '<p>'.esc_html(get_option('ml_report_230','')).'</p>';
    foreach(ml_changes(true) as [$id,$key,$old,$new]){
        echo '<p>'.esc_html(($id?'Tin #'.$id:$key).' · '.($old??get_theme_mod('wb_'.$key,'—')).' → '.$new).'</p>';
    }
    echo '<form method="post">';
    wp_nonce_field('ml_230');
    echo '<p><label><input type="checkbox" name="ml_contact"> Cập nhật cả hotline, email, FAX và website</label></p>
        <p><label><input type="checkbox" required name="ml_confirm" value="yes"> Đã sao lưu và xác nhận thao tác</label></p>
        <button class="button button-primary" name="ml_230" value="apply">Áp dụng 2.3</button> ';
    if(get_option('ml_snapshot_230')) echo '<button class="button" name="ml_230" value="undo">Hoàn tác 2.3</button>';
    echo '</form><hr>';
}
