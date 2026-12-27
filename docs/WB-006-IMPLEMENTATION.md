# Triển khai 2.4.0

single-wb_device.php dùng Template Hierarchy, chỉ render dữ liệu khi qua kiểm tra mật khẩu. Banner giữ breadcrumb, H1 và CTA ở đầu. inc/details.php chuẩn hóa gallery, bảo toàn trường ACF đã xóa, dự phòng legacy và tạo section có nội dung. Bộ lọc the_content chạy một lần, token H1 từ trình soạn thảo chuyển thành H2. Nhãn và URL theo ngôn ngữ hiện tại. Tái sử dụng wb_catalog, wb_public_args và wb_valid_picks cho danh sách liên quan.

assets/product.css được gắn vào style chính trên trang thiết bị để bỏ một yêu cầu chặn hiển thị. assets/product.js đổi ảnh qua template trơ, giữ srcset và sizes. assets/ui.js bọc bảng nội dung trong vùng cuộn. Không sửa grid dùng chung. Data attribute ml-doc tương thích thống kê. Bộ đếm đếm click, không xác nhận tải hoàn tất.

Không đổi schema, slug, URL, trường ACF hoặc Core. Không yêu cầu chạy lại công cụ dữ liệu. tests/product-layout.cjs dùng Playwright và Chrome, nhận các URL sản phẩm localhost, chạy kiểm tra 14 chiều rộng và bàn phím.
