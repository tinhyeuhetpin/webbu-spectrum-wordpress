# Đối chiếu công khai · 23/12/2026
Playwright Chrome đọc https://dfaic.vn/ và các đường dẫn sau với HTTP 200, không đăng nhập. Giao diện nạp style.css phiên bản 2.1.0 giống Git. Không thể suy ra bản Core hoặc dữ liệu quản trị từ CSS.
- / và /ko/home/ có tiêu đề trang chủ đúng ngôn ngữ. Không áp dụng tiền tố /vi/ của local. Có header, footer, nút nổi và liên kết đổi tiếng. Không kích hoạt gọi hoặc nhắn.
- /san-pham/, /thiet-bi/icp-750/, /tin-tuc/, /bai-viet/doc-pho-xrf-tu-vi-tri-va-cuong-do-dinh/, /lien-he/, /wp-sitemap.xml.
- /danh-muc/ với oes-vi/, xrf-vi/, handheld-vi/, icpoes-vi/, icpms-vi/, libs-vi/ có tiêu đề riêng. Trang chủ hiển thị XRF cho cả hai nhóm XRF. Ảnh gốc giữ riêng trong .qa/live.png vì có thông tin liên hệ thực. Không đổi URL hay nội dung thật.
