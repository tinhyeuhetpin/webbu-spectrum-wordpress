# Ghi chú bàn giao

- Nguồn tham khảo https://www.dfspectrometer.com/ và https://github.com/WordPress/agent-skills
- Dữ liệu mẫu nằm ở functions.php. Render và truy vấn trong index.php. CSS duy nhất của theme trong style.css. Không có JavaScript frontend riêng. Ảnh mẫu lab.webp và demo.mp4 được tải từ host.
- Bộ khởi tạo dùng một lần. Không xóa các trang đã gán ID. Khi cần thay trang, cập nhật wb_pages sau khi sao lưu.
- Duyệt trước khi bổ sung bộ lọc ứng dụng, PDF catalogue hoặc URL ngôn ngữ riêng. Chưa có nhu cầu cài plugin bổ sung.
- Để khôi phục Git sau giải nén, chạy git clone webbu.bundle webbu. Sau khi có kho trống, đặt origin tới URL kho mới bằng git remote set-url origin URL rồi git push -u origin main.
- Tạo ZIP từ thư mục gốc với zip -r webbu-spectrum.zip webbu-spectrum. Không đóng gói .codex vào theme.

Ghi chú trên áp dụng cho 1.0.0. Từ 2.0.0 xem HANDOVER.md.
