# MaxLab Spectrum và Core 2.6.1

[Công tắc bảng tự động](docs/WB-008-FIX01.md) · [Nâng cấp từ 2.6.0](docs/UPGRADE-2.6.0-TO-2.6.1.md) · [Kết quả kiểm thử](docs/WB-008-FIX01-TEST-MATRIX.md). Các mốc trước nằm bên dưới.

# MaxLab Spectrum và Core 2.6.0

[Nhập sản phẩm](docs/PRODUCT-EDITOR-GUIDE.md) · [Dán bảng](docs/SMART-TABLE-PASTE.md) · [Nâng cấp](docs/UPGRADE-2.5-TO-2.6.md) · [Kiểm thử](docs/WB-008-TEST-MATRIX.md). Các bản trước được giữ để tra cứu.

# MaxLab Spectrum và Core 2.5.0

Đọc [nâng cấp](docs/UPGRADE-2.4-TO-2.5.md), [quốc kỳ](docs/LANGUAGE-SWITCHER-GUIDE.md), [sắp xếp](docs/PRODUCT-ORDER-GUIDE.md) và [nghiệm thu](docs/WB-007A-TEST-MATRIX.md). Các mốc bên dưới là lịch sử.

# MaxLab Spectrum 2.4.0

WB-006 cập nhật riêng theme, giữ Core 2.3.0. Đọc [hướng dẫn nâng cấp](docs/UPGRADE-2.3-TO-2.4.md), [nhập sản phẩm](docs/PRODUCT-CONTENT-GUIDE.md) và [kiểm thử](docs/WB-006-TEST-MATRIX.md). Chạy scripts/package.ps1 rồi scripts/deliver.ps1 trên cây đã commit để đóng gói. Các mốc cũ lưu phía dưới.

---

# MaxLab Spectrum 2.3.0

Bản đề nghị WB-005 trên feature/maxlab-v2.3. Cập nhật cả theme và Core. Đọc [nâng cấp](docs/UPGRADE-2.2-TO-2.3.md), [hướng dẫn nhân viên](docs/MAXLAB-USER-GUIDE.md), [kiểm thử](docs/WB-005-TEST-MATRIX.md) và [hiệu năng](docs/WB-005-PERFORMANCE.md). Không đưa plugin thương mại hoặc dữ liệu website vào kho. Tài liệu bên dưới ghi lại mốc cũ.

---

# MaxLab Spectrum 2.2.0

Theme PHP cổ điển và MaxLab Core cho danh mục thiết bị DFAIC bằng tiếng Việt và tiếng Hàn. Nhánh WB-004 kế thừa Core 2.1.1 và giữ tên thư mục kỹ thuật webbu-spectrum, webbu-core.

- [Cài mới](docs/INSTALLATION.md) · [Nâng cấp bản đang chạy](docs/UPGRADE-2.1-TO-2.2.md) · [Hoàn tác](docs/ROLLBACK-GUIDE.md)
- [Quản trị](docs/ADMIN-GUIDE.md) · [Danh mục](docs/CATEGORY-GUIDE.md) · [Tin nổi bật](docs/FEATURED-NEWS-GUIDE.md)
- [Báo cáo audit](docs/WB-004-AUDIT-REPORT.md) · [Kiểm thử](docs/WB-004-TEST-MATRIX.md) · [Hiệu năng](docs/PERFORMANCE.md)

Chạy scripts/package.ps1 để lint và tạo ZIP cài đặt, sau khi commit chạy scripts/deliver.ps1 để xuất mã nguồn từ HEAD và tính SHA-256. Hai plugin Pro do chủ dự án cung cấp riêng. Không đóng gói dữ liệu thật, mã Pro hoặc giấy phép. Các hồ sơ WB-002 và WB-003 phản ánh phiên bản tại thời điểm ghi.
