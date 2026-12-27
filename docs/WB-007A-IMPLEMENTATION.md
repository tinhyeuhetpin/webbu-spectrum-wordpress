# Triển khai WB-007A

Theme header.php gọi wb_switcher một lần. inc/routing.php dùng đích Polylang và ánh xạ term. inc/helpers.php, style.css, assets/ui.js hỗ trợ các kiểu hiển thị. assets/images/flags chứa vn.svg và kr.svg, mã ngôn ngữ là vi và ko. Core includes/appearance.php khai báo tùy chọn, config.php đọc cấu hình cũ.

Core webbu-core.php nạp includes/order.php. admin.php đặt menu, order-screen.php chỉ tải order.js và order.css tại ml-order. jQuery UI Sortable đi kèm WordPress. Một danh sách toàn cục mỗi ngôn ngữ. Các dòng bị lọc giữ chỉ số. Thử lại logic không ghi bằng tests/order-check.php trong CLI sau khi nạp WordPress ở chế độ quản trị.

AJAX kiểm tra nonce, manage_options, edit_post, phiên bản, cặp dịch và toàn bộ tập ID công khai. Khóa theo tên option duy nhất, hết hạn sau 10 phút. Chỉ cập nhật menu_order khác biệt theo ID, trạng thái, loại và giá trị cũ trong giao dịch. Dùng bảng hỗ trợ giao dịch như InnoDB để hoàn tác khi lỗi. Làm mới cache từng bài. ml_order_previous không tự nạp, lưu một danh sách trước thay đổi. ml_order_active bật sau lần lưu đầu. Không đổi ngày đăng. Không bật đồng bộ metadata. Polylang local không bật đồng bộ thứ tự trang.

Truy vấn danh sách hiện có trong inc/catalog.php đã dùng menu_order tăng, ngày giảm và ID tăng trước phân trang. Tìm model giữ điều kiện cũ. Không cần lọc toàn cục. Chọn tay dùng post__in. Sản phẩm nổi bật tự động vẫn ưu tiên wbc_priority, thứ tự chung có thể phân hạng khi bằng ưu tiên. Không có truy vấn lấy toàn bộ ID cho khách.
