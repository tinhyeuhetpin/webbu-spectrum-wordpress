# Từ 2.6.0 về 2.5.0

Sao lưu hiện trạng, tạm dừng chỉnh bài. Thay Spectrum bằng ZIP theme 2.5.0 rồi thay Core bằng ZIP plugin 2.5.0. Không xóa dữ liệu. Làm mới cache. Xác minh VI/KO, thứ tự máy, bảng gộp, tài liệu và ảnh. Khối Bảng chuẩn còn nằm trong bài. Phiên bản cũ sẽ hiện lại dòng model, có thể lặp mô tả và hiện thêm bảng ACF. Kiểm tra trước khi công khai. Khôi phục database chỉ khi thực sự cần và sau khi đối chiếu các thay đổi mới.

# Từ 2.5.0 về 2.4.0

Sao lưu hiện trạng. Nếu chỉ sai thứ tự, dùng nút khôi phục trong MaxLab → Sắp xếp sản phẩm trước khi hạ Core. Nếu cần hạ mã, thay theme bằng Spectrum 2.4.0 rồi plugin bằng Core 2.3.0. Hạ mã không đảo menu_order đã lưu. Đối chiếu bản sao nếu cần khôi phục nhiều lần thay đổi. Không ghi đè dữ liệu mới. Kiểm tra lại VI và KO, cache và liên kết.

# Từ 2.4.0 về 2.3.0

Nếu phát sinh lỗi trên staging, lưu hiện trạng, thay theme bằng maxlab-spectrum-v2.3.0-install.zip đã sao lưu, xóa cache và kiểm tra giao diện VI, KO. Giữ nguyên Core và database. Không chạy hoàn tác dữ liệu 2.3 cho lần thay theme này.

---

# Hoàn tác 2.3.0 về 2.2

1. Ngừng sửa nội dung và lưu bản sao hiện tại. Trước khi hạ phiên bản, vào MaxLab → Công cụ nâng cấp, xác nhận và chọn Hoàn tác 2.3. Xem báo cáo mục bỏ qua nếu đã chỉnh tay. Đối chiếu nhãn và thông tin liên hệ. Thao tác này chỉ xử lý những giá trị được công cụ ghi.
2. Nếu vừa khôi phục JSON nhầm, dùng Công cụ → Sao lưu cấu hình → Xem trước hoàn tác. Thực hiện theo thứ tự ngược các lần ghi. Sản phẩm đã nhập, form đã tạo và số liệu không thuộc hai thao tác hoàn tác này.
3. Để quay lại đầy đủ, dùng bản sao tệp và cơ sở dữ liệu cùng thời điểm trước nâng cấp. Kiểm tra phần phát sinh sau sao lưu trước khi thay database. Cài lại đúng cặp Core và theme 2.2.0, xóa cache, kiểm tra cả hai ngôn ngữ và đường dẫn. Không chạy nhập mẫu.

---

# Hoàn tác 2.2.0 về 2.1

Dừng biên tập và sao lưu hiện trạng. Tại MaxLab → Công cụ nâng cấp, kiểm tra báo cáo, xác nhận sao lưu và chọn Hoàn tác 2.2 trước khi thay mã cũ. Công cụ dùng wbc_220_snapshot và so sánh bố cục, giá trị. Nếu có chỉnh sửa, dừng để đối chiếu trên bản sao, không xóa khóa hoặc sửa SQL trực tiếp. Hoàn tác chỉ xử lý các trường do công cụ thay đổi. Không phục hồi toàn bộ website hoặc lịch sử biên tập.

Trên staging thay lại hai ZIP chính xác đã lưu trước nâng cấp, kiểm tra dữ liệu, ngôn ngữ, URL, ảnh, hotline, các bài đã chọn và xóa cache. Nếu cần phục hồi đầy đủ hãy khôi phục snapshot database, uploads và mã vào môi trường riêng để đối chiếu trước. Không dùng rollback mềm của v2 → 2.1 cho WB-004.

# Hoàn tác WB-003

Dừng ghi và sao lưu trạng thái hiện tại trước khi hoàn tác. Dùng Web Bư → Công cụ nâng cấp → xác nhận → Rollback mềm trên chính bản thử còn backup hợp lệ. Công cụ so sánh dấu kiểm tra của bài, meta và nhóm. Bản Hàn do công cụ tạo chưa thay đổi được chuyển về nháp. Bài đã sửa được giữ lại để đối chiếu. Xem nhật ký, kiểm tra bài có thay đổi và ngôn ngữ sau thao tác.

Rollback mềm bỏ cờ schema mới, giữ bản gốc, các term, ACF, liên kết và dữ liệu đã nhập. Không dùng thao tác này để xóa website mẫu. Chạy nâng cấp lại không tự xuất bản nháp. Cần biên tập viên duyệt từng nháp trước khi đăng.

Muốn quay về đúng v2, khôi phục snapshot trước khi cài plugin trong một môi trường riêng, kèm uploads và mã tại 35d7977. Kiểm tra trang chủ, số lượng, dữ liệu đã sửa và so sánh với snapshot sau nâng cấp. Chuyển thủ công các thay đổi phát sinh cần giữ. Không ghi đè cơ sở dữ liệu đang hoạt động. Bản SQLite của công cụ lưu trạng thái trước chuyển đổi dữ liệu, có thể đã chứa cấu hình plugin mới.
