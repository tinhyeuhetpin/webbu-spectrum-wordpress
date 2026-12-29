# Nâng cấp MaxLab 2.6.0 lên 2.6.1

1. Sao lưu database và wp-content. Giữ bộ cài 2.6.0. Đối chiếu checksums.sha256 và thử trên bản sao.
2. Vào Plugin → Cài mới → Tải plugin lên, chọn maxlab-core-v2.6.1-install.zip rồi thay phiên bản cũ.
3. Vào Giao diện → Thêm mới → Tải giao diện lên, chọn maxlab-spectrum-v2.6.1-install.zip rồi thay theme đang dùng. Không dùng ZIP source. Giữ ACF Pro, Polylang Pro và CF7. Không nhập lại dữ liệu hoặc đặt lại cấu hình.
4. Trong **MaxLab → Cài đặt sản phẩm**, ngay dưới **Hiện mô tả ngắn**, chọn **Hiện bảng thông số kỹ thuật** rồi **Lưu thay đổi**. Chọn **Ẩn** để bỏ mục tự động ACF và dữ liệu cũ trên cả VI và KO. Chọn **Hiển thị** để trở về quy tắc của từng sản phẩm. Bảng HTML dán vào nội dung là nguồn độc lập và luôn giữ nguyên.
5. Kiểm tra trang VI và KO ở cửa sổ riêng tư. Nếu hosting hoặc CDN giữ HTML cũ, xóa cache các URL sản phẩm ở cả hai ngôn ngữ. Không cần xóa toàn bộ cache cho mỗi lượt xem.

## Hoàn tác

Muốn hiện lại bảng, bật công tắc. Kiểm tra nguồn riêng và các dòng dữ liệu nếu một máy vẫn thiếu bảng. Muốn hạ mã, thay theme rồi Core bằng ZIP 2.6.0 và kiểm tra lại cache. Bản cũ bỏ qua công tắc chung nên mục tự động có thể hiện lại. Không xóa dữ liệu hoặc khôi phục database đè lên nội dung mới.
