<?php
// Chạy trong CLI sau khi nạp WordPress với WP_ADMIN. Không ghi dữ liệu.
if(PHP_SAPI!=='cli'||!defined('ABSPATH')) exit;
function ml_expect_order($actual,$expected){
    if($actual!==$expected) throw new RuntimeException('Sai thứ tự '.wp_json_encode($actual));
}
ml_expect_order(ml_order_slots([1,2,3,4,5,6],[6,2,4]),[1,6,3,2,5,4]);
$state=['vi'=>[1=>0,2=>0,3=>0],'ko'=>[8=>0,9=>0,10=>0],'links'=>[1=>8,3=>10]];
ml_expect_order(ml_order_plan($state,'vi',[3,2,1],true,false),['vi'=>[3,2,1],'ko'=>[10,9,8]]);
ml_expect_order(ml_order_plan($state,'ko',[10,8,9],false,false),['ko'=>[10,8,9]]);
ml_expect_order(ml_order_plan($state,'ko',[10,8,9],true,false)['vi'],[3,2,1]);
foreach([[1,1,2],[1,2],[1,2,9],[1,2,'3']] as $bad){
    try{ml_order_plan($state,'vi',$bad,true,false);}
    catch(RuntimeException $e){continue;}
    throw new RuntimeException('Danh sách không hợp lệ đã được chấp nhận.');
}
echo "OK thứ tự lọc, đồng bộ hai chiều, thiếu bản dịch và ID sai.\n";
