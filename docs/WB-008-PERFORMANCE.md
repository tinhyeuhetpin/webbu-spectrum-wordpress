# Hiệu năng MaxLab 2.5 → 2.6

Chrome desktop 1440 × 900, PHP 8.4 và SQLite trên cùng bản WordPress local, cùng dữ liệu, CF7 và các plugin. Lighthouse một lượt mỗi phiên bản, RTT 40 ms, 10.240 Kbps, CPU ×1. TTFB từ đầu điều hướng đến responseStart, số yêu cầu cùng nguồn gồm HTML, transferSize JS và CSS ngoài tính theo byte, SQL từ get_num_queries. Trung vị ba lần dùng ngữ cảnh mới, lấy tài nguyên sau sự kiện load 650 ms.

| Trang | Lighthouse | LCP ms | CLS | TTFB ms | Request | JS byte | CSS byte | SQL |
|---|---|---|---|---|---|---|---|---|
| Trang chủ | 99 → 99 | 652 → 652 | 0.00149 → 0.00444 | 936 → 1016 | 33 → 33 | 69306 → 69447 | 22732 → 22732 | 62 → 62 |
| Sản phẩm | 99 → 99 | 643 → 643 | 0.00227 → 0.00121 | 1015 → 947 | 22 → 22 | 3465 → 3606 | 19355 → 19355 | 54 → 54 |
| ICP-10000 ngắn | 100 → 99 | 552 → 595 | 0.01094 → 0.00276 | 963 → 956 | 18 → 18 | 4264 → 5885 | 19355 → 19355 | 50 → 50 |
| ICP-750 dài | 99 → 99 | 596 → 604 | 0.06060 → 0.00319 | 1004 → 914 | 18 → 18 | 4264 → 5885 | 19355 → 19355 | 50 → 50 |
| DF-1600 (50 dòng) | 100 → 100 | 550 → 572 | 0.01620 → 0.00276 | 978 → 886 | 18 → 18 | 4264 → 5885 | 19355 → 19355 | 55 → 55 |
| Tin tức | 99 → 99 | 705 → 701 | 0.00061 → 0.00059 | 972 → 909 | 22 → 22 | 3465 → 3606 | 19355 → 19355 | 53 → 53 |
| Liên hệ | 99 → 99 | 716 → 735 | 0.00376 → 0.00376 | 1763 → 936 | 23 → 25 | 46794 → 69447 | 22732 → 22732 | 51 → 51 |

Ở ba trang thiết bị, số request và truy vấn không đổi. JS tăng 1.621 byte cho mô tả và cuộn bảng, gồm 141 byte thay đổi chung. CSS chi tiết được chèn trong HTML nên không tính vào CSS ngoài. Không tải paste.js hoặc paste.css ở frontend. Điểm ICP-10000 giảm 1, LCP ba máy tăng 8–43 ms. CLS giảm trên cả ba. TTFB trên trang chủ tăng 80 ms. Trang liên hệ có biến động tài nguyên tải trễ, không thể kết luận mức tăng tốc từ mẫu này.

## Kiểm soát sai lệch

Đã chạy lại TTFB và tài nguyên theo thứ tự 2.5 → 2.6 bằng hai bộ ZIP khi không chạy song song các bài thử giao diện. Dùng kết quả này cho bảng trên. Lighthouse giữ nguyên số đo ban đầu. SHA-256 dữ liệu trước sau bằng nhau. Kết quả lượt đầu có tải nền để đối chiếu bên dưới. Không coi số đo local là cam kết tốc độ hosting.

| Trang | Lighthouse | LCP ms | CLS | TTFB ms | Request | JS byte | CSS byte | SQL |
|---|---|---|---|---|---|---|---|---|
| Trang chủ | 99 → 99 | 652 → 652 | 0.00149 → 0.00444 | 994 → 1036 | 33 → 33 | 69306 → 69447 | 22732 → 22732 | 62 → 62 |
| Sản phẩm | 99 → 99 | 643 → 643 | 0.00227 → 0.00121 | 917 → 935 | 22 → 22 | 3465 → 3606 | 19355 → 19355 | 54 → 54 |
| ICP-10000 ngắn | 100 → 99 | 552 → 595 | 0.01094 → 0.00276 | 1012 → 1133 | 18 → 18 | 4264 → 5885 | 19355 → 19355 | 50 → 50 |
| ICP-750 dài | 99 → 99 | 596 → 604 | 0.06060 → 0.00319 | 871 → 1464 | 18 → 18 | 4264 → 5885 | 19355 → 19355 | 50 → 50 |
| DF-1600 (50 dòng) | 100 → 100 | 550 → 572 | 0.01620 → 0.00276 | 914 → 1525 | 18 → 18 | 4264 → 5885 | 19355 → 19355 | 55 → 55 |
| Tin tức | 99 → 99 | 705 → 701 | 0.00061 → 0.00059 | 883 → 1372 | 22 → 22 | 3465 → 3606 | 19355 → 19355 | 53 → 53 |
| Liên hệ | 99 → 99 | 716 → 735 | 0.00376 → 0.00376 | 1019 → 1277 | 25 → 23 | 69306 → 46935 | 22732 → 22732 | 51 → 51 |
