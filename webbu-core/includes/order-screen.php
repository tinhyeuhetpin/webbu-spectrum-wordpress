<?php
defined('ABSPATH') || exit;
add_action('admin_menu',function(){
    $screen=add_submenu_page('wb','Sắp xếp sản phẩm','Sắp xếp sản phẩm','manage_options','ml-order','ml_order_page');
    add_action('load-'.$screen,function(){
        wp_enqueue_script('ml-order',plugins_url('order.js',__FILE__),['jquery-ui-sortable'],WBC_PLUGIN_VERSION,true);
        wp_enqueue_style('ml-order',plugins_url('order.css',__FILE__),[],WBC_PLUGIN_VERSION);
    });
},15);
function ml_order_page(){
    if(!current_user_can('manage_options')) return;
    echo '<div class="wrap ml-order"><h1>Sắp xếp sản phẩm</h1>';
    if(!wbc_live()){
        echo '<p>Cần bật Polylang và cấu hình đầy đủ tiếng Việt và tiếng Hàn.</p></div>';
        return;
    }
    $lang=($_GET['language']??'')==='ko'?'ko':'vi';
    $state=ml_order_state();
    $links=$lang==='vi'?$state['links']:array_flip($state['links']);
    $ids=array_keys($state[$lang]);
    if($ids){
        update_meta_cache('post',$ids);
        update_object_term_cache($ids,'wb_device');
    }
    $page=get_option('wb_pages')['products']??0;
    $target=$page?pll_get_post($page,$lang):0;
    $backup=get_option('ml_order_previous',[]);
    wp_localize_script('ml-order','mlOrder',['version'=>ml_order_version($state),'nonce'=>wp_create_nonce('ml_save_order'),'language'=>$lang]);
    ?>
    <p>Kéo thả sản phẩm để thay đổi vị trí hiển thị trên website, sau đó nhấn Lưu thứ tự.</p>
    <div class="ml-tools">
    <select id="ml-lang" aria-label="Ngôn ngữ">
    <?php foreach(['vi'=>'Tiếng Việt','ko'=>'한국어'] as $key=>$name) echo '<option value="'.$key.'" '.selected($key,$lang,false).'>'.$name.'</option>';?>
    </select>
    <select id="ml-category" aria-label="Danh mục"><option value="">Tất cả danh mục</option>
    <?php foreach(get_terms(['taxonomy'=>WBC_TAX,'lang'=>$lang,'hide_empty'=>false]) as $term) echo '<option value="'.intval($term->term_id).'">'.esc_html($term->name).'</option>';?>
    </select>
    <input id="ml-search" type="search" placeholder="Tìm theo tên hoặc model" aria-label="Tìm theo tên hoặc model">
    <strong id="ml-total"></strong>
    <?php if($target && get_post_status($target)==='publish'):?><a target="_blank" rel="noopener" href="<?=esc_url(get_permalink($target))?>">Xem trang sản phẩm ↗</a><?php endif;?>
    </div>
    <p>Chỉ các sản phẩm đang hiện đổi chỗ cho nhau. Số trên dòng là vị trí toàn danh sách. Bỏ bộ lọc để chọn bất kỳ vị trí nào.</p>
    <div class="ml-tools ml-save">
    <button class="button button-primary" id="ml-submit">Lưu thứ tự</button>
    <button class="button" id="ml-undo">Hoàn tác thay đổi chưa lưu</button>
    <?php if($backup):?><button class="button" id="ml-restore">Khôi phục thứ tự trước lần lưu (<?=esc_html(strtoupper(implode(', ',array_keys($backup))))?>)</button><?php endif;?>
    <label><input type="checkbox" id="ml-sync" <?php checked($state['sync']);?>> Đồng bộ thứ tự với bản dịch</label>
    <span role="status" id="ml-status"></span>
    </div>
    <div class="ml-table"><table class="widefat striped"><thead><tr>
    <th>Kéo</th><th>Vị trí</th><th>Ảnh</th><th>Sản phẩm</th><th>Model</th><th>Danh mục</th><th>Bản dịch</th><th>Di chuyển</th>
    </tr></thead><tbody>
    <?php foreach($ids as $i=>$id):
        $terms=get_the_terms($id,WBC_TAX);
        if(!is_array($terms)) $terms=[];
        $model=get_post_meta($id,'wbc_model',true)?:get_post_meta($id,'_wb_model',true);
        $title=get_the_title($id);
        ?>
        <tr data-id="<?=$id?>" data-categories="<?=esc_attr(implode(',',wp_list_pluck($terms,'term_id')))?>">
        <td class="ml-grip"><span class="dashicons dashicons-move" aria-hidden="true"></span></td>
        <td><input type="number" min="1" max="<?=count($ids)?>" value="<?=$i+1?>" aria-label="<?=esc_attr('Vị trí '.$title)?>"></td>
        <td><?=get_the_post_thumbnail($id,'thumbnail',['loading'=>'lazy','sizes'=>'48px','alt'=>''])?:'<span class="dashicons dashicons-format-image" title="Chưa có ảnh"></span>'?></td>
        <td><strong><?=esc_html($title)?></strong><br><a href="<?=esc_url(get_edit_post_link($id,'raw'))?>">Chỉnh sửa</a></td>
        <td><?=esc_html($model)?></td><td><?=esc_html(implode(', ',wp_list_pluck($terms,'name')))?></td>
        <td><?=isset($links[$id])?'Đã liên kết':'Chưa có'?></td>
        <td><div class="ml-moves">
        <?php foreach(['first'=>['Đưa lên đầu','arrow-up-alt2'],'up'=>['Lên một vị trí','arrow-up-alt'],'down'=>['Xuống một vị trí','arrow-down-alt'],'last'=>['Đưa xuống cuối','arrow-down-alt2']] as $key=>[$label,$icon]):?>
        <button class="button" data-move="<?=$key?>" aria-label="<?=esc_attr($label.' · '.$title)?>" title="<?=$label?>"><span class="dashicons dashicons-<?=$icon?>" aria-hidden="true"></span></button>
        <?php endforeach;?>
        </div></td></tr>
    <?php endforeach;?>
    </tbody></table></div></div>
    <?php
}
