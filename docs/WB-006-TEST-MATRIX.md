# Kiểm thử WB-006 · 27/12/2026

Chrome local ở zoom 100%, 320, 360, 375, 390, 430, 768, 820, 1024, 1280, 1366, 1440, 1536, 1920 và 2560 px. Laptop 1366 × 768, 1536 × 864 và 1440 × 900. Chưa đo zoom trình duyệt 80, 125, 150 và 200%.

Đợt rà đầu 54 URL × 14 độ rộng = 756 lần đo. Gồm 23 sản phẩm thử, 18 máy mẫu VI và KO và 13 URL chức năng. Không thấy tràn body, sai vị trí khối hoặc lỗi JavaScript trang. 404 trả đúng 404. Danh sách tìm ICP-750 có 1 thẻ, trang 2 có 6 thẻ. Trang chủ và liên hệ mỗi ngôn ngữ có một form. Không gửi form.

Bản ZIP cuối chạy tests/product-layout.cjs cho cả 23 sản phẩm. Kiểm tra H1, vùng mật khẩu, tọa độ, liên kết nội trang, gallery và phím Enter. Một lần thử trước bị gián đoạn khi thay theme local, đã cài lại đúng cặp và chạy lại toàn bộ. Các kiểm tra riêng dưới đây tổng hợp quá trình phát triển.

|Ca|Dữ liệu và kết quả|
|---|---|
|01|DF-1800 giả lập với đoạn dài, ảnh và bảng. Tại 1440, gallery 587 px và tóm tắt 636 px cùng bắt đầu y=238. Phần dưới rộng 1280. CTA y=516.|
|02–05|Một ảnh không tạo thumbnail. Tám ảnh có tám nút. Ảnh bìa trùng được gộp, thiếu bìa lấy ảnh đầu.|
|06–08|Không ảnh có thông báo. Thiếu tóm tắt có trích đoạn. Tóm tắt dài có liên kết đầy đủ.|
|09–10|30 dòng, 5 hoặc 2 cột có dữ liệu. Kiểm tra PHP riêng xác nhận số 0 và ký hiệu.|
|11–14|Word giả lập chiều rộng 1800 px, bảng Gutenberg có rowspan và colspan, hình ảnh, danh sách số và bullet, chuỗi dài liền. Không tràn ngang.|
|15–17|Tên trùng model, tên VI dài và tiếng Hàn có một H1. Kiểm tra riêng H1 nội dung thành H2 giữ thuộc tính.|
|18|Legacy gallery 8 ảnh, thông số dự phòng. Đã thử trường ACF bị xóa không khôi phục nội dung cũ.|
|19–20|PDF local trả 200, MP4 chỉ nạp sau bấm, readyState 4 và không tự phát. Trang không ACF bổ sung vẫn hiển thị.|
|21–23|Nhiều nhóm, ID ảnh không tồn tại và trang mật khẩu. Không có ảnh thu nhỏ sai, trang khóa chỉ hiện form, không có chi tiết hoặc tài liệu.|

## Cài đặt và giới hạn

Cài ZIP sạch kèm Core 2.3.0, tạo mẫu rồi chạy bổ sung, tests/maxlab-check.php xác nhận 19 cặp nội dung, 6 cặp nhóm, 9 khối mỗi trang chủ và 18 nhóm ACF. Nâng cấp qua Theme_Upgrader từ 2.3.0, cùng mã SHA256 trước và sau cho dữ liệu trang, sản phẩm, tin, meta, ánh xạ nhóm, wb_pages và theme mods trên bản thử Core 2.3.0.

Ảnh 01–20 trong screenshots chụp local. live-before.png là ảnh công khai trước sửa. Ảnh thiết bị minh họa local không phải xác nhận cấu hình máy thật. Log có cảnh báo kết nối TLS tới dịch vụ cập nhật WordPress.org. Không thấy lỗi PHP của template trong lượt cuối. Chưa xác minh MySQL hosting, tệp ngoài, YouTube thực, thiết bị thật, cấu hình cache thật, SMTP, các luồng ghi Excel và JSON trên phiên bản này. Không đổi mã Core.
