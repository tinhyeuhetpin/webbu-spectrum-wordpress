# WB-008-FIX01 · 29/12/2026 · Kiểm thử 2.6.1

Windows, WordPress 7.2 local, PHP 8.4, SQLite, ACF Pro, Polylang Pro, Chrome qua Playwright. Không ghi production.

| Ca | Quan sát |
|---|---|
| 01 | WordPress Upgrader thay hai ZIP 2.6.0 bằng hai ZIP 2.6.1. Chưa lưu trả 1, ICP-750 vẫn có bảng. Kiểm tra CLI với null, false, true, số và chuỗi 0/1, cả khi thiếu schema. |
| 02 | Bật và nguồn acf hiện bảng 5 cột. |
| 03 | Tắt không có product-specifications, title-specifications, wrapper hay chữ từ bảng. Hook đọc wbc_specs không chạy. |
| 04 | Bài chỉ có HTML vẫn giữ bảng và tiêu đề nhập tay. |
| 05 | Bài có cả hai nguồn chỉ còn bảng trong bài khi tắt. So sánh outerHTML giống nhau, 11 hàng, 24 ô, rowspan 6 và 3, colspan 3. |
| 06–07 | Bật nhưng nguồn content hoặc off không hiện mục tự động. |
| 08 | Dòng chỉ có mã nội bộ hoặc không có specs không sinh mục rỗng. |
| 09 | Tắt rồi bật lại bằng giao diện khôi phục đúng 5 giá trị. SHA-256 tập bài, ID, ngày, nội dung, meta, thứ tự, cấu hình trang và theme mods sau khi làm nóng cache trước và sau nâng cấp trùng d8e2a5788146d77cc34e07e6ddf41f9b4c314ceed36d0bc8f79b5570ce1db37e. Lần mở đầu WordPress thêm custom_css_post_id vào theme mods, đã đối chiếu riêng. |
| 10 | Lưu và tải lại trang quản trị giữ đúng cả Ẩn và Hiển thị. |
| 11 | Dữ liệu _wb_spec của OES biến mất khi tắt và hiện lại khi bật. |
| 12 | Cặp VI và KO cùng đổi trạng thái. |
| 13 | Không có liên kết mục chết. Thanh điều hướng ẩn khi còn một mục. |
| 14 | Hai nút cuối vẫn có liên kết liên hệ và sản phẩm. Đo khoảng cách và xem ảnh không thấy khoảng trống của mục cũ. |
| 15 | Xuất JSON, phục hồi 1 rồi 0. Bản sao từ 2.6.0 không ghi đè trường vắng mặt. |
| 16 | Dòng sao 2, sao 3, 1, 2, 3 chỉ hiện khi bật. |

Cài ZIP sạch, nhập và bổ sung hai lượt, 19 cặp nội dung, 6 cặp danh mục, 9 khối mỗi trang chủ. Đã thử nháp nhập từ XLSX và nháp nhân bản ở hai trạng thái. Smart Table Paste trong Gutenberg với sự kiện dán HTML mẫu khi ẩn, lưu nháp rồi mở lại, khối hợp lệ và giữ ô gộp.

## Responsive

Hai trạng thái ở 360, 375, 390, 430, 768, 1024, 1366, 1440 và 1920 px trên 8 trang thiết bị và 5 tuyến khác gồm trang chủ, sản phẩm, danh mục, tin và liên hệ. Không phát hiện tràn toàn trang, lỗi console hoặc ngoại lệ JS trong lượt cuối. Đã xem 9 ảnh trong screenshots. WordPress local cảnh báo kết nối WordPress.org khi kiểm tra cập nhật. Không phát hiện lỗi PHP của phần sửa.

## Hiệu năng

Ba lần mỗi trạng thái, cùng máy, cùng dữ liệu, Chrome 1440×900, cửa sổ mới. Trung vị TTFB tính từ đầu điều hướng đến responseStart.

| Trang | 2.6.0 | 2.6.1 bật | 2.6.1 tắt |
|---|---:|---:|---:|
| ICP-750 | 1116 ms | 958 ms | 1053 ms |
| ICP-10000 | 1199 ms | 1105 ms | 1132 ms |

Cả hai trang có trung vị 51 truy vấn trong cả ba trường hợp. Không thêm JS, CSS, AJAX hay tài nguyên mới. Khi tắt không đọc repeater. Ba lần đo chưa đủ kết luận tốc độ hosting. Chưa kiểm tra MySQL production, cache ngoài, thiết bị vật lý, CF7 trên hosting hay clipboard Office thật.
