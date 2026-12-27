<?php
defined('ABSPATH') || exit;

// Keys are based on the data path, never the label or row position.
require_once __DIR__.'/editor.php';
require_once __DIR__.'/appearance.php';
require_once __DIR__.'/forms.php';
function wbc_fields($path,$definitions){
    $fields=[];
    foreach($definitions as $name=>$definition){
        [$label,$type,$config,$mode]=array_pad((array)$definition,4,null);
        $type=$type?:'text';
        $key=$path.'_'.$name;
        $field=['key'=>'field_wbc_'.$key,'name'=>$path==='root'?'wbc_'.$name:$name,'label'=>$label,
            'type'=>$type,'translations'=>$mode?:'copy_once'];
        if($type==='repeater'){
            $field['sub_fields']=wbc_fields($key,$config);
            $field['layout']='block';
            $field['button_label']='Thêm dòng';
            $field['collapsed']=$field['sub_fields'][0]['key'];
        }else $field+=($config?:[]);
        if(in_array($type,['image','file','gallery'],true)) $field+=['return_format'=>'id','preview_size'=>'medium','instructions'=>'Chọn từ thư viện. Ảnh máy nên dùng nền sáng, 800 × 600 px.'];
        if($type==='true_false') $field+=['ui'=>1];
        if($type==='number') $field+=['min'=>0];
        if(in_array($name,['cards','selected','secondary_news'],true) && strpos($path,'block_')===0 && $key!=='block_news_selected'){
            $mode=$name==='secondary_news'?'secondary_mode':'selection_mode';
            $field['conditional_logic']=[[['field'=>'field_wbc_'.$path.'_'.$mode,'operator'=>'==','value'=>'manual']]];
        }
        $fields[]=$field;
    }
    return $fields;
}
function ml_product_settings(){
    $on=['default_value'=>1];
    return [
        'show_product_facts'=>['Hiện model, thương hiệu và xuất xứ','true_false'],
        'show_product_certificate'=>['Hiện thông tin CO/CQ','true_false',$on],
        'product_certificate_vi'=>['Nội dung tiếng Việt','text',['default_value'=>'Có chứng nhận xuất xứ (CO) và chất lượng (CQ) chính hãng.']],
        'product_certificate_ko'=>['Nội dung tiếng Hàn','text',['default_value'=>'원산지증명서(CO) 및 품질증명서(CQ)가 제공됩니다.']],
        'show_certificate_icon'=>['Hiện dấu tích','true_false',$on],
        'show_product_summary'=>['Hiện mô tả ngắn','true_false',$on],
    ];
}
function wbc_schema_fields(){
    $groups=[];
    $add=function($title,$screen,$defs)use(&$groups){
        [$param,$value]=explode(':',$screen);
        $groups[]=['key'=>'group_wbc_'.sanitize_title($title),'title'=>'MaxLab — '.$title,
            'fields'=>wbc_fields('root',$defs),'location'=>[[['param'=>$param,'operator'=>'==','value'=>$value]]],
            'menu_order'=>count($groups)];
    };
    $on=['Hiển thị','true_false',['default_value'=>1]];
    $image=['Hình ảnh','image'];
    $media=['Video MP4','file',['mime_types'=>'mp4']];
    $rel=['Sản phẩm','relationship',['post_type'=>['wb_device'],'return_format'=>'id']];
    $items=['title'=>'Tiêu đề','body'=>['Mô tả','textarea'],'image'=>$image];
    $add('General Settings','options_page:wb-general',['name'=>'Tên doanh nghiệp','short_name'=>'Tên viết tắt']);
    $add('Brand Identity','options_page:wb-brand',[
        'brand'=>['Logo hãng','image'],'company'=>['Logo công ty','image'],'brand_dark'=>['Logo hãng trên nền tối','image'],
        'company_dark'=>['Logo công ty trên nền tối','image'],'height'=>['Chiều cao desktop (px)','number',['max'=>90]],
        'mobile_height'=>['Chiều cao mobile (px)','number',['max'=>56]],'gap'=>['Khoảng cách (px)','number',['max'=>40]]
    ]);
    $home='page_type:front_page';
    $add('Banner',$home,['slides'=>['Banner','repeater',[
        'name'=>'Tên quản trị','enabled'=>$on,'desktop'=>['Ảnh desktop','image',['instructions'=>'1920 × 640 px, máy ở bên phải']],
        'mobile'=>['Ảnh mobile','image',['instructions'=>'900 × 600 px']],'alt'=>'Văn bản thay thế',
        'title'=>'Tiêu đề','body'=>['Mô tả','textarea'],'primary'=>'Nút chính','url'=>['Liên kết chính','url'],
        'secondary'=>'Nút phụ','link'=>['Liên kết phụ','url'],'align'=>['Căn lề','select',['choices'=>['left'=>'Trái','right'=>'Phải']]],
        'color'=>['Màu chữ','color_picker'],'overlay'=>['Độ phủ nền %','range',['min'=>0,'max'=>100,'default_value'=>0]]
    ]]]);
    $layouts=[];
    foreach(['hero'=>'Banner','groups'=>'Danh mục sản phẩm','products'=>'Sản phẩm nổi bật','about'=>'Giới thiệu','stats'=>'Số liệu','solutions'=>'Năng lực','service'=>'Dịch vụ','video'=>'Video','news'=>'Tin tức và hoạt động','contact'=>'Liên hệ'] as $k=>$label){
        $specific=wbc_choices($k)?:(['video'=>['movie'=>$media,'youtube'=>['YouTube','url']],'contact'=>['button'=>'Nút liên hệ','link'=>['URL','url']]][$k]??[]);
        if(in_array($k,['solutions','service','stats'])) $specific['items']=['Nội dung','repeater',$items];
        $layouts['layout_wbc_'.$k]=['key'=>'layout_wbc_'.$k,'name'=>$k,'label'=>$label,'display'=>'block','max'=>1,
            'sub_fields'=>wbc_fields('block_'.$k,['name'=>['Tên quản trị','text',['default_value'=>$label]],'enabled'=>$on]+ (in_array($k,['groups','news','products'])?array_diff_key($items,['image'=>1]):$items)+$specific)];
    }
    $add('Homepage',$home,['blocks'=>['Bố cục trang chủ','flexible_content',['layouts'=>$layouts,'button_label'=>'Thêm khối','max'=>10]]]);
    $device='post_type:wb_device';
    $add('Product Details',$device,['basic'=>['Thông tin cơ bản','tab'],'model'=>['Model','text',[],'sync'],
        'maker'=>['Thương hiệu','text',[],'sync'],'origin'=>'Xuất xứ','summary'=>['Mô tả ngắn','textarea'],
        'featured'=>['Nổi bật','true_false'],'priority'=>['Thứ tự ưu tiên','number',[
            'conditional_logic'=>[[['field'=>'field_wbc_root_featured','operator'=>'==','value'=>1]]],
            'instructions'=>'Số nhỏ hiển thị trước khi không chọn thủ công trên trang chủ.']]]);
    $add('Product Gallery',$device,['gallery'=>['Thư viện ảnh','gallery',[],'sync'],'clip'=>$media,'video_url'=>['YouTube','url'],
        'cover'=>['Poster','image'],'feature_tab'=>['Đặc điểm','tab'],'features'=>['Đặc điểm','repeater',$items],
        'use_tab'=>['Ứng dụng','tab'],'uses'=>['Ứng dụng','repeater',$items]]);
    $add('Technical Specifications',$device,['specs'=>['Thông số kỹ thuật','repeater',['code'=>'Mã dòng','section'=>'Nhóm','label'=>'Tên thông số','value'=>'Giá trị','unit'=>'Đơn vị','note'=>'Ghi chú']]]);
    $add('Product Documents',$device,['documents'=>['Tài liệu','repeater',['title'=>'Tên tài liệu',
        'kind'=>['Loại','select',['choices'=>['catalogue'=>'Catalogue','datasheet'=>'Datasheet','manual'=>'Manual','certificate'=>'Certificate','other'=>'Khác']]],
        'pdf'=>['Tệp PDF','file',['mime_types'=>'pdf']],'url'=>['URL ngoài','url'],'language'=>'Ngôn ngữ','body'=>'Mô tả']],
        'related_tab'=>['Sản phẩm liên quan','tab'],'related'=>$rel]);
    $add('Product Categories','taxonomy:'.WBC_TAX,[
        'short_label'=>['Nhãn viết tắt','text',['instructions'=>'Dòng chữ nhỏ phía trên tên danh mục. Ví dụ OES, XRF hoặc Handheld XRF.']],
        'show_label'=>['Hiển thị nhãn viết tắt','true_false',['default_value'=>1,'instructions'=>'Tắt để ẩn dòng nhãn trên thẻ.']],
        'display_title'=>['Tiêu đề hiển thị','text',['instructions'=>'Để trống để dùng tên danh mục. Không đổi đường dẫn.']],
        'short_description'=>['Mô tả ngắn','textarea',['rows'=>3,'instructions'=>'Dùng trên thẻ. Để trống để dùng mô tả danh mục.']],
        'picture'=>['Ảnh đại diện','image'],'banner'=>['Ảnh banner','image',['instructions'=>'Ảnh ngang trên trang danh mục.']],
        'sort'=>['Thứ tự','number',['instructions'=>'Số nhỏ đứng trước. Nếu bằng nhau, sắp theo tên rồi ID.']],
        'visible'=>['Hiện tự động trên trang chủ','true_false',['default_value'=>1,'instructions'=>'Chế độ thủ công dùng công tắc từng dòng.']]
    ]);
    $add('News Settings','post_type:wb_news',['lead'=>['Mô tả ngắn','textarea'],'topic'=>'Chuyên mục']);
    $add('Contact','options_page:wb-contact',['phone'=>'Hotline','zalo'=>'Số Zalo','email'=>['Email','email'],'map'=>['Bản đồ','url'],
        'vi'=>'Địa chỉ VI','ko'=>'Địa chỉ KO','hours_vi'=>'Giờ làm việc VI','hours_ko'=>'Giờ làm việc KO',
        'no_phone'=>['Ẩn nút điện thoại','true_false'],'no_email'=>['Ẩn nút email','true_false'],'no_zalo'=>['Ẩn Zalo','true_false'],'no_up'=>['Ẩn nút lên đầu','true_false']]);
    $add('Social Links','options_page:wb-contact',['facebook'=>['Facebook','url'],'linkedin'=>['LinkedIn','url']]);
    $add('Footer','options_page:wb-footer',['intro_vi'=>['Giới thiệu VI','textarea'],'intro_ko'=>['Giới thiệu KO','textarea']]);
    $add('Video','options_page:wb-video',['movie'=>$media,'poster'=>$image,'youtube'=>['YouTube','url'],'hide_demo'=>['Ẩn video mẫu','true_false']]);
    $add('Topbar','options_page:wb-appearance',ml_appearance());
    $add('Ngày đăng tin','options_page:wb-appearance',ml_dates());
    $add('Biểu mẫu tư vấn','options_page:wb-contact',ml_contact_fields());
    $add('Mã QR','options_page:wb-contact',ml_qr_fields());
    $add('Thông tin chung trang chi tiết','options_page:wb-product',ml_product_settings());
    return $groups;
}
add_action('acf/init',function(){
    if(!wbc_acf()) return;
    foreach(wbc_schema_fields() as $group){
        if($group['location'][0][0]['param']==='page_type'){
            $home=get_option('wb_pages')['home']??0;
            if($home && wbc_pll()) foreach(['vi','ko'] as $lang){
                $id=pll_get_post($home,$lang);
                if($id) $group['location'][]=[['param'=>'page','operator'=>'==','value'=>(string)$id]];
            }
        }
        acf_add_local_field_group($group);
    }
    foreach(['product'=>'Cài đặt sản phẩm','appearance'=>'Cài đặt giao diện','general'=>'Cài đặt chung','brand'=>'Logo và nhận diện','video'=>'Video','contact'=>'Liên hệ','footer'=>'Chân trang'] as $slug=>$label){
        acf_add_options_page(['parent_slug'=>'wb','page_title'=>$label,'menu_slug'=>'wb-'.$slug,
            'post_id'=>'wbc_global','capability'=>'manage_options','redirect'=>false,'autoload'=>false,'update_button'=>'Lưu thay đổi']);
    }
});
