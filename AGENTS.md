# Quy ước MaxLab

## Quản lý Git

- WB-008-FIX01 làm việc trên `fix/maxlab-v2.6.1-specifications` từ `feature/maxlab-v2.6` của `https://github.com/tinhyeuhetpin/webbu-spectrum-wordpress.git`. Kiểm tra trạng thái, nhánh và origin trước khi sửa. Giữ nguyên lịch sử và thay đổi của người dùng.
- Sau mỗi nhóm chức năng hoàn thành, kiểm thử phần liên quan, chọn đúng tệp để stage, kiểm tra `git diff --cached --check` và đọc diff để loại dữ liệu riêng tư. Tự tạo một commit mô tả nhóm đó.
- Cập nhật CHANGELOG.md bằng tiếng Việt sau mỗi nhiệm vụ. Ghi ngày, phạm vi và kết quả kiểm tra. Không thêm mật khẩu, API key, dữ liệu khách hàng hay tệp cấu hình riêng vào Git.
- Fetch và kiểm tra các commit sắp đẩy rồi push nhánh tính năng. Không force push, không tự merge vào main. Trong GitHub Desktop, dùng Changes để xem phần chưa commit và History để xem từng commit.

## Phát triển theme

Giữ theme PHP cổ điển và khả năng đọc wb_pages, wb_seed_*, wb_device, wb_news, _wb_title, _wb_body và các theme mod wb_*. Mọi biểu mẫu ghi dữ liệu cần kiểm tra quyền, nonce và lọc đầu vào. Không đưa cơ sở dữ liệu, uploads, khóa, .qa hoặc dist vào Git. Kiểm tra php -l từng tệp, cài ZIP sạch, thử nhập hai lần và so sánh cả hai ngôn ngữ. Không tự merge hay thay đổi production.

Chỉ thử thư trong môi trường cô lập có chặn gửi. Không đưa CF7 hoặc thư mục webbu-assets vào Git. Đo hiệu năng cùng điều kiện trước và sau.

WB-008 giữ field key cũ, kiểm tra vòng lưu bảng, ô gộp và hai ngôn ngữ. Không ghi clipboard vào nhật ký.

WB-008-FIX01 chỉ ẩn mục thông số tự động. Kiểm tra bảng trong nội dung và việc bật lại ở cả VI và KO.
