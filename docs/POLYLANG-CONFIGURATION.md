# Cấu hình Polylang

1. Trong Languages, thêm Tiếng Việt (vi, locale vi) và 한국어 (ko, locale ko_KR). Chọn ngôi sao cho tiếng Việt.
2. Trong Đường dẫn tĩnh, chọn Tên bài viết. Trong cài đặt URL của Polylang, dùng thư mục, bỏ phân đoạn language, hiện cả mã ngôn ngữ mặc định và dùng mã ngôn ngữ cho trang chủ. Không tự nhận ngôn ngữ trình duyệt trong phép thử.
3. Core khai báo wb_device, wb_news và wb_product_category cho Polylang. Giữ hỗ trợ Pages. Tắt đồng bộ toàn bộ custom fields, không dùng Synchronized posts. Để chia sẻ tệp gốc, không bật dịch Media khi chưa kiểm thử riêng.
4. Mở /vi/, /ko/, /vi/san-pham/, /ko/products/, /vi/tin-tuc/, /ko/news/, /vi/lien-he/ và /ko/contact/. Nếu vừa đổi thiết lập, lưu lại Đường dẫn tĩnh một lần. Các trang chi tiết dùng thiet-bi hoặc bai-viet và slug riêng. Ví dụ /ko/thiet-bi/icp-750-ko/.
5. Bộ chuyển lấy bản dịch đã xuất bản của ID hiện tại. Không có bản dịch thì lựa chọn bị vô hiệu hóa. Polylang phát hreflang. Khi không phát hiện plugin SEO phổ biến, theme in canonical. Sitemap WordPress nằm tại /wp-sitemap.xml nếu cho phép lập chỉ mục.

Tài liệu [Polylang và ACF](https://polylang.pro/documentation/support/guides/working-with-acf-pro/).
