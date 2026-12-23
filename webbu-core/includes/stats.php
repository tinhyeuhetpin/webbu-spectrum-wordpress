<?php
defined('ABSPATH') || exit;
function ml_events(){
    return ['phone'=>'Hotline','email'=>'Email','zalo'=>'Zalo','pdf'=>'PDF','catalogue'=>'Catalogue','form'=>'Gửi form thành công'];
}
add_action('wp_enqueue_scripts',function(){
    if(!get_option('ml_stats_on') || is_user_logged_in()) return;
    $id=is_singular()?get_queried_object_id():0;
    wp_enqueue_script('ml-track',plugins_url('track.js',__FILE__),[],WBC_PLUGIN_VERSION,true);
    wp_localize_script('ml-track','mlEvent',['endpoint'=>admin_url('admin-ajax.php'),'nonce'=>wp_create_nonce('ml_event_'.$id),
        'id'=>$id,'language'=>function_exists('wb_lang')?wb_lang():'vi']);
});
function ml_record(){
    $id=absint($_POST['id']??0);
    check_ajax_referer('ml_event_'.$id,'nonce');
    $event=sanitize_key($_POST['event']??'');
    $place=sanitize_key($_POST['place']??'');
    $lang=sanitize_key($_POST['language']??'');
    if(!get_option('ml_stats_on') || !isset(ml_events()[$event]) || !in_array($place,['bar','footer','float','main'],true)
        || !in_array($lang,['vi','ko'],true) || ($id && get_post_status($id)!=='publish')) wp_send_json_error(null,400);
    $date=wp_date('Y-m-d');
    $name='ml_daily_'.$date;
    $lock='ml_count_lock';
    if((int)get_option($lock,0)<time()-10 && get_option($lock)) delete_option($lock);
    if(!add_option($lock,time(),'','no')) wp_send_json_error(null,429);
    $ok=false;
    try{
        $rate=get_option('ml_rate',[]);
        if(($rate['minute']??0)!==intdiv(time(),60)) $rate=['minute'=>intdiv(time(),60),'count'=>0];
        if(++$rate['count']<=120){
            update_option('ml_rate',$rate,false);
            $rows=get_option($name,[]);
            $key=implode('|',[$event,$id,$place,$lang]);
            if(isset($rows[$key]) || count($rows)<5000){
                $rows[$key]=($rows[$key]??0)+1;
                $ok=update_option($name,$rows,false);
            }
        }
    }finally{delete_option($lock);}
    if(!$ok) wp_send_json_error(null,429);
    wp_send_json_success();
}
add_action('wp_ajax_nopriv_ml_event','ml_record');
add_action('ml_purge_stats',function(){
    global $wpdb;
    $limit='ml_daily_'.current_datetime()->modify('-89 days')->format('Y-m-d');
    $expired=$wpdb->get_col($wpdb->prepare("SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s AND option_name < %s LIMIT 200",$wpdb->esc_like('ml_daily_').'%',$limit));
    foreach($expired as $name) if(preg_match('/^ml_daily_\d{4}-\d\d-\d\d$/',$name)) delete_option($name);
});
function ml_stats_page(){
    if(!current_user_can('manage_options')) return;
    if(isset($_POST['ml_enable'])){
        check_admin_referer('ml_stats');
        $enabled=isset($_POST['on']);
        update_option('ml_stats_on',(int)$enabled,true);
        if($enabled && !wp_next_scheduled('ml_purge_stats')) wp_schedule_event(time()+3600,'daily','ml_purge_stats');
    }
    $today=current_datetime()->setTime(0,0);
    $days=absint($_GET['days']??7);
    $end=$today;$start=$today->modify('-'.(min(90,max(1,$days))-1).' days');
    if(!$days){
        foreach(['start','end'] as $name){
            $value=sanitize_text_field(wp_unslash($_GET[$name]??''));
            if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$value)){
                $date=DateTimeImmutable::createFromFormat('!Y-m-d',$value,wp_timezone());
                if($date) $$name=$date;
            }
        }
    }
    $start=max($today->modify('-89 days'),$start);$end=min($today,$end);
    $keys=[];
    for($d=$start;$d<=$end;$d=$d->modify('+1 day')) $keys[]='ml_daily_'.$d->format('Y-m-d');
    if($keys && function_exists('wp_prime_option_caches')) wp_prime_option_caches($keys);
    $totals=[];$products=[];
    foreach($keys as $key) foreach(get_option($key,[]) as $tag=>$count){
        [$type,$id]=explode('|',$tag);
        $totals[$type]=($totals[$type]??0)+$count;
        if($id && get_post_type($id)==='wb_device') $products[$id]=($products[$id]??0)+$count;
    }
    echo '<div class="wrap"><h1>Thống kê tương tác</h1><form method="post">';
    wp_nonce_field('ml_stats');
    echo '<label><input type="checkbox" name="on" '.checked(get_option('ml_stats_on'),1,false).'> Bật đếm tương tác của khách</label> <button class="button" name="ml_enable">Lưu</button></form>
    <p>Giữ tối đa 90 ngày. Click catalogue không xác nhận đã tải tệp. Xóa cache trang sau khi đổi cài đặt.</p>';
    foreach([1=>'Hôm nay',7=>'7 ngày',30=>'30 ngày'] as $n=>$label) echo '<a class="button" href="?page=ml-stats&amp;days='.$n.'">'.$label.'</a> ';
    echo '<form><input type="hidden" name="page" value="ml-stats"><input type="hidden" name="days" value="0">
        <input type="date" name="start" value="'.$start->format('Y-m-d').'"> <input type="date" name="end" value="'.$end->format('Y-m-d').'"><button class="button">Lọc</button></form><table class="widefat striped">';
    foreach(ml_events() as $type=>$label) echo '<tr><th>'.$label.'</th><td>'.intval($totals[$type]??0).'</td></tr>';
    echo '</table><h2>Sản phẩm được quan tâm</h2>';
    arsort($products);
    foreach(array_slice($products,0,20,true) as $id=>$count) echo '<p>'.esc_html(get_the_title($id)).' · '.intval($count).'</p>';
    echo '</div>';
}
