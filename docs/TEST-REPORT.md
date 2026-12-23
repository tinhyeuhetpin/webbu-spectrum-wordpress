# Báo cáo kiểm thử MaxLab 2.2.0

WordPress 7.2, PHP 8.4.13, SQLite Database Integration, ACF Pro 6.5.0.1, Polylang Pro 3.7.3 và Chrome qua Playwright trên Windows. Hai plugin thương mại chỉ dùng trong hệ thống local. Không kiểm tra license. Không thay đổi production.

Xem [20 phép thử](WB-004-TEST-MATRIX.md) và [báo cáo lỗi](WB-004-AUDIT-REPORT.md). Hai ZIP được cài qua Plugin_Upgrader và Theme_Upgrader với tùy chọn thay thế trên bản cũ. Đối chiếu logo ID 42, hotline thử, ID trang, máy, danh mục, liên kết dịch và tin đã chọn trước khi chuyển sang cấu hình chụp hình. Cài sạch bằng giải nén ZIP và kích hoạt trong WordPress. Tắt Polylang trên bản sao có 7 nhóm VI, hệ thống trả đủ 7 nhóm và 6 tin VI.

## Lặp lại trên local

- Chạy scripts/package.ps1, cài ZIP trên bản sao độc lập. Sau nhập mẫu, chạy wp eval-file tests/maxlab-check.php với môi trường local và ngôn ngữ VI.
- tests/browser.cjs dùng Playwright, Chrome và Sharp trên demo 6 nhóm. Đặt WB_PORT và WB_SHOTS trỏ tới cổng local và thư mục ảnh có dấu / cuối.
- tests/maxlab.cjs dùng bản thử có đường dẫn /vi/ và /ko/, VI chọn 3 nhóm có nhãn Handheld XRF, KO chọn 2 nhóm, hiển thị 1+3 tin, bật lập chỉ mục trên loopback. Đặt WB_PORT và WB_SHOTS tương tự. Không chạy trên website thật.
- 20 ảnh trong screenshots của bản bàn giao được chụp từ WordPress thật trên local ở nhiều thời điểm chỉnh sửa. Ảnh 06 minh họa sau khi kéo. Không có dữ liệu khách hàng.

Giới hạn còn lại gồm kiểm thử MySQL, cache hosting, Safari thực, toàn bộ thao tác chọn và gỡ ảnh qua Media Library, toàn bộ trang chưa dịch và kiểm toán accessibility. Không phát sinh cuộc gọi hay email thật.
