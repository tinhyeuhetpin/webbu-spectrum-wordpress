# WB-003 · Web Bư Spectrum 2.1.0 · 23/12/2026

| Mục | Thực hiện | Giới hạn |
|---|---|---|
|01|ACF Pro 6.5.0.1, 14 nhóm PHP|Chưa xác minh chữ ký nhà phát hành|
|02|Polylang Pro 3.7.3, VI và KO|Không dùng license production|
|03|Polylang xác định ngôn ngữ, giữ wrapper v2 khi chưa nâng cấp|Cần duyệt URL cũ trước khi đặt 301|
|04|Menu Web Bư và 5 trang tùy chọn ACF|Địa chỉ, giờ và chân trang có ô VI và KO riêng|
|05|Gallery dùng ID attachment và Media Library|Đảo thứ tự qua API, chưa kéo chuột mọi trường|
|06|Repeater thông số 6 cột nhập, 5 cột hiển thị|Không đồng bộ theo vị trí|
|07|Flexible Content trên Page, 10 layout|Chưa kiểm tra mọi tổ hợp khối|
|08|Taxonomy phân cấp, 6 cặp nhóm, lọc và trang term|Đối chiếu thủ công nếu trùng slug|
|09|Core giữ CPT và quản trị khi đổi theme|Tắt Core chỉ còn chế độ hiển thị hạn chế|
|10|Đường dẫn vi và ko, menu, taxonomy, chuyển 302|CPT dùng thiet-bi và bai-viet để tránh xung đột Page|
|11|Dry-run, backup SQLite, 25 mục/lượt, log, rollback mềm|Chưa hỗ trợ sao lưu MySQL và hoàn nguyên toàn bộ trong giao diện|
|12|Model, thương hiệu, gallery dùng sync, cấu trúc lặp copy_once|Các trường chưa thử ghi được đánh dấu trong mapping|

Chi tiết kiểm thử trong TEST-REPORT.md. Chưa phê duyệt triển khai production.
