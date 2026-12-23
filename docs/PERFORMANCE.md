# Hiệu năng · WB-004

Đo cùng bản WordPress SQLite, PHP built-in server trên loopback, cùng dữ liệu 2.1 và cấu hình. Cài lần lượt theme 2.1.0 + Core 2.1.1 và hai ZIP 2.2.0. Bỏ lượt làm nóng, lấy trung vị 3 lần curl time_starttransfer. Đếm truy vấn tại wp_footer, không phải số sau shutdown.

| Trang | Truy vấn cũ → mới | TTFB cũ → mới |
|---|---|---|
|Trang chủ VI|55 → 57|551 → 493 ms|
|Sản phẩm VI tìm ICP|56 → 54|469 → 493 ms|

Tìm kiếm giảm hai truy vấn nhưng chậm hơn 24 ms trong mẫu nhỏ này. Không kết luận nhanh hơn trên hosting. Trang chủ thêm hai truy vấn cho lựa chọn biên tập. Không đo Lighthouse mới.

Bỏ hai lượt tải toàn bộ ID. EXISTS giới hạn theo post ID và khóa model, vẫn có chi phí LIKE chứa ký tự đại diện. Bộ lọc chỉ tác động đúng đối tượng WP_Query. Danh mục dùng cache trong request theo ngôn ngữ, trạng thái term và thay đổi meta. Nạp trước term meta, đánh dấu nhóm cha có con mà không tải mọi ID sản phẩm. Giữ ảnh responsive, font cục bộ và video mở theo yêu cầu. Cần thử tải dữ liệu lớn trên staging riêng và kiểm tra cache CDN trước khi chấp nhận chi phí truy vấn.
