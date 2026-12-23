<?php
defined('ABSPATH') || exit;

function wbc_choices($layout){
    $manual=['Chế độ chọn','button_group',['choices'=>['automatic'=>'Tự động','manual'=>'Thủ công'],'default_value'=>'automatic']];
    $on=['Hiển thị','true_false',['default_value'=>1]];
    $fill=['Tự bù bằng nội dung mới nhất','true_false'];
    if($layout==='groups') return [
        'selection_mode'=>$manual,
        'show_labels'=>['Hiện nhãn','true_false',['default_value'=>1]],
        'show_descriptions'=>['Hiện mô tả','true_false',['default_value'=>1]],
        'show_empty_categories'=>['Hiện nhóm rỗng khi tự động','true_false',['default_value'=>1]],
        'desktop_columns'=>['Số cột máy tính','select',['choices'=>[2=>'2',3=>'3',4=>'4'],'default_value'=>3]],
        'cards'=>['Danh mục hiển thị trên trang chủ','repeater',[
            'category'=>['Danh mục','taxonomy',['taxonomy'=>WBC_TAX,'field_type'=>'select','return_format'=>'id',
                'add_term'=>0,'load_terms'=>0,'save_terms'=>0,'required'=>1,'instructions'=>'Chọn một nhóm cùng ngôn ngữ. Kéo dòng để đổi vị trí.']],
            'enabled'=>$on,'short_label'=>'Nhãn riêng','display_title'=>'Tiêu đề riêng','short_description'=>['Mô tả riêng','textarea',['rows'=>2]],
            'image'=>['Ảnh riêng','image'],'label_mode'=>['Nhãn','select',['default_value'=>'default','choices'=>['default'=>'Theo mặc định','show'=>'Hiện','hide'=>'Ẩn']]]
        ]]
    ];
    if($layout==='products') return [
        'selection_mode'=>$manual,'selected'=>['Sản phẩm','relationship',['post_type'=>['wb_device'],'return_format'=>'id','post_status'=>['publish']]],
        'count'=>['Số sản phẩm','number',['min'=>1,'max'=>48,'default_value'=>6]],
        'fill'=>['Tự bù sản phẩm mới nhất','true_false',['default_value'=>0]]
    ];
    if($layout!=='news') return [];
    $query=['post_type'=>['wb_news'],'return_format'=>'id','post_status'=>['publish']];
    return [
        'featured_news'=>['Bài viết nổi bật','post_object',$query+['allow_null'=>1,'multiple'=>0,'ui'=>1,
            'instructions'=>'Bài viết được chọn sẽ xuất hiện ở khung lớn bên trái trên trang chủ. Nếu bỏ trống, hệ thống sẽ chọn bài mới nhất.']],
        'secondary_mode'=>['Chọn bài phụ',$manual[1],$manual[2]],
        'secondary_news'=>['Bài viết phụ','relationship',$query+['instructions'=>'Kéo thả để sắp xếp. Bài nổi bật được loại tự động.']],
        'secondary_count'=>['Số bài phụ','number',['max'=>12,'default_value'=>3]],'fill'=>$fill,
        'show_date'=>['Hiện ngày','true_false',['default_value'=>1]],'show_topic'=>['Hiện chuyên mục','true_false',['default_value'=>1]],
        'show_excerpt'=>['Hiện mô tả','true_false',['default_value'=>1]],'view_all_label'=>'Nhãn xem tất cả',
        'selected'=>['Lựa chọn 2.1','relationship',$query]
    ];
}
function wbc_editor_lang($id){
    return wbc_pll()?(pll_get_post_language(absint($id))?:pll_current_language()):false;
}
foreach(['taxonomy','relationship','post_object'] as $kind){
    add_filter('acf/fields/'.$kind.'/query',function($args,$field,$id)use($kind){
        if(strpos($field['key'],'field_wbc_')!==0) return $args;
        if($lang=wbc_editor_lang($id)) $args['lang']=$lang;
        if($kind!=='taxonomy') $args['post_status']=['publish'];
        return $args;
    },10,3);
}
add_filter('acf/prepare_field/key=field_wbc_block_news_selected','__return_false');
add_filter('acf/validate_value/key=field_wbc_root_blocks',function($valid,$value){
    if($valid!==true || !is_array($value)) return $valid;
    $layouts=[];
    $lang=wbc_editor_lang($_POST['post_ID']??$_POST['post_id']??0);
    foreach($value as $block){
        $layout=$block['acf_fc_layout']??'';
        if(isset($layouts[$layout])) return 'Mỗi loại khối chỉ được xuất hiện một lần.';
        $layouts[$layout]=true;
        if(($block['field_wbc_block_groups_selection_mode']??'')!=='manual') continue;
        $seen=[];
        foreach((array)($block['field_wbc_block_groups_cards']??[]) as $row){
            $id=absint($row['field_wbc_block_groups_cards_category']??0);
            if(!$id || !term_exists($id,WBC_TAX) || ($lang && pll_get_term_language($id)!==$lang)) return 'Chọn lại danh mục đã xóa hoặc sai ngôn ngữ.';
            if(isset($seen[$id])) return 'Danh mục bị trùng. Mỗi danh mục chỉ được chọn một lần.';
            $seen[$id]=true;
        }
    }
    return true;
},10,2);

add_action('admin_notices',function(){
    $id=absint($_GET['post']??0);
    if(!$id || !current_user_can('edit_post',$id) || !wbc_acf() || get_post_type($id)!=='page') return;
    foreach(wbc_field('blocks',$id)?:[] as $b){
        if(empty($b['enabled'])) continue;
        if($b['acf_fc_layout']==='groups' && ($b['selection_mode']??'')==='manual'){
            $count=0;
            foreach(($b['cards']??[])?:[] as $card){
                if(empty($card['category']) || !term_exists($card['category'],WBC_TAX)) echo '<div class="notice notice-warning"><p>Danh mục đã xóa. Hãy chọn lại hoặc bỏ dòng.</p></div>';
                elseif($card['enabled']) ++$count;
            }
            if(!$count) echo '<div class="notice notice-warning"><p>Khối danh mục sẽ ẩn vì chưa có dòng hợp lệ đang bật.</p></div>';
        }
        if($b['acf_fc_layout']==='news' && !get_posts(['post_type'=>'wb_news','post_status'=>'publish','has_password'=>false,'fields'=>'ids','numberposts'=>1,'lang'=>wbc_editor_lang($id),'suppress_filters'=>false])){
            echo '<div class="notice notice-warning"><p>Chưa có tin công khai trong ngôn ngữ này. Khối tin sẽ ẩn.</p></div>';
        }
    }
});
