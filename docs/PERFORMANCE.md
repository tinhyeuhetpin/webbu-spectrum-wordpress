# WB-003 · Hiệu năng · 23/12/2026

Chrome headless và Lighthouse CLI, trang chủ tiếng Việt khi đăng xuất, PHP 8.4.13, WP 7.2 và SQLite trên cùng máy. Mỗi giá trị là trung vị ba lần theo preset desktop và mobile. Các bản cài tách biệt, không có cache toàn trang. Không suy rộng sang môi trường thật.

|Phiên bản|Thiết bị|Performance|Accessibility|SEO|LCP ms|CLS|Request|Byte tải|
|---|---|---:|---:|---:|---:|---:|---:|---:|
|2.0|Desktop|100|100|100|616|0,00060|37|718885|
|2.1|Desktop|99|100|100|614|0,00074|37|675214|
|2.0|Mobile|93|100|100|2637|0|31|560183|
|2.1|Mobile|93|100|100|2637|0|31|516512|

Đo riêng bằng curl tới localhost cho TTFB trung vị 476 ms ở v2 và 696 ms ở v2.1. Khi chạy qua PHP CLI với trang chủ có 6 nhóm, số truy vấn WordPress trung vị từ 19 lên 57, bộ nhớ đỉnh từ 44 lên 56 MiB. Kết quả CLI dùng để so sánh tương đối. Thời gian LCP là mô phỏng của Lighthouse, không cùng lượt với curl.

Trước tối ưu v2.1, trace cho thấy 150 truy vấn. Chỉ lấy các tùy chọn chung và nạp theo lô giúp giảm 93 truy vấn. Chi phí máy chủ vẫn tăng khi bật hai plugin Pro và dịch taxonomy. LCP mobile còn vượt 2,5 giây. Cần kiểm tra cache tách VI và KO cùng tốc độ máy chủ thực.
