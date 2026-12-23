# Kiểm thử WB-003 · 23/12/2026

Môi trường local Windows, WordPress 7.2, PHP 8.4.13, SQLite Database Integration, ACF Pro 6.5.0.1 và Polylang Pro 3.7.3. Chạy PHP lint trước đóng gói. Không nhập license. Không thử trên website thật.

| Bài thử | Kết quả quan sát |
|---|---|
| A · Cài mới | Giải nén trực tiếp hai ZIP cài đặt vào đúng thư mục của WordPress sạch, kích hoạt bằng API WordPress. Nhập mới rồi bổ sung. Sau hai lần có 4 cặp Page, 9 cặp thiết bị, 6 cặp tin, 6 cặp term. Đã kiểm tra liên kết hai chiều từng bài, gán nhóm và 9 khối mỗi trang chủ qua tests/verify-import.php. |
| B · Nâng cấp | Dùng bản sao v2 có sửa tên, nội dung, trường KO, ID ảnh không hợp lệ, PDF, MP4 và thêm tin nháp thiếu dịch. Quét 20 nguồn, tạo 19 cặp và báo mục chưa dịch. Lần hai vẫn 19 cặp, 18 thiết bị và 12 tin đã đăng. 103 mục meta _wb_* giữ giá trị sau migration và rollback. |
| B · Phục hồi | Đã phục hồi bản backup SQLite vào bộ nhớ, integrity_check trả ok, có 9 máy gốc. Phát hiện khóa tiến trình đi theo bản sao đầu, đã sửa để bỏ khóa và tham chiếu backup cũ trong snapshot. Rollback mềm để lại bài Hàn đã sửa, chuyển 18 bài còn lại về nháp. Không thử khôi phục toàn bộ uploads. |
| C · Sản phẩm | Thử hai ảnh Media Library bằng API, đảo gallery từ 44,45 thành 45,44, cả VI và KO thay đổi đúng. Model đồng bộ, mô tả khác nhau. Đảo rồi xóa một trong hai dòng thông số VI, dữ liệu KO độc lập. ID ảnh cũ không hợp lệ được báo để soát. Chưa thử mọi thao tác kéo chuột, upload catalogue qua UI hay phát YouTube. |
| D · Trang chủ | ACF đọc 9 khối mỗi bản. Ẩn danh mục bản Việt bằng API vẫn giữ khối Hàn. Chân trang VI/KO lưu riêng. Đã điền tên công ty qua Options Page, tải lại vẫn còn. Đã mở trường Banner và Homepage. Chưa thử hết căn lề, tổ hợp ẩn và kéo thả bằng chuột. |
| E · Ngôn ngữ | Chuyển chi tiết ICP-750, tin đầu, liên hệ và nhóm XRF sang đúng bản KO. Bộ lọc XRF trả 4 máy, tìm 10000 trả 1 máy, trang 2 trả 3 máy. URL cũ wb_lang, wb_device và page_id chuyển về đường dẫn mới. Mỗi trang kiểm tra có 1 canonical, 2 hreflang hoặc 3 khi có x-default. Sitemap gốc và sitemap thiết bị trả 200 khi bật lập chỉ mục local. Không có sitemap riêng tại /vi/wp-sitemap.xml. Chưa thử với plugin SEO ngoài. |
| F · Dependency | Tắt và bật lần lượt từng plugin trên local. Trang chủ vẫn hiện tiêu đề, sau bật lại giữ 18 máy, 12 tin, 12 term. Không có fatal của theme hoặc Core ở lượt cài sạch cuối. Không cam kết tính năng quản trị khi thiếu plugin. |
| G · Giao diện | Chrome Playwright, chiều rộng 360, 375, 390, 430, 768, 1024, 1366, 1440 và 1920 cho cả hai trang chủ. Một H1 và canonical, đủ 6 nhóm, 6 máy, không tràn ngang hay ảnh hỏng. Đối chiếu ảnh trước và sau ở 1440 và 390. Đã mở ảnh frontend và quản trị, chụp lại sau khi kéo rộng vùng ACF. |

Ở lượt admin có cảnh báo chính sách unload của Chrome, tài nguyên bị hủy khi chuyển màn hình và cảnh báo cập nhật, tải ngôn ngữ từ WordPress.org do chặn HTTP ngoài. Không xem các cảnh báo này là kết quả kiểm thử sạch tuyệt đối. Lượt frontend ZIP cuối không ghi nhận request lỗi trong kịch bản. Nhật ký lỗi của các bản thử trước đó tách khỏi bản phát hành.

Giới hạn còn lại gồm MySQL/MariaDB, tải lớn trên 25 bản ghi, tự phục hồi khóa sau khi tiến trình bị ngắt, kiểm thử toàn bộ quyền Editor, PHPStan, Safari, máy thật và từng trường trong ma trận ACF. Các phép thử dùng cơ sở dữ liệu mẫu, chưa chứng minh khả năng nâng cấp mọi website thực tế.
