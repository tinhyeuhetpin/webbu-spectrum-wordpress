# Nâng cấp từ 2.0.0

1. Dùng bản sao riêng local, development hoặc staging. Lưu cả cơ sở dữ liệu, uploads và mã v2 ra ngoài webroot, kiểm tra khả năng phục hồi trước khi bắt đầu. Tạm dừng chỉnh nội dung trên bản sao. Ghi lại trang chủ cũ. Không chạy công cụ trên production.
2. Cài hai plugin Pro được cấp quyền. Cấu hình vi và ko theo POLYLANG-CONFIGURATION.md. Khi nâng cấp v2, cài sẵn cả hai ZIP, kích hoạt theme 2.1 rồi kích hoạt Core để tránh chạy hai bộ quản trị đồng thời. Mở Cài đặt → Đường dẫn tĩnh và lưu.
3. Mở Web Bư → Công cụ nâng cấp. Dùng Dry-run để xem danh sách ID, bài thiếu dịch và liên kết hiện có. Kiểm tra ngôn ngữ mặc định và nhóm đã có. Không dùng Khởi tạo mới khi đang nâng cấp.
4. Chọn ô xác nhận, bấm Backup SQLite. Tệp được ghi vào thư mục tạm máy chủ, kiểm tra toàn vẹn và SHA-256. Sao chép tệp này đến nơi lưu trữ riêng trước khi hệ điều hành dọn dẹp. Không đưa vào Git. Bản này chỉ hỗ trợ snapshot qua SQLite3 và FQDB. Nếu dùng MySQL, dừng tại bước xem trước.
5. Chọn xác nhận và Nâng cấp / tiếp tục. Mỗi lượt tối đa 25 nguồn. Lặp đến khi còn 0 và schema 2.1.0. Khi gặp trùng slug hoặc lỗi, kiểm tra bản sao, sửa xung đột rồi tiếp tục. Nếu tiến trình bị dừng đột ngột, người quản trị kỹ thuật cần xác minh không còn tiến trình ghi trước khi giải phóng khóa wbc_running.
6. Đọc nhật ký. Kiểm tra thông số văn bản, đường dẫn MP4, ID ảnh và bản dịch thiếu. Kiểm tra cả hai trang chủ, danh mục, từng liên kết mẫu, gallery và bản Hàn. Bổ sung liên kết thiếu chạy lại cùng quy tắc, không tự thay thế liên kết đã có.
7. Xem ROLLBACK-GUIDE.md nếu cần quay lại. Không sử dụng bản thử để ghi đè cơ sở dữ liệu đang có thay đổi.
