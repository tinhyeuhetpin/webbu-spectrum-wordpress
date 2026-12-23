# Kiến trúc 2.1.0

Plugin webbu-core.php đăng ký CPT, taxonomy, hook Polylang và kiểm tra dependency. includes/fields.php là nguồn duy nhất cho định nghĩa ACF. admin.php phụ trách menu và chỉ số, seeds.php giữ bộ mẫu v2, migration.php chuyển từng đối tượng và tools.php điều phối lô, khóa, snapshot và nhật ký.

Theme cổ điển đọc dữ liệu qua wb_read, wb_get và wb_meta. inc/routing.php ánh xạ Page, term và bản dịch, inc/catalog.php lọc danh sách, inc/details.php trình bày bảng, inc/banner.php dùng picture và template. Không đóng gói thư viện Pro. Không cần API dịch bên ngoài.

wb_pages giữ ID Việt. wbc_categories ánh xạ khóa v2 sang hai ID term. wbc_progress lưu hàng đợi, bảng ID, dấu kiểm tra và ghi chú. wbc_schema thay đổi khi xử lý hết hàng đợi. Khóa wbc_running dùng add_option không autoload. Trường ACF tên wbc_* để các khóa tham chiếu _wbc_* không ghi đè _wb_*.

Ranh giới quyền dùng manage_options cho cấu hình và công cụ, kèm publish_posts và publish_pages khi chuyển dữ liệu. Biên tập viên dùng quyền sửa bài WordPress. Ghi cấu hình qua ACF, không mở REST endpoint riêng. Không cache HTML hai ngôn ngữ chung.
