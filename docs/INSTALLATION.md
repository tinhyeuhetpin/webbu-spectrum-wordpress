# Cài Web Bư Spectrum 2.1.0

Bản này dành cho môi trường thử nghiệm WordPress dùng SQLite Database Integration và phần mở rộng SQLite3. Đã thử trên PHP 8.4.13 và WordPress 7.2. Môi trường WordPress phải là local, development hoặc staging để công cụ ghi dữ liệu hoạt động. Không cấu hình production thành local.

1. Sao lưu site trước khi thay đổi. Nếu có dữ liệu v2, đi theo MIGRATION-GUIDE.md để tránh nhập mẫu lên dữ liệu thật.
2. Với website mới, cài và kích hoạt bản chính thức ACF Pro, sau đó Polylang Pro. Hai plugin thương mại không có trong ZIP. Không nhập license production trên bản thử.
3. Vào Plugin → Cài mới → Tải plugin, chọn webbu-core-v2.1.0-install.zip và kích hoạt. Trong Giao diện → Thêm giao diện → Tải lên, chọn webbu-spectrum-v2.1.0-install.zip và kích hoạt.
4. Tạo vi (mặc định) và ko trong Languages. Bật đường dẫn theo tên bài viết, hiển thị thư mục ngôn ngữ cho cả hai, bỏ tiền tố language. Tắt đồng bộ toàn bộ custom fields. Xem POLYLANG-CONFIGURATION.md.
5. Mở Web Bư → Tổng quan. Trong Dữ liệu mẫu, xem trước và xác nhận Backup SQLite. Sau đó chọn đặt trang chủ, xác nhận và bấm Khởi tạo mới. Chờ schema 2.1.0. Dùng Bổ sung mẫu khi cần điền các mục còn thiếu.
6. Mở /vi/ và /ko/ ở cửa sổ riêng tư. Duyệt logo, nội dung liên hệ, thiết bị, điều kiện hậu mãi và ảnh trước khi công khai. Không dùng ảnh AI để xác nhận thông số thiết bị.

Để kiểm tra tệp nhận được, đối chiếu kết quả Get-FileHash với checksums.sha256. Không tải bản source qua màn hình cài theme.
