# Rà soát 2.6 · 27/12/2026

| Phạm vi | Kết luận |
|---|---|
| Tổng quan và dữ liệu | Bỏ nguồn dự phòng lấy cả bài, đường dẫn Xem đầy đủ sai và phần lặp ml-original. Giữ thẻ danh sách. Mô tả do biên tập viên tự lặp trong bài chỉ được cảnh báo. |
| HTML và văn bản | Giữ the_content cho bài, escape văn bản CO/CQ và mô tả. Bảng mới giới hạn thẻ ở cả trình soạn và PHP. Phần nhập Excel từng bỏ qua chuỗi 0 trong cột nội dung, đã sửa. |
| Trình soạn | rawHandler làm mất caption và phạm vi th, ép độ rộng đều. Dùng core/table, giữ scope và tạo figcaption. Có nút mở vùng thông tin khi WordPress thu gọn Meta Boxes. |
| Bảng và ảnh | Thay min-width 9em ở bảng trong sản phẩm bằng quy tắc riêng. Kiểm tra ảnh không tồn tại xen kẽ hai ảnh hợp lệ. Thử chuyển ảnh và cuộn ngang. Không sửa layout tin bằng CSS dành cho bảng sản phẩm. |
| Tương thích | Không đổi liên kết Polylang hoặc sắp xếp WB-007A. Cập nhật sao lưu để đọc JSON cũ. Kiểm tra nội dung không ghi đè bản Hàn và khôi phục cấu hình chung. |
| Frontend | Duyệt 17 tuyến, không thấy asset lỗi hoặc JS exception trong lượt kiểm tra cuối. 404 chủ động cho đường dẫn không tồn tại có thông báo HTTP 404 trong console như dự kiến. Không gọi clipboard từ frontend. |
| Môi trường | WordPress local báo không kết nối được dịch vụ kiểm tra cập nhật WordPress.org. Hai lỗi CLI khi xây dựng phép thử do chưa nạp file config và đếm nhầm số td đã được sửa trong kiểm thử. Không thấy lỗi PHP từ mã sản phẩm trong lượt cuối. |

Giới hạn gồm phiên bản Office, thiết bị thật, lưu bài bằng Classic Editor và plugin bên thứ ba khác cấu hình local. Không gửi thư, không kiểm thử xâm nhập và không ghi production. Chưa đối chiếu mọi liên kết ngoài, mọi tổ hợp plugin hoặc quyền người dùng. Không kết luận toàn bộ website không còn lỗi.
