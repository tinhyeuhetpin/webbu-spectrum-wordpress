<?php
defined('ABSPATH') || exit;
function wbc_groups(){
    return [
        'oes'=>['OES','Máy quang phổ phát xạ quang học','발광 분광기','Kiểm tra thành phần hợp kim trong sản xuất.','생산 중 합금 조성을 확인합니다.'],
        'xrf'=>['XRF','Máy quang phổ huỳnh quang tia X','X선 형광 분석기','Khảo sát nguyên tố trong vật liệu rắn và bột.','고체와 분말의 원소를 분석합니다.'],
        'handheld'=>['XRF','Máy phân tích XRF cầm tay','휴대용 XRF 분석기','Phân loại vật liệu tại kho hoặc hiện trường.','창고나 현장에서 소재를 선별합니다.'],
        'icpoes'=>['ICP-OES','Máy quang phổ phát xạ plasma','유도 결합 플라즈마 발광 분광기','Phân tích đa nguyên tố trong dung dịch.','용액 내 여러 원소를 분석합니다.'],
        'icpms'=>['ICP-MS','Máy quang phổ khối plasma','유도 결합 플라즈마 질량 분석기','Đánh giá hàm lượng nguyên tố vi lượng.','미량 원소의 농도를 측정합니다.'],
        'libs'=>['LIBS','Máy phân tích quang phổ laser','레이저 유도 붕괴 분광기','Khảo sát thành phần tại một điểm trên bề mặt.','표면의 특정 지점을 분석합니다.']
    ];
}
function wbc_sections(){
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
function wbc_rows(){
    $rows=[
        'home'=>['Thiết bị phân tích quang phổ','분광 분석 장비','',''],
        'products'=>['Sản phẩm','제품','',''],
        'news'=>['Tin tức','소식','',''],
        'contact'=>['Liên hệ','문의','Hãy cho chúng tôi biết loại mẫu và nguyên tố bạn muốn phân tích để được tư vấn chọn máy.','분석할 시료와 원소를 알려 주세요.']
    ];
    $models=[
        ['ICP-750','icpoes','Đối chiếu nhiều nguyên tố trong cùng một dung dịch bằng phổ phát xạ của plasma.','플라즈마 발광으로 용액의 여러 원소를 비교합니다.'],
        ['ICP-10000','icpms','Khảo sát nguyên tố ở hàm lượng thấp bằng cách phân tách ion theo tỉ số khối lượng trên điện tích.','질량 대 전하비로 이온을 구분하여 미량 원소를 조사합니다.'],
        ['DF-1600 EDXRF','xrf','Khảo sát phổ tia X đặc trưng để nhận diện nguyên tố trong mẫu vật liệu.','특성 X선 스펙트럼으로 소재의 원소를 식별합니다.'],
        ['DF-1000 EDXRF','xrf','Xem xét thành phần nguyên liệu đầu vào qua tín hiệu huỳnh quang tia X.','X선 형광 신호로 입고 원료의 조성을 검토합니다.'],
        ['DF-1000E EDXRF','xrf','So sánh mẫu sản xuất với mẫu đối chiếu có nền tương tự bằng phương pháp EDXRF.','EDXRF로 생산 시료와 유사한 매질의 기준 시료를 비교합니다.'],
        ['DF-1500 EDXRF','xrf','Theo dõi sự khác biệt về thành phần giữa các lô vật liệu qua phổ năng lượng tia X.','X선 에너지 스펙트럼으로 로트 간 조성 차이를 확인합니다.'],
        ['OES','oes','Kiểm tra hợp kim trước khi chuyển công đoạn sản xuất.','다음 공정 전에 합금을 검사합니다.'],
        ['XRF cầm tay','handheld','Phân loại mẫu kim loại ngay tại kho nguyên liệu.','창고에서 금속 시료를 선별합니다.'],
        ['LIBS','libs','Khảo sát cục bộ bề mặt bằng xung laser.','레이저 펄스로 표면을 국소 분석합니다.']
    ];
    foreach($models as $i=>[$model,$group,$vi,$ko]){
        $g=wbc_groups()[$group];
        $rows['p'.($i+1)]=[$model,$i===7?'휴대용 XRF':$model,
            $vi."\n\nKhi đánh giá $model, hãy chọn mẫu đại diện cho cả lô điển hình và lô ở sát ngưỡng chấp nhận. So sánh kết quả đo lặp với phương pháp đang dùng trước khi quyết định cấu hình.",
            $ko."\n\n일반 시료와 허용 기준에 가까운 시료를 함께 준비하세요. 장비 구성을 정하기 전에 반복 측정 결과를 기존 방법과 비교하세요.",$group];
    }
    $articles=[
        ['Đọc phổ XRF từ vị trí và cường độ đỉnh','XRF 피크 위치와 세기 읽기','Khi mẫu được kích thích bằng tia X, các nguyên tố phát ra bức xạ có năng lượng đặc trưng. Vị trí đỉnh gợi ý nguyên tố có mặt.','Đỉnh cao hơn chưa đủ để kết luận hàm lượng lớn hơn. Hãy kiểm tra nền mẫu, khả năng chồng đỉnh và đường chuẩn trước khi so sánh hai kết quả.','X선을 받으면 원소마다 고유한 에너지의 빛을 냅니다. 피크 위치로 원소를 추정합니다. 피크 높이를 비교하기 전에 매질과 피크 중첩, 검량선을 확인하세요.'],
        ['Kiểm tra hợp kim trong luyện kim','금속 공정의 합금 검사','Một lô phế liệu có thể chứa nhiều mác thép trông giống nhau. Đo tại một vị trí khó đại diện cho cả lô.','Chia lô theo nguồn, ghi mã từng mẫu và so sánh các nguyên tố dùng để phân biệt mác. Nếu kết quả sát giới hạn, cần đối chiếu với phương pháp đã được xác nhận.','외관이 비슷한 고철에도 여러 강종이 섞일 수 있습니다. 출처별로 시료를 나누고 강종을 구별하는 원소를 비교하세요. 경계값은 검증된 방법으로 확인합니다.'],
        ['Chọn OES hay XRF khi phân loại kim loại?','금속 선별에 OES와 XRF 중 무엇을 쓸까요?','OES tia lửa đo ánh sáng phát ra khi kích thích mẫu dẫn điện. XRF đo tia X đặc trưng và thường giữ nguyên bề mặt mẫu.','Nếu cần phân biệt thép theo cacbon, hãy yêu cầu thử OES với mẫu chuẩn phù hợp. Nếu cần sàng lọc nhanh theo crôm và niken, có thể đánh giá XRF cầm tay.','스파크 OES는 전도성 시료의 발광을, XRF는 특성 X선을 측정합니다. 탄소로 강종을 구분할 때는 OES를, 크롬과 니켈 선별에는 휴대용 XRF를 검토하세요.'],
        ['Ba câu hỏi trước khi chọn máy quang phổ','분광기 선택 전 세 가지 질문','Mẫu ở dạng nào? Nguyên tố nào quyết định chất lượng? Mỗi ca phải trả bao nhiêu kết quả?','Lập bảng ba cột tương ứng cho từng nhóm mẫu. Trong buổi thử, tính cả thời gian chuẩn bị và làm sạch để ước lượng năng suất thực tế của phòng thí nghiệm.','시료 형태, 품질을 결정하는 원소, 교대당 검사 수를 기록하세요. 시연에서는 준비와 세척 시간을 포함해야 실제 처리량을 알 수 있습니다.'],
        ['Vì sao cần mẫu trắng khi phân tích ICP-MS?','ICP-MS 분석에 바탕 시료가 필요한 이유','Khi đo vi lượng, tín hiệu từ dung môi hoặc dụng cụ chứa có thể đáng kể so với tín hiệu của mẫu.','Mẫu trắng đi qua cùng quá trình chuẩn bị giúp nhận biết nguồn nhiễm. Theo dõi tín hiệu theo thời gian để nhận ra bất thường sau mẫu có nồng độ cao.','미량 분석에서는 용매와 용기의 신호도 중요합니다. 같은 전처리를 거친 바탕 시료로 오염을 확인하고 고농도 시료 이후의 신호 변화를 기록하세요.'],
        ['Nhật ký bảo trì thiết bị phòng thí nghiệm','실험실 장비 유지 관리 기록','Nhật ký hữu ích cần liên kết mã máy, ngày kiểm tra và kết quả đo mẫu kiểm soát. Chỉ ghi ngày vệ sinh sẽ khó truy nguyên biến động.','Ghi lại hiện tượng trước và sau bảo trì cùng tên người thực hiện. Đối chiếu tài liệu của nhà sản xuất để xác định lịch kiểm tra theo từng cấu hình.','장비 번호, 점검일과 관리 시료 결과를 연결하세요. 정비 전후의 상태와 담당자를 기록하고 제조사 문서에서 구성별 점검 주기를 확인합니다.']
    ];
    foreach($articles as $i=>[$vi,$ko,$a,$b,$c]) $rows['a'.($i+1)]=[$vi,$ko,"$a\n\n$b",$c];
    return $rows;
}
function wbc_plan($apply=false){
    $pages=get_option('wb_pages',[]);
    $errors=[];
    foreach(wbc_rows() as $k=>$row){
        [$vi,$ko,$body,$translation]=$row;
        $type=isset($row[4])?'wb_device':(strlen($k)==2?'wb_news':'page');
        $id=$pages[$k]??get_option('wb_seed_'.$k);
        if($id && !get_post($id)) $id=0;
        if(!$id){
            $marked=get_posts(['post_type'=>$type,'post_status'=>array_keys(get_post_stati()),'meta_key'=>'_wb_sample','meta_value'=>$k,'numberposts'=>1]);
            if($marked) $id=$marked[0]->ID;
        }
        if(!$id){
            $existing=get_posts(['post_type'=>$type,'post_status'=>array_keys(get_post_stati()),'title'=>$vi,'numberposts'=>1]);
            if($existing) $id=$existing[0]->ID;
        }
        $status=$id?get_post_status($id):false;
        if($id && ($status!=='publish'||get_post_type($id)!==$type)){
            $errors[]=$vi;
            echo '<p>Kiểm tra thủ công #'.intval($id).' '.esc_html($vi).'</p>';
            continue;
        }
        echo '<p>'.($id?'Giữ #'.intval($id):'Tạo mới').' · '.esc_html($vi).'</p>';
        if(!$apply) continue;
        if(!$id){
            $id=wp_insert_post(['post_type'=>$type,'post_status'=>'publish','post_title'=>$vi,'menu_order'=>isset($row[4])?(int)substr($k,1):0,'post_content'=>$body,
                'meta_input'=>['_wb_title'=>$ko,'_wb_body'=>$translation,'_wb_sample'=>$k,'_wb_group'=>$row[4]??'','_wb_version'=>'2.0.0']]);
        }
        if(!$id){$errors[]=$vi;continue;}
        if(wbc_pll() && !pll_get_post_language($id)) pll_set_post_language($id,'vi');
        if($type==='page') $pages[$k]=$id;
        else update_option('wb_seed_'.$k,$id,false);
    }
    if($apply){
        update_option('wb_pages',$pages);
        if(!$errors){
            if(!get_option('wb_data_version')) update_option('wb_data_version','2.0.0');
            if(isset($_POST['front'])){
                update_option('page_on_front',$pages['home']);
                update_option('show_on_front','page');
            }
        }else throw new RuntimeException('Chưa hoàn tất. Kiểm tra '.implode(', ',$errors));
    }
}
