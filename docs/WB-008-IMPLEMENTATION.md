# Triển khai WB-008

Core includes/fields.php giữ key dựa trên đường dẫn dữ liệu, gom lại bốn nhóm sản phẩm, thêm nhóm cài đặt dùng wbc_global. Model và hãng giữ quy tắc đồng bộ cũ. Mô tả, certificate_mode, certificate_text, spec_source dùng copy_once. Không thay cấu hình đồng bộ toàn cục. config.php chấp nhận JSON cũ bằng cách giữ giá trị hiện tại của các tùy chọn mới bị thiếu. Backup này dành cho cấu hình, không chứa nội dung từng sản phẩm.

workflow.php nhân bản thành nháp và giữ nguồn thông số, ngoại lệ CO/CQ. products.php giữ HTML hợp lệ qua wp_kses_post, nhận cả chuỗi 0. Bảng tính cũ giữ nguyên cột. Không xuất riêng các tùy chọn mới sang Excel.

includes/paste.js đọc ClipboardEvent trong canvas Gutenberg hoặc TinyMCE trực quan. Dùng template trơ và danh sách thẻ cho phép, chuyển cấu trúc sang core/table. Caption dùng figcaption. Dữ liệu ở post_content, không có bảng database mới hay AJAX dựng bảng. Khi chỉ có TSV, không suy đoán ô gộp. paste.php giới hạn asset ở trình sửa wb_device và dùng wp_html_split cùng wp_kses cho bảng đánh dấu ml-technical, giữ nội dung xung quanh. Không thay quyền HTML. Dùng luồng lưu WordPress và ACF sẵn có.

Theme single-wb_device.php dùng CO/CQ theo ngôn ngữ và ngoại lệ, không tạo mô tả từ nội dung. inc/details.php bỏ ml-original và chỉ ẩn mục specs khi chọn nguồn trong bài hoặc ẩn bảng riêng. assets/product.css, product.js và ui.js giữ bảng nguyên khối, cuộn cục bộ, đo tràn để hiện gợi ý. Khi JavaScript tắt, mô tả vẫn đầy đủ.

Không đổi dữ liệu khi kích hoạt, không đổi lịch đăng, taxonomy, slug hoặc menu_order. Thử CLI sau khi nạp WordPress với WP_ADMIN và người quản trị qua tests/maxlab-check.php, tests/order-check.php, tests/table-check.php.
