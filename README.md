# Web Bư Spectrum 2.1.0

WB-003 nâng cấp theme PHP cổ điển và tách plugin Web Bư Core. Dùng ACF Pro và Polylang Pro do chủ website cài riêng, không có mã Pro trong gói phát hành. Bản để kiểm thử tại local hoặc staging dùng SQLite.

- [Cài đặt](docs/INSTALLATION.md) · [Nâng cấp](docs/MIGRATION-GUIDE.md) · [Hoàn tác](docs/ROLLBACK-GUIDE.md)
- [Quản trị](docs/ADMIN-GUIDE.md) · [Ánh xạ trường](docs/ACF-POLYLANG-FIELD-MAPPING.md)
- [Tình trạng WB-003](docs/WB-003-IMPLEMENTATION.md) · [Kiểm thử](docs/TEST-REPORT.md) · [Hiệu năng](docs/PERFORMANCE.md)
- [Kiến trúc](docs/ARCHITECTURE.md) · [Bàn giao](HANDOVER.md)

Giữ nguyên cấu trúc thư mục webbu-spectrum và webbu-core. Chạy scripts/package.ps1 bằng PowerShell từ thư mục dự án để kiểm tra PHP và tạo hai gói cài. Plugin thương mại, database, tệp QA và dist không nằm trong Git. Ảnh minh họa và điều kiện sử dụng được ghi trong docs/IMAGE-SOURCES.md.
