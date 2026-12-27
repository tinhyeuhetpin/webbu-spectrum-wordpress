# Hiệu năng 2.4 → 2.5

Chrome 1440 × 900 trên cùng WordPress local, PHP 8.4 SQLite, cùng dữ liệu và plugin. Lighthouse desktop một lần mỗi phiên bản, RTT 40 ms, 10.240 Kbps, CPU ×1. TTFB và tài nguyên cùng nguồn lấy trung vị ba lần mở ngữ cảnh mới qua Playwright. TTFB tính từ đầu điều hướng đến responseStart. Request gồm cả HTML. JS và CSS tính bằng byte transferSize.

| Trang | Lighthouse | LCP ms | CLS | TTFB ms | Request | JS | CSS | SQL |
|---|---|---|---|---|---|---|---|---|
| Chủ VI | 99 → 99 | 651 → 648 | 0,00468 → 0,00347 | 865 → 976 | 31 → 33 | 69297 → 69306 | 21438 → 22732 | 62 → 62 |
| Sản phẩm | 100 → 100 | 710 → 644 | 0,00315 → 0,00222 | 960 → 954 | 20 → 22 | 3456 → 3465 | 18061 → 19355 | 54 → 54 |
| XRF | 99 → 100 | 625 → 713 | 0,00242 → 0,00261 | 849 → 972 | 19 → 21 | 3456 → 3465 | 18061 → 19355 | 56 → 56 |
| ICP-750 | 100 → 100 | 586 → 551 | 0,00642 → 0,00678 | 908 → 863 | 16 → 18 | 4255 → 4264 | 18061 → 19355 | 50 → 50 |

2.5 có LCP thấp hơn trên ba trang nhưng cao hơn 88 ms ở XRF. TTFB tốt hơn ở sản phẩm và chi tiết, kém hơn ở trang chủ và XRF. Không đủ mẫu để kết luận nhanh hơn toàn site. Trang chủ có một lần chỉ ghi nhận 28 request ở mốc 650 ms sau tải. Hai SVG cục bộ thêm hai request. Không thấy order.js, order.css, sortable hay admin-ajax của màn hình sắp xếp trên bốn trang. Số truy vấn giữ nguyên. Phép đo trước khi hoàn thiện khóa lưu và xử lý dòng kéo chỉ chạy trong quản trị. Không suy rộng sang máy chủ thật.
