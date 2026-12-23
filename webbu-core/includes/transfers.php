<?php
defined('ABSPATH') || exit;
add_action('admin_menu',function(){
    add_submenu_page('wb','Công cụ','Công cụ','manage_options','ml-tools','ml_tools');
    add_submenu_page('wb','Thống kê','Thống kê','manage_options','ml-stats','ml_stats_page');
    add_submenu_page('wb','Kiểm tra nội dung','Kiểm tra nội dung','manage_options','ml-check','ml_check_page');
},12);
function ml_check_access(){
    if(!current_user_can('manage_options')) wp_die('403');
    check_admin_referer('ml_transfer');
}
function ml_download($file,$name,$mime){
    nocache_headers();
    header('Content-Type: '.$mime);
    header('Content-Disposition: attachment; filename="'.$name.'"');
    readfile($file);unlink($file);exit;
}
function ml_transfer_form($action,$label){
    echo '<form method="post" enctype="multipart/form-data" action="'.esc_url(admin_url('admin-post.php')).'">';
    wp_nonce_field('ml_transfer');
    echo '<input type="hidden" name="action" value="'.esc_attr($action).'"><h3>'.esc_html($label).'</h3>';
}
function ml_upload(){
    $file=$_FILES['file']??[];
    if(!isset($file['tmp_name']) || $file['error'] || !is_uploaded_file($file['tmp_name']) || filesize($file['tmp_name'])>4194304) throw new RuntimeException('Chọn tệp hợp lệ tối đa 4 MB.');
    return [$file['tmp_name'],strtolower(pathinfo($file['name'],PATHINFO_EXTENSION))];
}
function ml_tools(){
    if(!current_user_can('manage_options')) return;
    echo '<div class="wrap"><h1>MaxLab · Công cụ</h1><h2 class="nav-tab-wrapper"><a class="nav-tab" href="?page=ml-tools">Import / Export sản phẩm</a><a class="nav-tab" href="?page=ml-tools&amp;tab=json">Sao lưu cấu hình</a></h2>';
    if(($_GET['tab']??'')==='json'){
        require_once __DIR__.'/config.php';
        ml_config_screen();
    }else{
        ml_transfer_form('ml_sheet','Import sản phẩm');
        echo '<p>Tối đa 500 dòng mỗi tệp. Mã model dùng kiểu Text. Danh mục dùng slug phân cách bởi dấu phẩy. Tệp mẫu có sẵn trong bản bàn giao.</p>
        <input required type="file" name="file" accept=".xlsx,.csv">
        <select name="mode"><option value="create">Tạo nháp</option><option value="update">Cập nhật sản phẩm hiện có</option></select>
        <button class="button">Ghép cột</button></form>';
        ml_transfer_form('ml_export','Export sản phẩm');
        echo '<select name="ext"><option>xlsx</option><option>csv</option></select>
        <select name="lang"><option value="">VI + KO</option><option>vi</option><option>ko</option></select>
        <select name="status"><option>publish</option><option>draft</option><option>pending</option><option>private</option></select>
        <select name="term"><option value="">Tất cả nhóm</option>';
        foreach(get_terms(['taxonomy'=>WBC_TAX,'hide_empty'=>false,'lang'=>'']) as $t) echo '<option value="'.intval($t->term_id).'">'.esc_html($t->name.' · '.$t->slug).'</option>';
        echo '</select><p><input name="ids" placeholder="ID, cách nhau bằng dấu phẩy"></p><button class="button button-primary">Tải xuống</button></form>';
    }
    echo '</div>';
}
if(($_REQUEST['action']??'')==='ml_json') require_once __DIR__.'/config.php';
add_action('admin_post_ml_export',function(){
    ml_check_access();
    require_once __DIR__.'/sheets.php';
    require_once __DIR__.'/products.php';
    $args=['post_type'=>'wb_device','lang'=>in_array($_POST['lang']??'',['vi','ko'],true)?$_POST['lang']:'',
        'post_status'=>in_array($_POST['status']??'',['publish','draft','pending','private'],true)?$_POST['status']:'publish',
        'suppress_filters'=>false,'orderby'=>'ID','order'=>'ASC','numberposts'=>501];
    if(!empty($_POST['term'])) $args['tax_query'][]=['taxonomy'=>WBC_TAX,'terms'=>[absint($_POST['term'])]];
    if(!empty($_POST['ids'])) $args['post__in']=wp_parse_id_list(wp_unslash($_POST['ids']))?:[0];
    $posts=get_posts($args);
    if(count($posts)>500) wp_die('Trên 500 mục. Hãy chia nhỏ theo nhóm hoặc danh sách ID.');
    $rows=[array_values(ml_headers())];
    foreach($posts as $post) if(current_user_can('edit_post',$post->ID)) $rows[]=ml_export_row($post);
    $xlsx=($_POST['ext']??'')==='xlsx';
    $file=wp_tempnam();
    try{ml_sheet_write($file,$rows,$xlsx);}catch(Throwable $e){unlink($file);wp_die(esc_html($e->getMessage()));}
    ml_download($file,'maxlab.'.($xlsx?'xlsx':'csv'),$xlsx?'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet':'text/csv; charset=utf-8');
});
add_action('admin_post_ml_sheet',function(){
    ml_check_access();
    if(!wbc_live() || !wbc_acf() || !current_user_can('edit_posts')) wp_die('Cần quyền sửa, ACF và hai ngôn ngữ.');
    require_once __DIR__.'/sheets.php';
    require_once __DIR__.'/products.php';
    $token=sanitize_key($_POST['token']??'')?:wp_generate_uuid4();
    $key='ml_rows_'.get_current_user_id().'_'.$token;
    $state=get_transient($key);
    $stage=sanitize_key($_POST['stage']??'map');
    header('Content-Type: text/html; charset=utf-8');
    echo '<meta charset="utf-8"><h1>MaxLab · Import</h1>';
    try{
        if($stage==='map'){
            $rows=ml_sheet_read(...ml_upload());
            $head=array_shift($rows);
            $state=['rows'=>$rows,'update'=>($_POST['mode']??'')==='update'];
            ml_transfer_form('ml_sheet','Ghép cột');
            foreach(ml_headers() as $field=>$name){
                echo '<p>'.esc_html($name).' <select name="map['.$field.']"><option value="">Bỏ qua</option>';
                foreach($head as $i=>$v) echo '<option value="'.intval($i).'" '.selected(trim($v)===$name || trim($v)===$field,true,false).'>'.esc_html($v).'</option>';
                echo '</select></p>';
            }
            $next='preview';
        }elseif($stage==='preview' && isset($state['rows'])){
            $seen=[];$valid=[];
            foreach($state['rows'] as $i=>$row){
                $data=[];
                foreach(ml_headers() as $field=>$name){
                    $col=$_POST['map'][$field]??'';
                    if($col!=='') $data[$field]=trim($row[absint($col)]??'');
                }
                try{
                    $item=ml_product_data($data,$state['update']);
                    $ident=$item['lang'].'/m/'.mb_strtolower($item['model']);
                    $target=$item['lang'].'/id/'.$item['id'];
                    if(isset($seen[$ident]) || ($item['id'] && isset($seen[$target]))) throw new RuntimeException('Trùng trong tệp');
                    $seen[$ident]=$seen[$target]=1;
                    $valid[$i]=$data;
                    $note=($item['id']?'Cập nhật #'.$item['id']:'Tạo nháp').' · '.$item['lang'].' · '.$item['model'].' · '.$item['title'];
                }catch(RuntimeException $e){$note='Bỏ qua · '.$e->getMessage();}
                echo '<p>Dòng '.($i+2).' · '.esc_html($note).'</p>';
            }
            $state['rows']=$valid;
            $next='apply';
        }elseif($stage==='apply' && isset($state['rows']) && ($_POST['confirm']??'')==='1'){
            if(!add_option('wbc_running',time(),'','no')) throw new RuntimeException('Có tác vụ khác.');
            try{
                $state=get_transient($key);
                if(!$state) throw new RuntimeException('Phiên đã hết hạn.');
                foreach(array_slice($state['rows'],0,20,true) as $i=>$data){
                    try{$note='Đã ghi #'.ml_save_product(ml_product_data($data,$state['update']));}
                    catch(RuntimeException $e){$note=$e->getMessage();}
                    echo '<p>Dòng '.($i+2).' · '.esc_html($note).'</p>';
                    unset($state['rows'][$i]);
                }
                delete_transient($key);
            }finally{delete_option('wbc_running');}
            $next='apply';
        }else throw new RuntimeException('Phiên hết hạn hoặc thiếu xác nhận.');
        if($state['rows']){
            if($next==='apply'){
                ml_transfer_form('ml_sheet','Còn '.count($state['rows']).' dòng');
                echo '<label><input required type="checkbox" name="confirm" value="1"> Xác nhận ghi tối đa 20 dòng hợp lệ</label> ';
            }
            set_transient($key,$state,1200);
            echo '<input type="hidden" name="token" value="'.esc_attr($token).'"><input type="hidden" name="stage" value="'.$next.'"><button>'.($next==='preview'?'Xem trước':'Ghi lô tiếp theo').'</button></form>';
        }else delete_transient($key);
    }catch(Throwable $e){echo '<p>'.esc_html($e->getMessage()).'</p>';}
    echo '<p><a href="'.esc_url(admin_url('admin.php?page=ml-tools')).'">Về công cụ</a></p>';
    exit;
});
