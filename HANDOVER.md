# WB-008-FIX01 · 29/12/2026

Từ feature/maxlab-v2.6 (007f1189846303faa91275f0aee0354eb32f4ec3) sang fix/maxlab-v2.6.1-specifications. Giao dist/v2.6.1, cài Core trước theme. Đọc docs/WB-008-FIX01.md và docs/WB-008-FIX01-TEST-MATRIX.md. Trước khi phát hành, kiểm tra cache HTML trên staging. Không chạy nhập mẫu. Khi thử lại hãy dùng cả sản phẩm có bảng dán và repeater, kiểm tra VI/KO và dữ liệu cũ.

# WB-008 · 27/12/2026

Bộ cài, PDF và 20 ảnh nằm trong dist/v2.6.0. Thay Core trước theme. Kiểm tra CO/CQ trước khi hiển thị trên dfaic.vn. Đọc docs/WB-008-AUDIT-REPORT.md để biết giới hạn. Chưa triển khai production.

# WB-007A · 27/12/2026

Giao hai ZIP install trong dist/v2.5.0, cài Core trước theme. Đọc upgrade-guide.md và rollback-guide.md trong gói. Chưa thay production.

# WB-006 · 27/12/2026

Nhánh feature/maxlab-v2.4 từ feature/maxlab-v2.3. Giao dist/v2.4.0/maxlab-spectrum-v2.4.0-install.zip. Không cập nhật Core. Đọc upgrade-guide.md, audit-report.md, test-report.md và performance-report.md. Ảnh trước và sau trên dữ liệu thử nằm trong screenshots. Không dùng ảnh thử làm nội dung sản phẩm.

---

# Bàn giao 2.3.0 · 24/12/2026

Mở dist/v2.3.0 trên máy phát triển. Đối chiếu checksums.sha256, đọc upgrade-guide.md, test-report.md và performance-report.md. Chỉ cài hai ZIP có hậu tố install. Source ZIP dành cho lập trình viên. Không cài lại CF7 hiện có, chọn form theo tên. Bàn giao PDF và hai mẫu nhập cho người biên tập. Không đưa thư mục dist lên web.

Nhánh feature/maxlab-v2.3, đích feature/maxlab-v2.2. Dùng GitHub Desktop → History để xem từng nhóm thay đổi. Chưa được duyệt đưa lên production. Phần sau lưu bàn giao cũ.

---

# Bàn giao MaxLab 2.2.0

Nhánh feature/maxlab-v2.2 dựa trên feature/acf-polylang-v2.1. Dùng History của GitHub Desktop để xem từng commit. Không gộp tự động. Gói trong dist/v2.2.0 được giữ cục bộ. Hai ZIP install dùng để cập nhật, ZIP source chỉ để phát triển. Kiểm tra checksums.sha256 trước khi dùng.

Đọc [hướng dẫn nâng cấp](docs/UPGRADE-2.1-TO-2.2.md) trước khi sửa nội dung. Giữ URL thực của dfaic.vn. Kiểm tra thủ công nhãn hai nhóm XRF, menu, logo, hotline, lựa chọn tin và các trường dịch. [Hồ sơ WB-003](docs/WB-003-IMPLEMENTATION.md) mô tả lớp dữ liệu kế thừa.
