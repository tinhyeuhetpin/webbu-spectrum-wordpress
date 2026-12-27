# Cập nhật dfaic.vn từ 2.5 lên 2.6

1. Sao lưu database, wp-content và hai bộ cài 2.5.0. Đối chiếu checksums.sha256. Thử trên bản sao trước, kiểm tra phiên bản WordPress hỗ trợ ô gộp và kiểm tra một bài VI/KO có bảng cũ.
2. Vào Plugin → Cài mới → Tải plugin lên, chọn maxlab-core-v2.6.0-install.zip và thay bản đang cài. Giữ plugin hoạt động.
3. Vào Giao diện → Thêm mới → Tải giao diện lên, chọn maxlab-spectrum-v2.6.0-install.zip và thay theme đang dùng. Không cài ZIP source. Giữ ACF Pro, Polylang Pro và CF7. Không cần nhập lại, chạy chuyển đổi hay sửa permalink.
4. Trong MaxLab → Cài đặt sản phẩm, xác nhận nội dung CO/CQ cả hai ngôn ngữ. Nội dung này mặc định bật. Với máy chưa xác nhận, chọn Ẩn thông tin chứng nhận ở Cài đặt nâng cao trước khi công bố hoặc tắt chung.
5. Làm mới cache trang và trình duyệt. Đối chiếu thứ tự sản phẩm, thư viện ảnh, mô tả, bảng cũ, bản dịch, catalogue, liên hệ. Dán thử vào nháp, lưu và mở lại trước khi cập nhật hàng loạt. Nếu có lỗi, xem rollback-guide.md.
