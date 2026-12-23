# WB-002 · Hiệu năng · 23/12/2026
Lighthouse CLI trong Chrome headless, trang chủ VI khi đăng xuất, WordPress local PHP 8.4 và SQLite. Một lần đo mỗi cấu hình cho ZIP cuối. Cho phép lập chỉ mục trên bản thử chỉ nghe ở loopback, máy chủ thử chuyển /robots.txt đến WordPress. Không thay đổi production.

|Cấu hình|Performance|Accessibility|SEO|LCP|CLS|
|---|---:|---:|---:|---:|---:|
|Desktop preset|100|100|100|0,615 s|0,00074|
|Mobile mặc định|93|100|100|2,637 s|0|

Bản thử trước đó thiếu meta description và bị chặn index nên SEO 54. Đã bổ sung mô tả và đo lại. Mobile còn vượt mục tiêu LCP 2,5 s. Đo lại trên hosting thật, đặc biệt cho bản Hàn. Không suy rộng từ localhost sang tốc độ của khách hàng.

Dung lượng chưa nén truyền tải của style.css là 9.018 byte, ui.js 1.555 byte và admin.js 599 byte. CSS phông chữ riêng VI 3.665 byte, KO 87.834 byte. Tổng CSS KO thô vượt 80 KB. Chưa xác nhận ngưỡng sau minify. WOFF2 tổng 3.649.784 byte chia theo unicode-range, không tải toàn bộ khi mở một trang. Ảnh đầu ưu tiên cao, ảnh dưới tải chậm. MP4 và YouTube chỉ gắn sau tương tác.
