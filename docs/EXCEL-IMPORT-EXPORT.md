# Trao đổi sản phẩm

Trong MaxLab → Công cụ → Import / Export sản phẩm, tải XLSX theo trạng thái, ngôn ngữ, danh mục hoặc các ID cách nhau bằng dấu phẩy. Giới hạn 500 sản phẩm. CSV UTF-8 có BOM và bảo vệ ô giống công thức. Nhập cột model dưới dạng văn bản, ưu tiên XLSX.

1. Dùng sheet1 của tệp mẫu, thay dòng ví dụ. Mỗi dòng có tên, model và vi hoặc ko. Điền slug danh mục cùng ngôn ngữ. Ảnh dùng ID thư viện phân cách dấu phẩy, ảnh đầu là đại diện. Video dùng ID hoặc YouTube. PDF nhận ID hoặc danh sách JSON.
2. Cột đặc điểm và ứng dụng dùng mảng như [{"title":"Hợp kim","body":"Phân loại","image":0}]. Thông số dùng [{"label":"Khối lượng","value":"12","unit":"kg"}]. Tham khảo cấu trúc từ bản xuất. Không dùng macro, công thức hoặc liên kết tải ảnh.
3. Tối đa 4 MB, 500 dòng dữ liệu, cột A–Z. Chọn Tạo nháp với ID trống. Chỉ dùng Cập nhật sau khi sao lưu. ID chỉ định sản phẩm trong cùng ngôn ngữ, nếu bỏ ID sẽ dò model. Kiểm tra kỹ tên và ID, nhất là khi đổi model. Trạng thái trong tệp chỉ để đối chiếu. Trường lặp được thay cả danh sách khi cung cấp.
4. Ghép cột, Xem trước, kiểm tra dòng bị bỏ qua rồi xác nhận từng lô tối đa 20. Phiên tạm 20 phút. Kiểm tra sản phẩm sau mỗi lô. Dùng Polylang nối bản dịch sau khi nhập.

Core dùng PHP ZIP, XMLWriter, SimpleXML và mbstring. Bộ đọc ghi OOXML nằm trong includes/sheets.php, chỉ nạp khi thao tác. Không cần Composer hoặc gói Excel ngoài.
