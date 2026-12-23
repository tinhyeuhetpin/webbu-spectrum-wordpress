# Bàn giao WB-003 · 23/12/2026

Nhánh feature/acf-polylang-v2.1 từ 35d7977ceafb21eac60f6b781e4ed2e1f565c254. Xem AGENTS.md trước khi chỉnh. Chỉ mở PR về feature/redesign-v2. Không tự merge. Không đưa hai gói thương mại ở webbu-plugins vào Git hoặc bản bàn giao. Tải mới từ nhà cung cấp nếu phải dựng lại môi trường.

Theme và plugin nội bộ ở hai thư mục riêng. Xem docs/ARCHITECTURE.md, DATA-MAPPING.md và ACF-POLYLANG-FIELD-MAPPING.md. Không đổi tên wbc_* thành wb_* vì ACF ghi tham chiếu với tiền tố gạch dưới trùng meta v2. Gói cài trong dist/v2.1.0 được tạo qua scripts/package.ps1. Hướng dẫn cài, nâng cấp, hoàn tác và vận hành nằm trong docs.

Máy phát triển lưu các môi trường tách biệt trong .qa, không đồng bộ Git. Bản v2 gốc ở productiontest, bản thử quản trị ở fresh3, bản ZIP cuối ở release3 và bản lặp nâng cấp ở repeat3. Bản sau đã thử rollback và không dùng làm bản xem trước. Dùng trình duyệt ở loopback 8135 khi máy chủ fresh3 còn hoạt động. Các bản thử có dữ liệu kiểm tra. Không sao chép sang website thật.

Kiểm tra lại bằng PHP lint, nhập hai lần, đối chiếu meta và tests/browser.cjs với Playwright và Sharp. Thiết lập WB_PORT, WB_SHOTS, WB_HOME, WB_DEVICE và tùy chọn WB_QA_KEY trỏ tới tệp bí mật trong môi trường kiểm thử tài khoản tester. Chỉ chạy trên loopback. Thử tiếp kéo thả trực tiếp, cấp quyền Editor, dữ liệu lớn, MySQL, thiết bị thật và bản plugin mới. Xem giới hạn chi tiết trong docs/TEST-REPORT.md.
