# Kiểm thử WB-008 · 27/12/2026

Windows, PHP 8.4.13, SQLite, WordPress 7.2, ACF Pro, Polylang Pro, Chrome qua Playwright. Một bản nâng cấp có CF7 và chặn thư. Không sửa website thật.

| Ca | Dữ liệu và bằng chứng |
|---|---|
| 01–02 | ICP-750 có model, hãng và xuất xứ. Ảnh 01 hiện ba trường, ảnh 02 thay bằng CO/CQ. Máy thiếu model vẫn mở được. |
| 03–06 | Mô tả ngắn trên máy minh họa, đoạn dài khoảng 200 từ trên ICP-750. Đo khoảng cách 20 px. Nhấn mở và thu gọn, không nối đoạn vào giới thiệu. Thử trùng Mẫu thử trong hai trường có cảnh báo. Thiếu mô tả không sinh từ bảng. |
| 07–10 | Nội dung chỉ có bảng trên DF-1600. tests/specifications.html có 3 cột, 11 hàng, 24 ô, rowspan 6 và 3, colspan 3. So sánh từng th/td, hai chiều gộp và chữ sau khi cập nhật. Cấu trúc khớp. |
| 11 | 50 hàng × 5 cột. Tại khung 390 px, vùng đọc 354 px, bảng rộng 690 px và cuộn được 336 px đến mép phải. Không tràn trang ở 15 chiều rộng. |
| 12–14 | Mẫu HTML đại diện lớp xl65, MsoTableGrid và google-sheets-html-origin, mỗi bảng 11 hàng. Đã thử TSV có xuống dòng trong ô, văn bản thiếu cột và vượt giới hạn. Không coi là thử trực tiếp từ ứng dụng Office hoặc Sheets thật. |
| 15–18 | Loại định dạng 1800 px và ảnh nguồn thử, giữ chuỗi dài, ô trống, số 0, dấu âm, ≤ ≥ µ ± ×, sup, sub, strong, em và br. Hai bảng trong editor có thể hoàn tác. tests/table-check.php kiểm tra hai bảng qua hai lượt lọc. |
| 19–21 | Mẫu có repeater cũ hiển thị giá trị 0. Sao chép kèm bảng trong nội dung và chọn nguồn nội dung chỉ còn một bảng. Bản Hàn giữ liên kết, HTML, dấu tiếng Hàn và ô gộp sau khi đổi bản Việt. |
| 22–25 | Ảnh gallery và bảng Gutenberg cùng trang. Thử ảnh bị xóa, chuyển thumbnail, nhân bản nháp giữ nguyên HTML, xuất XLSX và tạo nháp qua trình nhập. Bài có mật khẩu không hiện CO/CQ hoặc bảng khi chưa mở khóa. |

## Chu trình và giao diện

- Gutenberg trong iframe thật, phát sự kiện paste bằng DataTransfer thử nghiệm, kiểm tra xem trước và chèn. Lưu nháp → mở lại → xuất bản → mở lại → sửa ô → cập nhật → mở lại. Khối hợp lệ và so sánh nội dung sau lưu. Bảng công khai được kiểm tra lại theo từng ô. Không sử dụng clipboard cá nhân.
- Kiểm tra 17 tuyến gồm trang chủ và danh sách VI/KO, chi tiết VI/KO, danh mục, tin, bài tin, liên hệ, phân trang, lọc, tìm kiếm, mật khẩu và 404. Đo scrollWidth và khung gallery, nút, tóm tắt, bảng ở 320×568, 360×800, 375×812, 390×844, 414×896, 430×932, 768×1024, 820×1180, 1024×768, 1280×720, 1366×768, 1440×900, 1536×864, 1920×1080 và 2560×1440. Không phát hiện tràn ngang toàn trang.
- Mở menu mobile. Trang liên hệ có CF7, QR và nút nổi. Không gửi biểu mẫu. Zoom CSS trên trang dài 80%, 90%, 110%, 125%, 150%, 200% không tràn ngang. Chưa xác minh mức zoom hệ thống Chrome hoặc thiết bị thật.
- Cài sạch và nhập hai lượt có 19 cặp bài, 6 cặp danh mục, 9 khối mỗi trang chủ, 19 nhóm ACF. Kiểm tra CLI thứ tự, thẻ, tìm model và nguồn. Xác minh JSON cấu hình thiếu trường mới, ghi và khôi phục CO/CQ. Kiểm tra hai bộ ZIP bằng WordPress Upgrader từ 2.5 lên 2.6. SHA-256 tập ID, menu_order, ngày, nội dung, slug, tiêu đề, meta, wb_pages, wbc_categories, theme mods trước và sau giống nhau trên từng máy.
- Bộ 20 ảnh trong screenshots gồm 01–04 tổng quan và cấu hình, 05–08 editor, 09–15 bảng và chi tiết, 16–17 KO và ACF cũ, 18–19 hồi quy trang chủ và danh sách, 20 nâng cao. Đã xem ảnh sau khi chụp.

Chưa đo trực tiếp MySQL, Safari, Firefox, thao tác clipboard hệ điều hành, toàn bộ chu trình Classic Editor hoặc mọi tùy chọn Polylang Pro. Không dùng kết quả này để xác nhận chứng nhận thực tế của từng thiết bị.

Thử thêm trên bản local với một khối ảnh Gutenberg và bảng kỹ thuật trong cùng post_content. Khi chọn tự động, bảng ACF và bảng trong bài cùng hiện, có một cảnh báo. Chọn Trong nội dung chi tiết giữ ảnh, rowspan và một bảng. Đường dẫn test.pdf trên máy QA ban đầu không có tệp. Bổ sung PDF thử cục bộ và kiểm tra lại liên kết tải catalogue trả 200 application/pdf. Không xác nhận tệp catalogue trên production.

Giả lập chế độ Classic bằng bộ lọc WordPress local, dán HTML vào TinyMCE trực quan. Giữ 11 hàng, caption, rowspan 6 và colspan 3 trong editor. Chưa thử lưu lại ở chế độ này.
