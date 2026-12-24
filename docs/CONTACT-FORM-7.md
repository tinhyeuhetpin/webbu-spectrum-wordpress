# Biểu mẫu tư vấn MaxLab

Mở MaxLab → Liên hệ → Biểu mẫu tư vấn. Giữ plugin đang hoạt động. Chọn Sử dụng biểu mẫu có sẵn, đặt mặc định VI và KO theo tên. Lựa chọn riêng cho trang chủ hoặc liên hệ được ưu tiên. Bật từng vị trí, lưu và mở Xem trước đã lưu. Bấm Sửa để thay nhãn nút, thư và thông báo bằng trình soạn CF7.

Nếu thiếu, quản trị viên có quyền sửa CF7 bấm Tạo biểu mẫu tư vấn MaxLab. Công cụ dùng ID nội bộ đã ghi và dò tên để tránh trùng. Nếu đã có tên tương ứng, chọn thủ công. Form cũ giữ nguyên. Mẫu trong bộ bàn giao là nội dung tab Form. Tên và điện thoại bắt buộc. Email và lời nhắn có thể bỏ trống.

Thư mẫu VI có tiêu đề [MaxLab] Yêu cầu tư vấn từ [your-name], đích marketing@maxlab-jsc.com. Kiểm tra From thuộc tên miền được SMTP cấp quyền. Thay địa chỉ mặc định wordpress@tên-miền nếu cần. Xác minh máy chủ, cổng, mã hóa, tài khoản, SPF và DKIM với đơn vị vận hành. Không nhập mật khẩu trong theme. Reply-To chỉ thêm cho mẫu do MaxLab tạo nếu email hợp lệ. Trên staging phải chặn thư ra ngoài trước khi thử. Kiểm tra cả khi bỏ trống email và khi nhập sai.

Tham khảo [hướng dẫn CF7](https://contactform7.com/docs/) và [tải CSS và JS theo trang](https://contactform7.com/loading-javascript-and-stylesheet-only-when-it-is-necessary/). Theme xét khối đang bật, shortcode, block và widget đã đăng ký. Với nơi chèn động khác, dùng bộ lọc maxlab_has_contact_form trước wp_head. Kiểm tra AJAX sau khi thay cache hoặc minify.
