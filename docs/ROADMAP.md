# Việc cần duyệt sau WB-003
- Xác nhận phiên bản plugin chính thức cập nhật, kiểm thử tương thích trước khi lên staging có dữ liệu thật.
- Xem xét phương án snapshot và khôi phục riêng cho MySQL hoặc MariaDB, kiểm thử xung đột với thay đổi sau nâng cấp và dữ liệu lớn.
- Đánh giá cache trang tách ngôn ngữ, hiệu năng máy chủ và LCP trên thiết bị thật. Duyệt slug chi tiết trước chuyển 301.
- Bổ sung kiểm thử tự động thao tác kéo thả từng trường, quyền Editor và khả năng phục hồi tiến trình bị ngắt. Không triển khai các tính năng thương mại ngoài phạm vi.
