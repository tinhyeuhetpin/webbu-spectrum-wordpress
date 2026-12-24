# Nâng cấp dfaic.vn từ 2.2 lên 2.3

1. Sao lưu tệp, uploads, database, theme và Core 2.2. Thử khôi phục trên staging cô lập thư. Ghi lại logo, thứ tự thẻ, tin, URL VI và KO, form và liên hệ. Kiểm tra PHP ZIP, XMLWriter, SimpleXML và mbstring. Giữ ACF Pro, Polylang Pro và CF7 hiện có.
2. Kiểm tra checksums.sha256. Trong Plugin → Thêm mới → Tải lên, chọn maxlab-core-v2.3.0-install.zip và thay bản hiện tại. Trong Giao diện → Thêm mới → Tải lên, thay bằng maxlab-spectrum-v2.3.0-install.zip. Kiểm tra cả hai hiện 2.3.0. Giữ webbu-core và webbu-spectrum. Không nhập lại demo.
3. Mở MaxLab → Công cụ nâng cấp → Nâng cấp 2.2 → 2.3. Đọc danh sách trước và sau. Chỉ đánh dấu cập nhật liên hệ nếu muốn dùng bộ chính thức. Xác nhận sao lưu, bấm Áp dụng 2.3 rồi mở lại để kiểm tra. Bỏ qua các công cụ phiên bản cũ.
4. Trong Liên hệ chọn form VI và KO sẵn có theo tên hoặc chủ động tạo nếu thiếu. Kiểm tra người gửi, người nhận, SMTP, QR và Zalo. Xóa cache, loại trừ người đăng nhập và POST xem trước khỏi cache. Kiểm tra giao diện hai ngôn ngữ, form qua bộ chặn thư, tài liệu, menu, tin và số điện thoại.
5. Chỉ triển khai lên dfaic.vn khi chủ dự án duyệt và có bản sao mới. Lặp lại theo thứ tự trên. Nếu có lỗi, dừng ghi và dùng hướng dẫn hoàn tác.
