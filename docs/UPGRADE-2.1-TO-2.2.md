# Cập nhật dfaic.vn từ 2.1 lên MaxLab 2.2.0

1. Sao lưu đầy đủ database, uploads, theme, plugin và cấu hình ngoài thư mục public. Kiểm tra phục hồi trên staging. Ghi lại trang chủ, URL, logo, hotline, ID, lựa chọn tin và nội dung tùy chỉnh. So sánh mã hosting để không mất sửa đổi trực tiếp trong theme hoặc plugin.
2. Thử trên bản sao trước. Kiểm tra tính tương thích của ACF Pro và Polylang Pro chính thức. Giữ vi mặc định, ko và quy tắc permalink hiện hành. Không bật đồng bộ tất cả trường.
3. Trong Plugin → Cài plugin mới → Tải plugin lên, chọn maxlab-core-v2.2.0-install.zip. Xác nhận thay thế webbu-core. Trong Giao diện → Giao diện → Thêm mới → Tải giao diện lên, thay thế webbu-spectrum bằng maxlab-spectrum-v2.2.0-install.zip. Nếu WordPress đề nghị tạo bản thứ hai, dừng và kiểm tra thư mục. Không gỡ plugin, không nhập lại demo.
4. Trước khi sửa trang, vào MaxLab → Công cụ nâng cấp → Nâng cấp dữ liệu 2.1 → 2.2. Xem trước các khóa và ID. Nếu đúng, xác nhận đã sao lưu rồi bấm Áp dụng 2.2. Công cụ giữ bản sao từng trường trong DB. Không dùng nút nâng cấp cũ v2 → 2.1. Nếu không có schema 2.1, cần rà soát riêng.
5. Chạy lại màn hình xem trước, số thay đổi mới phải bằng 0. Kiểm tra tên công ty và tên website, nội dung cả hai trang chủ, logo, hotline, ảnh, bài cũ, model, bộ lọc, tài liệu và liên kết dịch. Nhãn mặc định nhóm cầm tay được bảo toàn. Đặt Handheld XRF theo CATEGORY-GUIDE.md nếu muốn phân biệt.
6. Xóa cache website và CDN. Kiểm tra /, /ko/home/, /san-pham/, /danh-muc/handheld-vi/, /tin-tuc/ và /lien-he/. Chỉ áp dụng trên website thật sau khi chủ dự án duyệt và đã có phương án phục hồi. Không gửi liên hệ thật khi thử.

## Hoàn tác

Dừng chỉnh sửa, sao lưu trạng thái hiện tại. Dùng Hoàn tác 2.2 trước khi thay lại ZIP cũ. Nếu bố cục hay trường đã thay đổi, công cụ sẽ dừng hoặc bỏ qua để bảo toàn dữ liệu. Đối chiếu bản sao trên staging. Khôi phục đầy đủ cần snapshot ngoài website.
