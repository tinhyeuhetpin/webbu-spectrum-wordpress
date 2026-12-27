# DF-1800 EDXRF · nguyên nhân

Ở https://dfaic.vn/thiet-bi/df-1800-edxrf/ khối .split.detail rộng 1280, cao 1930 px. Hai cột 608 px, khoảng cách 64 px, align-items center. Đầu khối y=353, gallery cao 434 bắt đầu y=1101, CTA y=2232. Cùng template ở DF-1600 cao 545 px, nút y=743. Độ dài dữ liệu làm lộ lỗi cấu trúc.

index.php đặt article, wb_details và CTA vào cột bên phải. Article thực tế chỉ 193 ký tự, cả khối 4215 ký tự. Phần dài ngoài article không thể sửa bằng riêng the_content. Summary được xuất dưới dạng chữ trong một đoạn, mất hiệu ứng xuống dòng. Không có quyền đọc dữ liệu gốc production để kết luận nguồn nhập.

Giữ bộ lọc the_content một lần cho HTML WordPress. Summary và repeater dạng text bảo toàn ngắt dòng, không suy diễn danh sách khi nguồn là chữ liền. Excel dùng wp_kses_post cho nội dung và sanitize_textarea_field cho mô tả. Không thay đổi cơ sở dữ liệu.
