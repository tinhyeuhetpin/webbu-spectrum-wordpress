# Hoàn tác 2.2.0 về 2.1

Dừng biên tập và sao lưu hiện trạng. Tại MaxLab → Công cụ nâng cấp, kiểm tra báo cáo, xác nhận sao lưu và chọn Hoàn tác 2.2 trước khi thay mã cũ. Công cụ dùng wbc_220_snapshot và so sánh bố cục, giá trị. Nếu có chỉnh sửa, dừng để đối chiếu trên bản sao, không xóa khóa hoặc sửa SQL trực tiếp. Hoàn tác chỉ xử lý các trường do công cụ thay đổi. Không phục hồi toàn bộ website hoặc lịch sử biên tập.

Trên staging thay lại hai ZIP chính xác đã lưu trước nâng cấp, kiểm tra dữ liệu, ngôn ngữ, URL, ảnh, hotline, các bài đã chọn và xóa cache. Nếu cần phục hồi đầy đủ hãy khôi phục snapshot database, uploads và mã vào môi trường riêng để đối chiếu trước. Không dùng rollback mềm của v2 → 2.1 cho WB-004.

# Hoàn tác WB-003

Dừng ghi và sao lưu trạng thái hiện tại trước khi hoàn tác. Dùng Web Bư → Công cụ nâng cấp → xác nhận → Rollback mềm trên chính bản thử còn backup hợp lệ. Công cụ so sánh dấu kiểm tra của bài, meta và nhóm. Bản Hàn do công cụ tạo chưa thay đổi được chuyển về nháp. Bài đã sửa được giữ lại để đối chiếu. Xem nhật ký, kiểm tra bài có thay đổi và ngôn ngữ sau thao tác.

Rollback mềm bỏ cờ schema mới, giữ bản gốc, các term, ACF, liên kết và dữ liệu đã nhập. Không dùng thao tác này để xóa website mẫu. Chạy nâng cấp lại không tự xuất bản nháp. Cần biên tập viên duyệt từng nháp trước khi đăng.

Muốn quay về đúng v2, khôi phục snapshot trước khi cài plugin trong một môi trường riêng, kèm uploads và mã tại 35d7977. Kiểm tra trang chủ, số lượng, dữ liệu đã sửa và so sánh với snapshot sau nâng cấp. Chuyển thủ công các thay đổi phát sinh cần giữ. Không ghi đè cơ sở dữ liệu đang hoạt động. Bản SQLite của công cụ lưu trạng thái trước chuyển đổi dữ liệu, có thể đã chứa cấu hình plugin mới.
