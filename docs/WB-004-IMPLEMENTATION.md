# WB-004 · Các thay đổi 2.2.0

| Mã | Kết quả | Mã nguồn chính |
|---|---|---|
|01|MaxLab, giữ DFAIC, tên cũ có xem trước|functions.php, helpers.php, admin.php, upgrade.php|
|02|Nhãn term, công tắc, tiêu đề và mô tả riêng|fields.php|
|03|Tự động hoặc repeater, chọn theo ngôn ngữ, sắp xếp|editor.php|
|04|Ghi đè từng thẻ, số cột và ẩn nhóm rỗng|categories.php, front-page.php|
|05|Bộ đọc chung dùng get_term_link và WP_Error, nhóm cha, fallback|categories.php, routing.php, header.php, footer.php|
|06|Nhóm chính ổn định, gallery, chi tiết và quan hệ|index.php, details.php, catalog.php|
|07|Bài lớn bên trái có ID và lớp riêng|editor.php, selection.php, style.css|
|08|Bài phụ thủ công, tự bù, tránh trùng, ẩn khối rỗng|front-page.php, selection.php|
|09|Lọc theo taxonomy, tìm title hoặc model, giữ tham số, bỏ lọc|catalog.php, selection.php|
|10|Lọc lựa chọn theo trang, loại bản dịch sai, giới hạn layout|editor.php, fields.php|
|11|Kiểm tra giao diện, hiệu năng và hồi quy|tests/maxlab.cjs, tests/maxlab-check.php|
|12|Xem trước, snapshot, áp dụng và hoàn tác, gói cài|upgrade.php, tools.php, scripts|

Phiên bản plugin WBC_PLUGIN_VERSION là 2.2.0. WBC_VERSION vẫn nhận diện schema nền 2.1.0. Không tự nâng cấp khi kích hoạt. Snapshot wbc_220_snapshot và báo cáo wbc_220_report không autoload. Không lưu dữ liệu riêng vào Git. Các khóa layout cũ vẫn đọc được trước khi áp dụng. Chỉ chạy xem trước trên dữ liệu đã nhận diện đúng schema.
