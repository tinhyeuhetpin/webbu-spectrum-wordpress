# Kiểm thử WB-002 · 23/12/2026

WordPress 7.2 local, PHP 8.4.13, SQLite Database Integration, Chrome qua Playwright. Không tác động production.

- PHP lint đạt 10 tệp. Đã sửa lỗi cú pháp index.php và biến thứ tự trùng biến WordPress ở bản thử. Nhật ký bản ZIP cuối không có lỗi trỏ vào theme. Core cảnh báo kiểm tra cập nhật vì môi trường chặn HTTP ra ngoài.
- Đã tải webbu-spectrum-v2.0.0-install.zip qua quản trị trên WordPress sạch và kích hoạt. Nhập 4 trang, 9 sản phẩm, 6 tin. Kiểm tra lần hai còn thiếu 0 mục, nhập lại. Mở trang chủ, danh sách, chi tiết, liên hệ. Không thấy lỗi console trong lượt cuối.
- Đã thử v1 từ Git trong cơ sở dữ liệu riêng, chạy bộ khởi tạo cũ, sửa bài và tên công ty, thay mã bằng v2 và chạy bổ sung hai lần. Giữ nguyên nội dung đã sửa và tên công ty. Tổng 12 thiết bị và 8 tin gồm cả 3 máy và 2 bài v1.
- Trang chủ VI không tràn ngang ở 360, 375, 390, 430, 768, 1024, 1366, 1440, 1920 px. Menu mobile mở được ở 390. Đã xem ảnh chụp desktop, mobile, Hàn, menu ngôn ngữ, quản trị, hai danh sách, hai chi tiết và liên hệ. Kiểm tra trực quan chuỗi dấu tiếng Việt theo đề bài. Giữ đường dẫn chi tiết máy và tin khi chuyển sang KO. Bấm poster tạo video, chọn OES trả đúng máy.
- Trên bản thử trước khi cố định thứ tự, đã kiểm tra Escape, trang sản phẩm thứ hai có 3 mục, tìm 10000 trả ICP-10000, duyệt 20 URL từ trang chủ ở 360, 768 và 1440 px không ghi nhận tràn, lỗi H1 hoặc HTTP 404. Thử API WordPress tạo thêm sản phẩm và tin, thay hai logo, ảnh hero, MP4, kiểm tra mailto bằng địa chỉ nội bộ. Kiểm tra HTML trả về, chưa thao tác đầy đủ từng hộp Media Library.
- Xem PERFORMANCE.md để biết điều kiện đo. Chưa chạy PHPStan, chưa thử PHP 7.4, Safari, thiết bị thật, gọi điện, gửi email, Zalo, phát YouTube, plugin SEO và toàn bộ tổ hợp màn hình, ngôn ngữ, trang. Chưa kiểm chứng mẫu máy bằng catalogue chính hãng.
