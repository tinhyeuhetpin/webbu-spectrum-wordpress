# Sau WB-006

Đề nghị chủ dự án duyệt thử trên staging có dữ liệu thật. Rà lại đoạn tiếng Anh và độ rộng nền ảnh DF-1800 với người phụ trách kỹ thuật. Nếu cần, bổ sung cảnh báo nội dung dài trong quản trị và đo hiệu năng thực địa. Chưa áp dụng tự động sửa dữ liệu.

---

# Sau WB-005 · 24/12/2026

- Đo lại LCP mobile trên staging gần hosting, kiểm tra cache HTML khách và nén truyền tải. Thu thập tương tác thực trước khi đánh giá INP.
- Xác nhận bản dịch KO và From với đơn vị quản trị email. Thử chuyển thư có kiểm soát sau phê duyệt.
- Thử tệp Excel với dữ liệu sản phẩm đã ẩn thông tin riêng, rà các tệp Media nằm ngoài ổ đĩa máy chủ và lịch WP-Cron.

---

# Việc cần duyệt sau WB-004

- Bản sao staging dùng phiên bản MySQL hoặc MariaDB, cache, PHP và plugin chính thức tương ứng hosting. Đối chiếu tùy chỉnh trước khi triển khai.
- Đo dữ liệu lớn, xem xét chỉ mục tìm kiếm chuyên biệt nếu có bằng chứng về truy vấn chậm. Chưa thêm bảng, plugin hoặc dịch vụ.
- Kiểm tra Safari và thiết bị thật, quy trình Media Library, bàn phím và đọc màn hình. Phê duyệt biên tập song ngữ trước khi đổi nhãn thật.
- Chưa đổi URL, thiết kế tổng thể hay cấu trúc dữ liệu sang hệ thống khác.

# Việc cần duyệt sau WB-003
- Xác nhận phiên bản plugin chính thức cập nhật, kiểm thử tương thích trước khi lên staging có dữ liệu thật.
- Xem xét phương án snapshot và khôi phục riêng cho MySQL hoặc MariaDB, kiểm thử xung đột với thay đổi sau nâng cấp và dữ liệu lớn.
- Đánh giá cache trang tách ngôn ngữ, hiệu năng máy chủ và LCP trên thiết bị thật. Duyệt slug chi tiết trước chuyển 301.
- Bổ sung kiểm thử tự động thao tác kéo thả từng trường, quyền Editor và khả năng phục hồi tiến trình bị ngắt. Không triển khai các tính năng thương mại ngoài phạm vi.
