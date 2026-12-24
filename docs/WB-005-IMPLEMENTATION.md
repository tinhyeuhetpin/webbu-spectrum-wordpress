# MaxLab 2.3.0 · Nhật ký triển khai

Ngày phát triển và kiểm tra 23–24/12/2026. Thư mục gốc của module là webbu-core/includes, phần giao diện thuộc webbu-spectrum. Xem CHANGELOG.md để tra ngày từng nhóm.

|Mã|Phạm vi|Tệp chính|Nhu cầu, xử lý và kết quả|Chi phí, giới hạn và bước tiếp|
|---|---|---|---|---|
|WB-005.01|Sửa nhanh|workflow.php, quick.js, editor.js|Tìm đúng khối từ thanh công cụ, kiểm tra quyền. Thử 11 liên kết.|JS chỉ cho người được sửa. Kiểm tra loại trừ cache đăng nhập.|
|WB-005.02|Xem trước|workflow.php, editor.js|Đọc ACF chưa lưu qua POST có nonce. Tiêu đề thử chỉ có trong preview.|Không cache. Kiểm tra max_input_vars nếu biểu mẫu dài.|
|WB-005.03|Nhân bản|workflow.php|Tái sử dụng ID Media và trường được phép, thử bản sao nháp.|Chỉ admin. Nhập model và nối bản dịch thủ công.|
|WB-005.04|Nhập bảng tính|sheets.php, transfers.php, products.php|Ghép cột, xác nhận theo lô. Hai model 00123 khác ngôn ngữ tạo nháp, lần sau bị chặn.|Chỉ nạp khi nhập. Tối đa 500 dòng, tách tệp lớn.|
|WB-005.05|Xuất bảng tính|products.php, sheets.php|Cần giữ model dạng chữ. Đọc lại CSV và XLSX VI, KO đúng.|Tệp tạm theo yêu cầu. Kiểm tra mẫu với Excel của đơn vị.|
|WB-005.06|Sao lưu cấu hình|config.php|Kiểm tra schema và tham chiếu. Thử thay màu và tiêu đề, khôi phục, hoàn tác và chặn site khác.|Chỉ thao tác admin. Cần sao lưu Media và database riêng.|
|WB-005.07|Thống kê liên hệ|stats.php, track.js|Đếm tổng thay vì lưu khách. Một bấm mô phỏng ghi đúng một lượt.|507 byte gzip khi bật. Kiểm tra WP-Cron và cache.|
|WB-005.08|Catalogue|inc/details.php, track.js|Gắn loại liên kết, dùng cùng bộ đếm. Đã rà mã phân loại.|Chưa thử tải PDF thật. Cần đối chiếu catalogue thực trên staging.|
|WB-005.09|Kiểm tra nội dung|check.php|Hiển thị thiếu ảnh, tài liệu, model, nhóm, bản dịch, banner và liên hệ. Thử mở báo cáo.|25 bài và 25 nhóm mỗi lô admin. Kiểm tra riêng Media ngoài máy chủ.|
|WB-005.10|Hướng dẫn|MAXLAB-USER-GUIDE.md, wb005/|24 thao tác, xem lại 8 trang PDF.|Ngoài frontend. Cập nhật ảnh khi đổi UI.|
|WB-005.11|Topbar|appearance.php, header.php, style.css|Khắc phục màu xanh chìm trên nền navy bằng biến CSS riêng. Đo màu thường, hover và focus.|Không thêm JS khách. Kiểm tra tương phản khi tùy chỉnh.|
|WB-005.12|Tin tức|index.php, inc/catalog.php, v23.php|Ẩn ngày chi tiết, dùng Tin tức và 소식. Di chuyển nhãn cũ chính xác, thử giữ Sự kiện.|Chỉ đổi dữ liệu khi xác nhận. Rà nhãn riêng trước khi áp dụng.|
|WB-005.13|CF7|forms.php, inc/contact.php|Chọn form thay vì nhập shortcode. Thử AJAX lỗi và thành công qua chặn thư.|Bỏ tài nguyên ở 5 trang không có form. Kiểm tra SMTP thật sau phê duyệt.|
|WB-005.14|Liên hệ và QR|inc/contact.php, assets/images/maxlab-qr.png, ui.js|Bố cục hai cột và một cột, QR cục bộ đã giải mã và thử khôi phục.|PNG 1.758 byte. Cần quét lại khi thay ảnh.|
|WB-005.15|Đo hiệu năng|style.css, inc/helpers.php, WB-005-PERFORMANCE.md|Giảm dịch bố cục do đổi font bằng font hệ thống trên di động. Đo lại 96 lượt Chrome.|LCP di động còn vượt mục tiêu. Kiểm tra cache và máy chủ staging.|
|WB-005.16|Nâng cấp và đóng gói|v23.php, scripts/, tests/|Thay đúng slug, chạy lại không phát sinh thay đổi. Sửa hằng phiên bản tài nguyên sau khi kiểm tra.|Không tự nâng cấp dữ liệu. Kiểm thử MySQL và quy trình hoàn tác trước phát hành.|
