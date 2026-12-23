# Kiểm tra MaxLab 2.2.0 · 23/12/2026

Phạm vi gồm mã nguồn, kiểm tra công khai dfaic.vn và thử nghiệm ghi trên local. Đây là kiểm tra chức năng, chưa phải đánh giá an ninh độc lập.

| Mức | Căn cứ | Phát hiện và nguyên nhân | Xử lý |
|---|---|---|---|
| Critical | Rủi ro | Thay thư mục hoặc chạy lại mẫu có thể đổi cấu hình hoặc tạo nội dung ngoài ý muốn | Giữ thư mục kỹ thuật và schema. Đã thử cập nhật không nhập mẫu. Chưa ghi nhận sự cố mất dữ liệu trong thử nghiệm |
| High | Tái hiện công khai | Hai thẻ XRF cùng đọc phần tử đầu tiên của mảng mẫu. Footer ghép thêm chữ cố định | Tách nhãn khỏi tiêu đề, bỏ nối chuỗi, sửa tại từng term. Không tự đổi nhãn đang dùng |
| High | Mã nguồn | Bộ lọc sai bỏ qua điều kiện. Tìm kiếm lấy toàn bộ ID vào PHP | Trả rỗng cho nhóm lạ, tìm theo tên hoặc model trong truy vấn giới hạn và phân trang |
| High | Mã nguồn | Tin lớn phụ thuộc thứ tự và CSS. Quan hệ có thể nhận sai loại hoặc trùng | Chọn ID riêng, kiểm tra công khai và ngôn ngữ, loại trùng. Nâng cấp từ selected theo từng layout |
| High | Rủi ro | Ghi cả flexible content có thể mất sửa đổi | Chỉ bổ sung từng trường, lưu ảnh chụp giá trị, khóa thao tác, đối chiếu trước hoàn tác |
| Medium | Mã nguồn | Sản phẩm nhiều nhóm lấy term đầu tiên, nhóm đã xóa có thể làm sai liên kết | Sắp ổn định, dùng cùng bộ đọc cho breadcrumb, thẻ và tìm kiếm, bỏ qua ID lỗi |
| Medium | Tái hiện local | ACF trả chế độ nhãn rỗng khi tạo bằng API. WordPress có thể thu gọn Meta Boxes | Chỉ áp dụng hai giá trị hiện hoặc ẩn rõ ràng. Hướng dẫn mở Meta Boxes |
| Medium | Mã nguồn | Tắt Polylang từng trả lại sáu nhóm mẫu. Nội dung KO có thể lấy văn bản VI | Đọc taxonomy đang có, dùng quan hệ ngôn ngữ lưu sẵn khi tắt plugin. Không dùng mô tả VI làm mặc định KO |
| Low | Tái hiện local | Tên site cũ còn trên thanh admin khi blogname giữ mặc định | Chỉ di chuyển tên mặc định khớp chính xác sau xác nhận |
| Recommendation | Đề xuất | Chưa có số đo trên MariaDB, dữ liệu lớn, cấu hình đồng bộ thật hoặc cache CDN | Kiểm tra staging và đối chiếu tùy chỉnh trước khi thay ZIP |

## Phạm vi kiểm tra

- Header, footer, menu mobile, liên kết nhóm, trang chính VI/KO, canonical và hreflang được kiểm tra bằng trình duyệt trên dữ liệu thử. Không gửi liên hệ. Không kiểm tra toàn bộ URL của từng bản dịch thật.
- Mẫu chi tiết hiển thị ảnh, model, thư viện, thông số kể cả giá trị 0, tài liệu, video và nhóm liên quan. Đã kiểm tra HTML, chưa tải PDF bên ngoài hoặc phát video bên thứ ba.
- 14 nhóm ACF. Kiểm tra lưu trường term, kéo thả, dữ liệu đọc lại, giới hạn layout, quyền Editor và Administrator. Chưa kiểm tra mọi trình duyệt hoặc thao tác Media Library.
- Chuỗi tên cũ trong mã chạy chỉ còn ở includes/upgrade.php để nhận diện blogname, hai trường công ty, theme mod và đoạn giới thiệu mẫu khớp nguyên văn VI/KO. Các tài liệu 2.1 và nhật ký lịch sử giữ nguyên tên thời điểm đó. Giữ DFAIC và các khóa kỹ thuật. Không thay nội dung đã chỉnh.
- PHP báo lỗi trong hai phép thử ban đầu do script QA nạp lại thư viện ảnh và hàm của theme cũ. Đã tách bản thử và sửa script. WordPress cục bộ còn cảnh báo kết nối cập nhật WordPress.org. Không thấy lỗi PHP của theme hoặc Core trong lượt kiểm tra cuối.
