# Nhật ký 23/12/2026

## WB-002 · Quản lý Git · 23/12/2026

- Xác minh origin, nhánh feature/redesign-v2 và lịch sử v1 bằng Git. GitHub Desktop đã đăng ký thư mục dự án.
- Bổ sung quy tắc loại trừ tệp WordPress cục bộ, cơ sở dữ liệu, bản sao lưu, khóa và nhật ký. Kiểm tra bằng git check-ignore và rà soát tệp đang theo dõi.
- Ghi quy trình kiểm thử, commit theo nhóm chức năng, cập nhật nhật ký và push vào AGENTS.md.

## Khởi tạo v1

- Đọc dfspectrometer.com, chọn nhóm thiết bị, tin và liên hệ. Giới hạn menu ở bốn trang. Không có thương mại điện tử.
- Build và cài 20 kỹ năng từ WordPress/agent-skills tại e6d9f2b vào .codex/skills của dự án. Giấy phép tại .codex/LICENSE.
- Tạo bộ khởi tạo theo yêu cầu, lưu ID trong wb_pages, tránh sửa nội dung cũ. Dùng chung một bài cho VI và KO. Phiên bản này chưa tự dịch.
- Tạo ảnh minh họa, video mẫu và nhãn dòng máy. Tránh lặp một ảnh đại diện cho nhiều máy khác nhau. Cho phép ẩn video.
- Thử trên WordPress Playground PHP 8.3. Đăng nhập, mở Giao diện → Web Bư, gửi form tạo mẫu. Trang chủ mới, bốn mục ở cả hai ngôn ngữ và liên kết chi tiết sản phẩm, tin đầu tiên trả HTTP 200.
- Chưa đo tốc độ trên hosting thực, chưa kiểm tra cuộc gọi thật. Chưa có file logo chính thức. Kho Git cục bộ chưa kết nối remote.
- Kiểm tra Chromium ở 375 và 1200 px, không tràn ngang. Preview dùng HTML trang chủ, CSS và ảnh local, bỏ thanh quản trị.

## 2.0.0 · WB-002 · 23/12/2026
Tách functions.php và index.php thành inc, header, footer và front-page. Bổ sung hình, WOFF2, quản trị Web Bư, nhập mẫu không ghi đè, tìm kiếm và bộ lọc, tin tức, video và liên hệ. Xem docs/TEST-REPORT.md và HANDOVER.md.

## WB-003 · 2.1.0 · 23/12/2026
- WB-003 · Đã chụp baseline, kiểm tra Git, ZIP và kích hoạt plugin trên local.
- WB-003 · Tách CPT, taxonomy, 14 nhóm ACF, quản trị và nâng cấp theo lô. Hai lần chạy giữ 19 cặp và một nháp chưa dịch.
- WB-003 · Đã kiểm tra 9 chiều rộng VI/KO, URL cũ, model đồng bộ, bố cục độc lập và rollback mềm trên local.
- WB-003 · Tiền tố wbc_ bảo toàn 103 mục meta v2. Kiểm tra ZIP sạch, nhập hai lần, tắt bật ba plugin, phục hồi SQLite và rollback 18 bản chưa sửa.
- WB-003 · Đo truy vấn PHP giảm từ 150 xuống 57. Đã kiểm tra lặp nhập từ ZIP sạch và liên kết hai chiều của bài và nhóm.
- WB-003 · Bổ sung ma trận ACF, hướng dẫn phục hồi, bàn giao và báo cáo Lighthouse trung vị ba lượt. Xác minh tệp kiểm thử PHP và JS.

## WB-003 · Web Bư Core 2.1.1 · 23/12/2026

- Thêm cài mẫu riêng cho hosting demo sau khi quản trị viên xác nhận sao lưu, xuất bản và đổi trang chủ. Giữ trang cũ, lưu cấu hình đọc trước khi đổi và kiểm tra hai trang VI/KO. Giữ schema 2.1.0 cùng giới hạn nâng cấp trên bản thử.
- Đã lint PHP, cài ZIP sạch trên WordPress SQLite local mô phỏng production với ACF Pro và Polylang Pro. Tái hiện shortcode [sbq_home], kiểm tra thiếu xác nhận không ghi, chạy hai lần giữ nguyên ID và trang cũ. Đạt 19 cặp nội dung, 6 cặp danh mục, 9 khối mỗi trang chủ. Playwright kiểm tra VI/KO ở 9 độ rộng, không thấy ảnh hỏng. Chưa thử trên MySQL hoặc triển khai hosting.

- 23/12/2026 · WB-004 · XRF trùng từ mã cũ. Đã đối chiếu 14 URL và ghi baseline trong docs/WB-004-*.md, AGENTS.md. Chưa biết Core thật. Tiếp theo sửa thương hiệu.

- 23/12/2026 · WB-004 · 01 · Tên cũ nằm trong PHP và style.css của theme và Core. Đã đổi mặc định, giữ DFAIC. Lint và quét chuỗi VI/KO đạt. Tên lưu cần bước nâng cấp sau.

- 23/12/2026 · WB-004 · 02–05 · Bỏ index và hậu tố cố định trong routing, templates và footer. Thêm categories.php, fields.php, editor.php cho nhãn, thẻ thủ công và lựa chọn bài. Lint đạt, 14 nhóm, tự động 6 thẻ, thủ công rỗng 0. Cần nối truy vấn và thử lưu.

- 23/12/2026 · WB-004 · 06–10 · catalog.php từng gom toàn bộ ID, CSS chọn bài đầu. Đã tách selection.php, sửa front-page.php, CSS và mặc định mẫu. SQLite tìm ICP được 2 máy, chọn 4 tin và 6 máy. Cần thử nâng cấp và giao diện.

- 23/12/2026 · WB-004 · 12 · Tránh ghi đè khi đổi phiên bản. Thêm upgrade.php, tools.php và package.ps1. WordPress nhận ZIP đúng thư mục, 46 thay đổi rồi 0, hoàn tác 46, chạy lại đạt. Có cảnh báo kết nối WordPress.org. Tiếp theo thử cài mới.

- 23/12/2026 · WB-004 · 10–11 · Lỗi mặc định nhãn trống, dự phòng ngôn ngữ và truy vấn nhóm cha trong inc, mẫu chi tiết và editor.php đã sửa. Thêm kiểm thử tests/maxlab*, ảnh thực tế và xử lý blogname cũ. Đạt kiểm tra CLI, hai ngôn ngữ × 9 cỡ, lưu kéo thả và lọc nhóm. Chưa có MySQL. Tiếp theo đóng gói.

- 23/12/2026 · WB-004 · 12 · Tài liệu 2.1 thiếu tùy chọn mới. Cập nhật README, HANDOVER, DECISIONS, PROJECT-STATUS, docs và scripts/deliver.ps1. Đã thử xuất ZIP, 20 ảnh và checksum. Cần kiểm tra staging MySQL trước khi triển khai.
- 23/12/2026 · WB-004 · Đổi nhãn mặc định trên thẻ bài viết từ “Kiến thức” thành “Tin tức” trong webbu-spectrum/inc/catalog.php. Giữ chuyên mục riêng, ngày đăng và nhãn KO. Lint PHP, cài ZIP sạch, nhập hai lượt và kiểm tra 4 thẻ trang chủ cùng 6 thẻ danh sách mỗi ngôn ngữ đều đạt.

- 23/12/2026 · WB-005 · 16 · AGENTS.md và baseline ghi màu sai, tải CF7 thừa trên 2.2.0. Kiểm tra Git và QR đạt, cách ly tài nguyên gốc. Đo local, tiếp theo sửa giao diện.

- 23/12/2026 · WB-005 · 11–12 · Sửa màu .row trong style.css, thêm appearance.php, ngày theo vị trí và nhãn KO. Lint đạt, không thêm JS khách. Cần đo lại Chrome và di chuyển nhãn đã lưu.

- 23/12/2026 · WB-005 · 13–14 · forms.php, contact.php, template và CSS tích hợp danh sách CF7, nhà cung cấp email và QR nội bộ. Form cũ được giữ. Thử 2 lần tạo, AJAX lỗi và thành công ± email, mã 160 px giải đúng. PNG 1758 byte. Chưa gửi SMTP thật, cần đo Network.

- 23/12/2026 · WB-005 · 12,16 · v23.php và tools.php chỉ đọc lúc mở nâng cấp. Thử nhãn và liên hệ 3 thay đổi rồi 0, hoàn tác 3, giữ Sự kiện. Chưa đo trên MySQL.

- 23/12/2026 · WB-005 · 01–03 · workflow.php, editor.js và quick.js dùng quyền và nonce. Đã thấy 11 liên kết, preview ACF chứa thay đổi chưa lưu, trang công khai không đổi, bản sao là nháp. Không tải JS này cho khách. Cần kiểm tra cache hosting.

- 23/12/2026 · WB-005 · 04–05 · products.php, sheets.php và transfers.php thêm ghép cột, nháp và kiểm tra trùng. Thử đọc lại XLSX, CSV, openpyxl, model 00123, VI/KO và chặn hai dòng trùng. Chỉ nạp trong admin, giới hạn 500 dòng. Cần thử dữ liệu thật trên staging.

- 23/12/2026 · WB-005 · 06 · config.php, transfers.php giới hạn theo schema ACF và site, xem trước, snapshot và hoàn tác. Thử phục hồi màu và tiêu đề rồi hoàn tác đạt. Chỉ admin theo yêu cầu. Không tự ghép ID khác site.

- 23/12/2026 · WB-005 · 07–09 · Thống kê tùy chọn 507 byte gzip và rà nội dung theo lô. Trình duyệt không gửi lúc mở trang, giả lập bấm điện thoại nhận HTTP 200. Đã mở các màn hình quản trị và lint PHP.

- 23/12/2026 · WB-005 · 04–05 · Dùng wp_update_post cho cập nhật một phần. Đã xác minh ICP-750 giữ trạng thái, nội dung, ngày, slug và trích dẫn. Xuất rồi đọc lại cả hai ngôn ngữ bằng XLSX và CSV.

- 24/12/2026 · WB-005 · 14–15 · Giảm dịch bố cục bằng font hệ thống trên di động và banner nhỏ. Giữ nguyên tên pháp nhân bản KO, ẩn nút nổi khi thấy form. Lint, nâng cấp ZIP, thử form bị thiếu tên và hai lần gửi cô lập đạt.

- 24/12/2026 · WB-005 · 10 · Hướng dẫn 24 thao tác, 8 ảnh nội bộ đã che tài khoản. Kiểm tra bản in PDF 8 trang và bố cục từng trang. Tài liệu nằm ngoài frontend.

- 24/12/2026 · WB-005 · 06–16 · Ghi cách cấu hình và vận hành, nâng cấp và hoàn tác. Đã thử đổi màu, thay và phục hồi QR, kiểm tra CF7 vắng mặt và bộ đếm khi tắt.

- 24/12/2026 · WB-005 · 16 · Đóng gói và kiểm tra bản sạch cùng bản nâng cấp. Phát hiện và sửa hằng phiên bản Core 2.2.0 còn sót. Kiểm tra 18 nhóm, JSON, XLSX, CSV, có và thiếu CF7 đạt.

- 24/12/2026 · WB-005 · 01–16 · 192 lượt so sánh Chrome, 81 tổ hợp responsive. Lighthouse trang chủ 93 mobile và 99 desktop. LCP mobile 2.649 ms còn vượt mục tiêu. Xác minh phân loại click PDF và catalogue trên local.

- 27/12/2026 · WB-006 · Đối chiếu tám trang, đo DF-1800 ở 100%, chuẩn bị 23 trường hợp local. PHP lint đạt.

- 27/12/2026 · WB-006 · Tách single-wb_device.php, xử lý ACF và legacy, điều hướng, tài liệu và bảng. 23 ca local qua 14 độ rộng, Enter đổi ảnh, PDF 200, video dừng chờ bấm phát, sản phẩm khóa không lộ catalogue.

- 27/12/2026 · WB-006 · Đưa CTA lên trước đoạn trích trên di động, chuẩn hóa cấp tiêu đề và giảm một request CSS. ZIP cuối đạt 23 ca Playwright, kiểm tra giá trị 0, H1 và không khôi phục dữ liệu đã xóa.

- 27/12/2026 · WB-006 · Cài ZIP sạch với Core 2.3, nhập hai lượt, 19 cặp nội dung và 6 cặp nhóm. Nâng từ 2.3 giữ nguyên mã kiểm tra dữ liệu.

- 27/12/2026 · WB-006 · Rà 19 URL công khai, 756 phép đo bố cục local, xem ảnh trước và sau. Lighthouse 99 desktop, 94 mobile. LCP mobile 2503 ms cần đo lại trên staging.

- 27/12/2026 · WB-007A · Xác nhận mốc Git và truy vấn danh sách, kiểm tra trang công khai và nháp nhân bản trong mã. Lint PHP đạt.

- 27/12/2026 · WB-007A · 01 · Hai SVG nội bộ, 5 tùy chọn Topbar và tương thích JSON cũ. Chrome 9 tuyến × 13 chiều rộng, liên kết dịch 200 kể cả nhóm lọc. PHP và JS hợp lệ.

- 27/12/2026 · WB-007A · Sắp xếp bằng kéo thả, nút và số vị trí. Đã đối chiếu hai trang, lọc XRF, khôi phục, nháp, đồng bộ và lưu 500 sản phẩm trên SQLite.

- 27/12/2026 · WB-007A · Cài sạch, nhập hai lượt và nâng cấp ZIP đạt. Kiểm tra 13 chiều rộng, 9 tuyến, 4 trang Lighthouse và bộ kiểm tra thứ tự CLI.

- 27/12/2026 · WB-007A · Đối chiếu hướng dẫn cờ, đồng bộ, nâng cấp và khôi phục với màn hình và hai ZIP đã thử.

- 27/12/2026 · WB-007A · Đóng gói hai ZIP cài đặt, mã nguồn, tài liệu và 15 ảnh. Đã kiểm tra SVG, tên thư mục và SHA-256 của 24 tệp.

- 27/12/2026 · WB-008 · Kiểm tra Gutenberg trên WordPress 7.2 với bảng mẫu. Xác định nguyên nhân mất chú thích và lặp mô tả.

- 27/12/2026 · WB-008 · Xác nhận câu CO/CQ VI và KO, mặc định ẩn dòng model. Đạt 19 nhóm ACF, kiểm tra danh mục, model và thẻ sản phẩm.

- 27/12/2026 · WB-008 · Thử lưu CO/CQ riêng, giá trị 0, nháp nhân bản, tách mô tả VI và KO và kiểm tra JSON thiếu trường mới.

- 27/12/2026 · WB-008 · Thử Gutenberg lưu nháp, xuất bản và cập nhật lại. Đối chiếu 11 hàng 24 ô, XLSX, JSON, TSV nhiều dòng, hủy, xem trước, chèn và cảnh báo dung lượng.

- 27/12/2026 · WB-008 · Kiểm tra 17 tuyến ở 15 chiều rộng. Đối chiếu ô, nội dung, ảnh gallery và vùng cuộn. Không ghi nhận tràn ngang trang.

- 27/12/2026 · WB-008 · Ghi kết quả kiểm thử 25 ca, TinyMCE trực quan, 7 trang hiệu năng, 20 ảnh và PDF 6 trang đã mở kiểm tra.

- 27/12/2026 · WB-008 · Nâng cấp từ 2.5 bằng hai ZIP cuối, giữ nguyên mã kiểm tra nội dung, thứ tự, ngày và cấu hình. Kiểm tra SHA-256 cho 31 tệp.

- 29/12/2026 · WB-008-FIX01 · Core 2.6.1 thêm Hiện bảng thông số kỹ thuật. Đã lưu, tải lại và khôi phục JSON cả 0 và 1. Bản 2.6.0 thiếu khóa mới vẫn đọc được.

- 29/12/2026 · WB-008-FIX01 · Spectrum 2.6.1 bỏ qua specs khi tắt, giữ bảng trong nội dung và CTA. Đối chiếu VI và KO, 9 kích thước, thử cả khi thiếu schema.

- 29/12/2026 · WB-008-FIX01 · Kiểm tra giá trị chưa lưu, false, true, số và chuỗi 0/1. Thử nháp nhân bản, XLSX, lưu bảng gộp trong Gutenberg và nâng cấp ZIP từ 2.6.0.

- 29/12/2026 · WB-008-FIX01 · Ghi hướng dẫn bật tắt, nâng cấp và hoàn tác, kết quả 16 ca, hiệu năng và ảnh quản trị thật. Không thay production.

- 29/12/2026 · WB-008-FIX01 · Xác minh 2 ZIP cài đặt, ZIP mã nguồn, 9 ảnh, 2 tài liệu và SHA-256. Giữ thư mục webbu-core và webbu-spectrum.
