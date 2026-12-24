<?php
// Read-only checks for a local 2.3 installation with demo content.
if(PHP_SAPI!=='cli' || !defined('ABSPATH') || wp_get_environment_type()!=='local') exit(1);
require __DIR__.'/verify-import.php';
function ml_verify($ok,$message){
    if(!$ok) throw new RuntimeException($message);
    echo "OK ".$message.PHP_EOL;
}
$terms=get_option('wbc_categories');
$term=$terms['handheld']['vi'];
$card=['category'=>$term,'enabled'=>1,'display_title'=>'QA'];
$settings=['selection_mode'=>'manual','cards'=>[$card,$card,['category'=>0,'enabled'=>1]]];
$cards=wb_home_groups($settings);
ml_verify(count($cards)===1 && $cards[$term]['display_title']==='QA' && get_term($term)->name!=='QA','Override chỉ trong thẻ');
ml_verify(!wb_home_groups(['selection_mode'=>'manual']),'Không tự bù nhóm');
$dup=['field_wbc_block_groups_cards_category'=>$term];
$row=['acf_fc_layout'=>'groups','field_wbc_block_groups_selection_mode'=>'manual','field_wbc_block_groups_cards'=>[$dup,$dup]];
ml_verify(apply_filters('acf/validate_value/key=field_wbc_root_blocks',true,[$row])!==true,'Cảnh báo trùng danh mục');
$row['field_wbc_block_groups_cards']=[$dup];
ml_verify(apply_filters('acf/validate_value/key=field_wbc_root_blocks',true,[$row,$row])!==true,'Cảnh báo trùng khối');
$news=array_map('intval',array_map('get_option',['wb_seed_a1','wb_seed_a2','wb_seed_a3','wb_seed_a4']));
$manual=['featured_news'=>$news[0],'secondary_mode'=>'manual','secondary_news'=>array_merge([pll_get_post($news[1],'ko')],$news,$news)];
ml_verify(wb_home_picks($manual,true)===$news,'Đúng thứ tự và ngôn ngữ, không trùng bài');
$product=(int)get_option('wb_seed_p1');
ml_verify(wb_home_picks(['selection_mode'=>'manual','selected'=>[$product,0,$product,$news[0]],'fill'=>0],false)===[$product],'Đúng loại sản phẩm');
ml_verify(wb_find_devices(wb_public_args('wb_device'),'ICP-750')->found_posts===1,'Tìm model');
ml_verify(!wb_find_devices(wb_public_args('wb_device'),'no-such-product-qa')->found_posts,'Không kết quả');
ml_verify(count(wbc_schema_fields())===18,'18 nhóm ACF');
