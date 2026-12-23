# Quy ước Web Bư

## Quản lý Git

- WB-003 làm việc trên `feature/acf-polylang-v2.1` từ `feature/redesign-v2` của `https://github.com/tinhyeuhetpin/webbu-spectrum-wordpress.git`. Kiểm tra trạng thái, nhánh và origin trước khi sửa. Giữ nguyên lịch sử và thay đổi của người dùng.
- Sau mỗi nhóm chức năng hoàn thành, kiểm thử phần liên quan, chọn đúng tệp để stage, kiểm tra `git diff --cached --check` và đọc diff để loại dữ liệu riêng tư. Tự tạo một commit mô tả nhóm đó.
- Cập nhật CHANGELOG.md bằng tiếng Việt sau mỗi nhiệm vụ. Ghi ngày, phạm vi và kết quả kiểm tra. Không thêm mật khẩu, API key, dữ liệu khách hàng hay tệp cấu hình riêng vào Git.
- Fetch và kiểm tra các commit sắp đẩy rồi push nhánh tính năng. Không force push, không tự merge vào main. Trong GitHub Desktop, dùng Changes để xem phần chưa commit và History để xem từng commit.

## Phát triển theme

Giữ theme PHP cổ điển và khả năng đọc wb_pages, wb_seed_*, wb_device, wb_news, _wb_title, _wb_body và các theme mod wb_*. Mọi biểu mẫu ghi dữ liệu cần kiểm tra quyền, nonce và lọc đầu vào. Không đưa cơ sở dữ liệu, uploads, khóa, .qa hoặc dist vào Git. Kiểm tra php -l từng tệp, cài ZIP sạch, thử nhập hai lần và so sánh cả hai ngôn ngữ. Không tự merge hay thay đổi production.
