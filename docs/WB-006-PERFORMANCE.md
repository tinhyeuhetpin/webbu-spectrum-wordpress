# Hiệu năng trang thiết bị · 27/12/2026

Chrome, WordPress 7.2, PHP 8.4, SQLite trên cùng máy và cùng URL local /vi/thiet-bi/df-1800-edxrf/. Dữ liệu mô phỏng giữ nguyên. Bản Core dùng đo có header 2.3.0 và hằng phiên bản asset cũ 2.2.0 ở cả hai lượt. Đã kiểm thử nâng cấp riêng với Core 2.3.0 đồng nhất. Không đo trên hosting.

|Chỉ số|Desktop 2.3|Desktop 2.4|Mobile 2.3|Mobile 2.4|
|---|---:|---:|---:|---:|
|Lighthouse Performance|99|99|95|94|
|LCP ms|591|642|2339|2503|
|CLS|0,0060|0,0049|0|0|
|TTFB ms|825|769|828|713|
|Yêu cầu|22|26|12|17|
|Ảnh byte|74384|77964|45344|48924|
|JS byte|3349|26767|3349|26767|
|CSS ngoài byte|17543|18061|17543|18061|
|Truy vấn đến footer|56|58|56|58|
|Đỉnh PHP MiB|58|58|58|58|

Lighthouse một lần mỗi cấu hình, riêng mobile 2.4 dùng trung vị ba lần 2503, 2637, 2497 ms. Điểm đạt 95 desktop và 90 mobile, CLS dưới 0,1. LCP mobile trung vị vượt mục tiêu 2500 ms khoảng 3 ms. Chưa đủ bằng chứng để suy ra tốc độ thực tế. Bản thử CSS riêng ghi 2579 ms, chuyển CSS riêng của trang vào HTML giúp bỏ một yêu cầu chặn hiển thị.

Các hàng từ TTFB dùng trung vị ba ngữ cảnh trình duyệt mới ở 1440 hoặc 390 px sau load 700 ms. Đo lại tuần tự khi không chạy cùng kiểm thử layout vì PHP local đơn luồng. Phiên chạy đồng thời từng ghi TTFB trung vị 1904 và 1434 ms. Tổng JS dao động vì phần mềm trên máy đôi lúc chèn thêm 22512 byte ở cả hai bản. Khi không có phần chèn, JS ghi nhận 3349 → 4255 byte. CSS nội tuyến thuộc HTML. Số request gồm cả tài nguyên của môi trường. Không có tải CF7, YouTube hay MP4 lúc mở URL thử. Ảnh và truy vấn tăng khi hiển thị nhiều thumbnail. Ưu tiên đo lại cache và mạng thực tế trên staging.
