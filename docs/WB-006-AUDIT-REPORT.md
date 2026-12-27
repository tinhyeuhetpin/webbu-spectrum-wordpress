# Rà soát WB-006 · 27/12/2026

Playwright đọc 19 URL thiết bị trong hai sitemap công khai dfaic.vn, gồm 10 VI, 9 KO. Trong số này DF-1800 có khối hai cột dài vượt trội. Chưa thấy bản KO tương ứng trong sitemap. Không đăng nhập hoặc chỉnh production.

|Mã và phân loại|URL hoặc phần|Hiện tượng và nguyên nhân|Mức|Tái hiện|Tệp|Xử lý|Trạng thái|Kết quả|
|---|---|---|---|---|---|---|---|---|
|06-01 thực tế|/thiet-bi/df-1800-edxrf/|Ảnh tụt do căn giữa theo toàn bài|Cao|1440 px, mô tả dài|index.php, single-wb_device.php|Tách grid tổng quan|Đã sửa local|Hai cột cùng tọa độ trên|
|06-02 source|Model|In tên lặp khi mã bằng tên|Vừa|Đặt mã trùng|single-wb_device.php|So sánh trước khi in|Đã sửa|Một H1|
|06-03 source|Gallery|Chèn lại ảnh chính, JS dùng ảnh nhỏ|Cao|Gallery chứa ảnh bìa|inc/details.php, product.js|Chuẩn hóa ID và dùng template ảnh lớn|Đã sửa|3 và 8 ảnh, đổi bằng Enter|
|06-04 source|Trang khóa|Mẫu cũ chỉ chặn thân bài|Cao|Mở bài có mật khẩu khi đăng xuất|single-wb_device.php|Chặn trước khi đọc chi tiết|Đã sửa|Có form mật khẩu, không có catalogue|
|06-05 rủi ro|Bài viết và tin|Bảng dán có width lớn|Vừa|Bảng rộng 1800 px|assets/ui.js, style.css|Cuộn cục bộ|Đã sửa|Trang thử không tràn|
|06-06 source|Thông số|Cột trống làm giảm không gian|Vừa|30 dòng chỉ có tên và giá trị|inc/details.php|Xét từng cột, giữ 0|Đã sửa|Còn 2 cột|
|06-07 dữ liệu|Đoạn tiếng Anh|Có thể mất ngắt dòng từ nguồn|Vừa|Soạn plain text liền|inc/details.php|Giữ ngắt dòng có sẵn|Cần kiểm tra bản gốc|Không tự suy diễn nội dung|
|06-08 khuyến nghị|Ảnh nguồn|Nền trắng trong ảnh có thể làm máy trông nhỏ|Thấp|Xem ảnh lớn|PRODUCT-CONTENT-GUIDE.md|Chuẩn bị ảnh trước tải|Chưa kết luận ảnh gốc|Không crop tự động|

Không ghi nhận thêm lỗi bố cục trên các trang chủ, danh sách, nhóm, tìm kiếm, phân trang, chi tiết tin, liên hệ và 404 trong phạm vi local. Không suy rộng sang mọi nội dung hoặc plugin trên hosting.
