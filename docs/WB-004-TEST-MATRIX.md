# Ma trận WB-004 · 23/12/2026

| TEST | Kết quả | Quan sát trên local |
|---|---|---|
|01|Đạt trong phạm vi thử|MaxLab, DFAIC, tiêu đề, footer, menu quản trị và preview. Tên riêng được giữ|
|02|Đạt|Lưu term Handheld XRF trong WordPress, tải lại đúng nhãn, kiểm tra thẻ thật|
|03|Đạt|Tắt show_label bằng ACF, HTML mất dòng b, bật lại|
|04|Đạt|Chọn 3 nhóm rồi kéo trong quản trị. ID 19,9,14 thành 9,19,14. Đối chiếu HTML|
|05|Đạt|Đổi nhãn, tiêu đề, mô tả và ảnh riêng, trang nhóm vẫn có tiêu đề gốc|
|06|Đạt|Tạo nhóm con thứ 7, ảnh 42 và máy thử. Kiểm tra link và lọc theo cha|
|07|Đạt|Xóa nhóm đang chọn, từ 2 dòng còn 1, không lỗi PHP|
|08|Đạt trong phạm vi thử|Máy gán 3 nhóm, kiểm tra đường dẫn, liên quan, lọc và breadcrumb theo thứ tự|
|09|Đạt|ICP 2, ICP-750 1, DF-1600 1, XRF 5, 750 1, cầm tay 1, 휴대용 1, no-match-000 0|
|10|Đạt|8 model ML-QA trong nhóm con, lọc nhóm cha và từ khóa. Trang đầu 6, trang sau 2, giữ tham số và mapping KO|
|11|Đạt|Bài ID 20 có ngày 2020 đứng bên trái dù cũ hơn các bài khác|
|12|Đạt|Kéo 18,22,17 thành 22,18,17, kiểm tra HTML, không lặp 20. selected cũ còn nguyên|
|13|Đạt|Chuyển tin chính sang draft, bị loại và chọn bài công khai khác|
|14|Đạt logic|Từ 0 đến 6 bài trả lần lượt 0,1,2,3,4,4,4. Không chụp riêng từng cấu hình|
|15|Đạt|VI chọn 3 nhóm và bài 20. KO chọn 2 nhóm và bản dịch của 18. Chặn ID sai ngôn ngữ|
|16|Đạt SQLite|ZIP cập nhật đúng 2 thư mục. 2.1.1 có sửa riêng 46 thay đổi, 0 lần hai, hoàn tác 46. 2.1.0 có 39 thay đổi, 0 lần hai, hoàn tác 39. Hai bộ dữ liệu khác nhau|
|17|Đạt SQLite|ZIP sạch, hai lượt nhập, 19 cặp nội dung, 6 cặp nhóm, 9 khối mỗi ngôn ngữ|
|18|Đạt trên Chrome|360, 375, 390, 430, 768, 1024, 1366, 1440, 1920 px. Không tràn ngang trang chủ hoặc ảnh hỏng|
|19|Một phần|Lint đạt. Console, ảnh, phản hồi và chuyển ngôn ngữ trên đường dẫn đã thử đạt. Không kiểm toán đầy đủ WCAG. Có cảnh báo WordPress.org trên máy thử|
|20|Một phần|Giả lập production local SQLite, thiếu xác nhận bị chặn. Hai lượt cài giữ trang cũ và tạo đúng VI/KO. Chưa có MySQL hoặc hosting thật|

Bổ sung kiểm tra tự bù và ưu tiên sản phẩm, thiếu nhóm, thiếu dịch, loại nháp, riêng tư và thùng rác. Thử thay slug và model, ảnh đại diện, gallery, thông số, URL tài liệu và video bằng API. Không đưa dữ liệu thử vào bản phát hành.
