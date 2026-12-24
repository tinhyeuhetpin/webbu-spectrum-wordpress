# Nghiệm thu local · WB-005 · 23–24/12/2026

WordPress 7.2, PHP 8.4.13, SQLite, ACF Pro 6.5.0.1, Polylang Pro 3.7.3, CF7 6.2.6 khi bật. Chạy tests/maxlab-230.php bằng PHP CLI sau bootstrap WordPress local có quyền quản trị, dữ liệu mẫu và hai form riêng nếu có CF7. Không chạy trên production.

|Phần|Thử nghiệm và kết quả|
|---|---|
|Cài sạch|Giải nén hai ZIP, tạo rồi bổ sung mẫu. Giữ 19 cặp nội dung, 6 cặp nhóm, 9 khối mỗi trang chủ và 18 nhóm ACF. Không CF7 vẫn trả 200, có QR ở liên hệ.|
|Nâng cấp|Dùng WordPress Upgrader thay hai thư mục 2.2. Đối chiếu mã kiểm của trang, seed mẫu, ánh xạ danh mục, theme mods, tiêu đề, trạng thái, ngày, slug, nội dung và meta ACF ngoài topic không đổi. Công cụ ghi 3 hoặc 5 mục tùy dữ liệu thử rồi 0. Thử hoàn tác 3 và giữ Sự kiện. Bản sửa hằng phiên bản đã cài lại và qua kiểm tra CLI.|
|01–03|Thanh quản trị có 11 liên kết sửa nhanh, khách không có liên kết hay script sửa. Preview hiển thị tiêu đề thử, tải lại bản công khai không có chuỗi thử. Bản sao nháp tách model và liên kết dịch.|
|04–05|Tạo 00123 cho vi và ko, nhập lại bị chặn. Xuất và đọc cả CSV và XLSX, kiểm tra ô bắt đầu bằng dấu bằng. Cập nhật một phần ICP-750 giữ nội dung, ngày, slug, trích dẫn và trạng thái.|
|06|Đổi và phục hồi màu Topbar, tiêu đề trang chủ, hoàn tác, từ chối JSON khác site.|
|07–09|Tắt đếm không tải track.js. Khi bật không có AJAX đếm lúc mở. Chặn điều hướng khi giả lập điện thoại, email, PDF và catalogue. Ghi đúng từng loại một lượt. Mở Kiểm tra nội dung trong admin. Chưa thử Zalo thật, chưa kiểm chứng tác vụ dọn 90 ngày theo thời gian thực.|
|10|Đối chiếu ảnh quản trị, PDF 8 trang.|
|11–12|Chrome 360 và 1440 px, VI và KO, link và SVG trắng, hover và focus #BDEFFF. Thử màu riêng #FFFABC. Quy tắc visited kiểm tra bằng mã. Không còn ngày ngay dưới ảnh chi tiết. Kiểm tra ngày gốc qua dữ liệu nâng cấp.|
|13|API đọc một form có sẵn, sau hai lần tạo có tổng 3. Dropdown hiển thị đủ. VI và KO có ID riêng. AJAX báo validation_failed khi thiếu tên, mail_sent hai lần với email trống và hợp lệ. pre_wp_mail chỉ ghi cờ kiểm tra. Reply-To chỉ có khi điền email hợp lệ. Chưa kiểm chứng chuyển thư ngoài hoặc gửi riêng mẫu KO.|
|14|Giải mã cục bộ JPG gốc, PNG và ảnh chụp kết xuất đều ra https://maxlab-jsc.com/products/. Thử đổi ảnh Media rồi xóa lựa chọn và phục hồi. Trang liên hệ từ ZIP có ảnh mặc định.|
|15–16|Xem WB-005-PERFORMANCE.md. Đã lint từng PHP, kiểm tra cú pháp JS thay đổi và giữ slug gốc. Không có lỗi thực thi JS trang trong lượt đo giao diện. Log local có cảnh báo WordPress không kết nối được máy chủ cập nhật qua TLS. Không coi là kết quả kiểm thử hosting.|

## Giao diện

Thử trang chủ và liên hệ VI, KO, danh sách sản phẩm, nhóm XRF, ICP-750, danh sách tin, chi tiết tin tại 360, 375, 390, 430, 768, 1024, 1366, 1440 và 1920 px. Không thấy tràn ngang hoặc ảnh đã tải bị hỏng trong 81 tổ hợp. Kiểm tra 48 URL nội bộ thu được, không có phản hồi đầu tiên từ 400 trở lên. Không kiểm tra đích ngoài, cuộc gọi hay tin nhắn thật. Ảnh trong screenshots của bộ bàn giao.

## Trước khi đưa lên hosting

Thử lại cache trang và phân quyền thật, các plugin khác, SMTP có chặn thư, MySQL, Media, cấu hình hai ngôn ngữ và thiết bị thật. Không suy từ điểm local sang tốc độ production.
