<?php
defined('ABSPATH') || exit;
function wb_groups(){
    return [
        'oes'=>['OES','Máy quang phổ phát xạ quang học','발광 분광기','Kiểm tra thành phần hợp kim trong sản xuất.','생산 중 합금 조성을 확인합니다.'],
        'xrf'=>['XRF','Máy quang phổ huỳnh quang tia X','X선 형광 분석기','Khảo sát nguyên tố trong vật liệu rắn và bột.','고체와 분말의 원소를 분석합니다.'],
        'handheld'=>['XRF','Máy phân tích XRF cầm tay','휴대용 XRF 분석기','Phân loại vật liệu tại kho hoặc hiện trường.','창고나 현장에서 소재를 선별합니다.'],
        'icpoes'=>['ICP-OES','Máy quang phổ phát xạ plasma','유도 결합 플라즈마 발광 분광기','Phân tích đa nguyên tố trong dung dịch.','용액 내 여러 원소를 분석합니다.'],
        'icpms'=>['ICP-MS','Máy quang phổ khối plasma','유도 결합 플라즈마 질량 분석기','Đánh giá hàm lượng nguyên tố vi lượng.','미량 원소의 농도를 측정합니다.'],
        'libs'=>['LIBS','Máy phân tích quang phổ laser','레이저 유도 붕괴 분광기','Khảo sát thành phần tại một điểm trên bề mặt.','표면의 특정 지점을 분석합니다.']
    ];
}
function wb_sections(){
    return [
        'hero'=>['Giải pháp phân tích quang phổ','분광 분석 솔루션','Thiết bị phân tích thành phần nguyên tố phục vụ nghiên cứu, sản xuất và kiểm soát chất lượng vật liệu.','연구, 생산 및 소재 품질 관리를 위한 원소 분석 장비를 소개합니다.'],
        'groups'=>['Danh mục sản phẩm','제품 분류'],
        'products'=>['Sản phẩm nổi bật','주요 제품'],
        'about'=>['Về chúng tôi','회사 소개','MaxLab giới thiệu thiết bị phân tích nguyên tố cho phòng thí nghiệm và nhà máy. Chúng tôi cùng bạn xem xét loại mẫu, mức hàm lượng cần đo và quy trình kiểm tra để chọn phương pháp phù hợp, từ phân loại hợp kim đến phân tích vi lượng trong dung dịch.','MaxLab은 실험실과 생산 현장을 위한 원소 분석 장비를 소개합니다. 합금 선별부터 용액의 미량 분석까지 시료 형태와 농도, 검사 절차에 맞는 방법을 함께 검토합니다.'],
        'solutions'=>['Năng lực và giải pháp','역량 및 솔루션',"Phân tích vật liệu | Xác định nguyên tố cần kiểm tra theo từng nền mẫu.\nThiết bị và công nghệ | So sánh phép đo bằng tia X, laser và plasma.\nTư vấn phòng thí nghiệm | Rà soát mặt bằng, nguồn điện và hạ tầng khí.\nHỗ trợ ứng dụng | Cùng xây dựng tiêu chí đánh giá trên mẫu thực tế.","소재 분석 | 시료별 분석 원소를 정합니다.\n장비와 기술 | X선, 레이저, 플라즈마 방식을 비교합니다.\n실험실 상담 | 공간과 전원, 가스 설비를 검토합니다.\n응용 지원 | 실제 시료로 평가 기준을 정합니다."],
        'service'=>['Dịch vụ và hỗ trợ kỹ thuật','서비스 및 기술 지원',"Lắp đặt và hướng dẫn sử dụng | Chuẩn bị điều kiện vận hành tại chỗ.\nĐào tạo và chuyển giao công nghệ | Trao đổi quy trình đo và đọc kết quả.\nBảo hành và bảo trì | Liên hệ để xác nhận phạm vi theo hợp đồng.\nHỗ trợ kỹ thuật và ứng dụng | Gửi thông tin mẫu và nhật ký thiết bị khi cần tư vấn.","설치 및 사용 안내 | 현장 운영 조건을 준비합니다.\n교육 및 기술 이전 | 측정 절차와 결과 해석을 설명합니다.\n보증 및 유지 관리 | 계약별 범위를 확인해 주세요.\n기술 및 응용 지원 | 시료 정보와 장비 기록을 보내 주세요."],
        'video'=>['Bên trong phòng thí nghiệm','실험실 둘러보기','Video minh họa thiết bị phân tích.','분석 장비 예시 영상입니다.'],
        'news'=>['Tin tức và hoạt động','소식 및 활동'],
        'contact'=>['Bạn đang cần tư vấn thiết bị phân tích?','분석 장비 상담이 필요하신가요?']
    ];
}
function wb_get($key,$default=''){
    static $options;
    // The global switch also controls legacy specs before a data migration.
    if((get_option('wbc_schema') || $key==='show_product_specifications') && function_exists('wbc_acf') && wbc_acf()){
        if(!isset($options)){
            $options=[];
            foreach(array_merge(function_exists('ml_appearance')?array_keys(ml_appearance()+ml_dates()+(function_exists('ml_contact_fields')?ml_contact_fields()+ml_qr_fields():[])):[],wbc_shared(),['vi','ko','hours_vi','hours_ko','intro_vi','intro_ko']) as $name){
                $options[$name]='wbc_global_wbc_'.$name;
            }
            if(function_exists('wp_prime_option_caches')) wp_prime_option_caches(array_values($options));
        }
        if(isset($options[$key])){
            $value=get_option($options[$key],null);
            if($value!==null) return $value;
        }
    }
    return get_theme_mod('wb_'.$key,$default);
}
function wb_copy($key,$pair){
    $vi=wb_get($key.'_vi')?:$pair[0];
    return wb_t($vi,wb_get($key.'_ko')?:$pair[1]);
}
function wb_group($key){
    return wb_family($key)['display_title']??'';
}
