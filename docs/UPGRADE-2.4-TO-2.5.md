# Nâng cấp dfaic.vn lên 2.5.0

1. Sao lưu cơ sở dữ liệu, wp-content và giữ bộ cài Spectrum 2.4.0, Core 2.3.0. Ghi thứ tự sản phẩm hiện tại. Kiểm tra checksums.sha256 và thử trên bản sao trước.
2. Vào Plugin → Cài mới → Tải plugin lên. Chọn maxlab-core-v2.5.0-install.zip rồi thay phiên bản cũ. Kiểm tra MaxLab Core đang bật.
3. Vào Giao diện → Thêm mới → Tải giao diện lên. Chọn maxlab-spectrum-v2.5.0-install.zip và thay theme đang dùng. Không tải ZIP source. Giữ ACF Pro, Polylang Pro và CF7. Không nhập lại demo hoặc lưu lại đường dẫn tĩnh.
4. Xóa cache trang liên quan nếu hosting đang giữ HTML cũ. Kiểm tra hai phiên bản 2.5.0, trang chủ, cờ, chi tiết, XRF, liên hệ, phân trang và sản phẩm ở cả hai ngôn ngữ. Chỉ lưu trong MaxLab → Sắp xếp sản phẩm khi muốn áp dụng thứ tự thủ công.
5. Nếu có lỗi, dừng chỉnh nội dung và làm theo rollback-guide.md trong gói bàn giao.
