# WB-008-FIX01 · 29/12/2026

Ưu tiên cờ chung trước spec_source, mặc định bật. Bỏ qua trường specs trước khi lấy dữ liệu để danh sách mục và thanh điều hướng dùng chung một nguồn. Riêng công tắc này vẫn đọc được khi chưa chuyển đổi dữ liệu. Giữ nguyên post_content.

# WB-008 · 27/12/2026

Giữ core/table để sửa ô bằng Gutenberg. Lọc bảng tại nguồn và khi lưu, không yêu cầu shortcode. Tách phần tóm tắt khỏi nội dung biên tập. Không suy ra loại bảng từ HTML. Đọc docs/WB-008-IMPLEMENTATION.md.

# WB-007A · 27/12/2026

Hai SVG nội bộ. Dùng menu_order với một thứ tự mỗi ngôn ngữ, giữ ô bị lọc và vị trí không có bản dịch. Không chạy chuyển đổi khi kích hoạt. Xem docs/WB-007A-IMPLEMENTATION.md.

# WB-006 · 27/12/2026

Dùng single-wb_device.php, giữ template tin riêng. Không đổi dữ liệu hoặc thuật toán chọn tin và sản phẩm. Ưu tiên ảnh đại diện, sau đó Gallery và cuối cùng legacy khi ACF chưa có. Template ảnh phụ chỉ được kích hoạt khi chọn. Bảng cuộn riêng, không khóa tràn toàn trang. Không tự tách đoạn văn kỹ thuật.

---

# WB-005 · 24/12/2026

Duy trì slug, field key và quan hệ Polylang. Nâng cấp theo yêu cầu của quản trị viên. CF7 quản lý gửi thư. QR tĩnh có thể thay bằng Media. Font hệ thống cho màn hình nhỏ để tránh dịch bố cục. Dùng thư viện chuẩn PHP cho bảng tính giới hạn 500 dòng để tránh dependency ngoài. JSON chỉ phục hồi trên cùng site. Thống kê tổng hợp tắt mặc định.

---

# WB-002 · 23/12/2026
- Giữ CPT của theme để tránh đổi URL và không yêu cầu plugin mới. Nếu đổi theme, cần đăng ký lại CPT để truy cập.
- Dùng tham số wb_lang để chuyển tại chỗ. Cache cần phân biệt wb_lang, wb_p, find và group.
- Nâng cấp theo hướng bổ sung. V1 không có dấu vân tay để phân biệt bài gốc với bài đã sửa nên giữ cả năm bài mẫu cũ. Dùng ID, khóa mẫu và tiêu đề cùng loại để nhận diện. Không tự xuất bản lại bài nháp hoặc bài trong thùng rác.
- Tách nhóm thiết bị thành sáu khóa cố định. Không tạo taxonomy mới trên dữ liệu v1. Mỗi ảnh có thể được thay bằng Media Library, ảnh mẫu đi cùng theme.
- Giữ khu vực nội dung trang chủ trong theme mods để có thể thay đổi thứ tự. Nội dung trình sửa trang Home v1 được lưu lại nhưng không tự chèn vào bố cục mới.

## WB-003 · 23/12/2026
Dùng Core đăng ký dữ liệu độc lập theme. Chọn ACF PHP với tên wbc_* riêng để bảo toàn meta v2. Tách từng Page bằng Polylang, dùng chung logo, đồng bộ model, thương hiệu, gallery. Không đồng bộ bảng theo chỉ số. Cấu hình dịch chung dùng hai ô VI/KO. Tạm chuyển hướng 302 và giữ prefix thiet-bi, bai-viet để tránh xung đột slug Page. Chỉ ghi trên bản sao, backup SQLite, rollback mềm bảo vệ bài đã sửa.

## WB-004 · 23/12/2026

Giữ nguyên schema nền 2.1.0 và hai thư mục kỹ thuật để nhận ZIP thay thế. Thêm trường theo ID trang hoặc term. Không đồng bộ lựa chọn VI và KO sau khi tạo. Thứ tự nhóm chính theo sort, tên rồi ID. Giữ selected cũ, chỉ nâng cấp sau khi xem trước và xác nhận. Không thay tên riêng hay chạy thay thế toàn database.
