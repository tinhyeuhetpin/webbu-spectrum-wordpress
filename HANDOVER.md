# Bàn giao 2.3.0 · 24/12/2026

Mở dist/v2.3.0 trên máy phát triển. Đối chiếu checksums.sha256, đọc upgrade-guide.md, test-report.md và performance-report.md. Chỉ cài hai ZIP có hậu tố install. Source ZIP dành cho lập trình viên. Không cài lại CF7 hiện có, chọn form theo tên. Bàn giao PDF và hai mẫu nhập cho người biên tập. Không đưa thư mục dist lên web.

Nhánh feature/maxlab-v2.3, đích feature/maxlab-v2.2. Dùng GitHub Desktop → History để xem từng nhóm thay đổi. Chưa được duyệt đưa lên production. Phần sau lưu bàn giao cũ.

---

# Bàn giao MaxLab 2.2.0

Nhánh feature/maxlab-v2.2 dựa trên feature/acf-polylang-v2.1. Dùng History của GitHub Desktop để xem từng commit. Không gộp tự động. Gói trong dist/v2.2.0 được giữ cục bộ. Hai ZIP install dùng để cập nhật, ZIP source chỉ để phát triển. Kiểm tra checksums.sha256 trước khi dùng.

Đọc [hướng dẫn nâng cấp](docs/UPGRADE-2.1-TO-2.2.md) trước khi sửa nội dung. Giữ URL thực của dfaic.vn. Kiểm tra thủ công nhãn hai nhóm XRF, menu, logo, hotline, lựa chọn tin và các trường dịch. [Hồ sơ WB-003](docs/WB-003-IMPLEMENTATION.md) mô tả lớp dữ liệu kế thừa.
