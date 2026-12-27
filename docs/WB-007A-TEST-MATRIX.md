# Nghiệm thu WB-007A · 27/12/2026

Windows, Chrome qua Playwright, PHP 8.4, WordPress và SQLite local. Không ghi lên dfaic.vn.

| Phép thử | Kết quả |
|---|---|
| Nâng cấp bằng ZIP Core 2.3 và Spectrum 2.4 lên 2.5 | WordPress nhận đúng hai thư mục. SHA-256 của tập ID, nội dung, slug, tiêu đề, meta sản phẩm, tin, trang, wb_pages, wbc_categories và theme mods giữ nguyên 68e24e4f5d7b581396742d7ad605065948413c8dc2686bd14cd226b1390dd46b. Không nhập lại. |
| Cài mới bằng ZIP, nhập và bổ sung | 19 cặp nội dung, 6 cặp nhóm, 9 khối mỗi trang chủ, 18 nhóm ACF. tests/maxlab-check.php đạt. |
| Cờ | 9 tuyến gồm hai trang chủ, sản phẩm, XRF, ICP-750, tin, chi tiết tin, liên hệ và tìm DF trong XRF. Một bộ chuyển, một cờ hiện hành, hai ảnh tải được. Đích phản hồi 200, giữ find và đổi group sang xrf-ko. |
| Kích thước | Không tràn ngang ở 320, 360, 375, 390, 430, 768, 820, 1024, 1280, 1366, 1440, 1536, 1920 px. Mở và xem bộ 15 ảnh. |
| Tắt Topbar | Một bộ chuyển ở header tại 320, 390, 768, 1366. Thử đủ ba kiểu và sản phẩm chưa dịch có aria-disabled. Giả lập bỏ Polylang trên bản sạch vẫn ra footer và ẩn bộ chuyển. |
| Quản trị | Có thumbnail, kéo ID 8 từ 1 xuống 3, hoàn tác, thử bốn nút, nhập vị trí 1, tìm ICP-750 được 1/9. Lưu AJAX và tải lại. |
| Đối chiếu liên kết với ID | Trước 8–16 tăng dần. Đưa ID 13 lên đầu XRF. Trang 1 hiện 8, 9, 13, 10, 11, 12 và trang 2 hiện 14, 15, 16. XRF hiện 13, 10, 11, 12. Tìm ICP-750 ra 8. KO khớp 9 ID dịch. Khôi phục về dãy ban đầu. |
| Trường hợp biên | Tắt đồng bộ, đảo VI giữ nguyên KO. Sửa giữ vị trí. Nhân bản thành nháp, khi đăng xuống cuối như sản phẩm mới. Bỏ qua bản dịch thiếu. Khôi phục giữ sản phẩm mới và bỏ ID đã xóa. Từ chối thiếu, trùng, ID ngoài phạm vi, khóa bận và phiên cũ. |
| Quy mô | Đảo và đọc lại 10, 30, 100, 500 sản phẩm VI trong CLI lần lượt 28, 40, 103, 544 ms ở lần chạy này, không gồm tạo dữ liệu. Chrome đưa dòng 500 lên đầu bằng ô số và hoàn tác. |

Ảnh 01–06 minh họa tùy chọn ngôn ngữ. 07–09 là danh sách, kéo và lưu. 10–11 cùng máy thử trước và sau nâng cấp kèm đổi thứ tự. 12–15 là XRF, di động, KO và khôi phục.

Giới hạn kiểm thử gồm trình duyệt mô phỏng kích thước, khóa và phiên cũ giả lập, SQLite. Chưa thử MySQL hosting, hai máy lưu cùng mili giây, cache trang bên thứ ba, trình đọc màn hình hoặc thiết bị cảm ứng thật. Danh sách nổi bật chọn tay, liên quan, menu và tin được kiểm tra phạm vi mã, không có phép so sánh ảnh riêng cho từng cấu hình.
