# Bổ sung 2.2.0

Giữ 14 nhóm, dùng nguyên key field_wbc_root_blocks và layout_wbc_* trên hai Page đã liên kết. Bảng 2.1 bên dưới là hồ sơ cũ. Cấu hình mới thay phần selected của tin và bỏ điều khiển ảnh chung không dùng của groups, products, news. Không xóa meta ảnh cũ khi nâng cấp.

| Nơi lưu | Trường | Quy tắc |
|---|---|---|
|Term wb_product_category|wbc_short_label, wbc_show_label, wbc_display_title, wbc_short_description|Theo ID term, độc lập VI/KO. Chỉ dự phòng nhãn mẫu nếu chưa từng lưu|
|Term|wbc_picture, wbc_banner, wbc_sort, wbc_visible|Tái sử dụng key cũ, visible chỉ cho nhóm tự động|
|groups|enabled, title, body, selection_mode, show_labels, show_descriptions, show_empty_categories, desktop_columns|Bật, tiêu đề, mô tả dùng trường có sẵn|
|groups.cards|category, enabled, short_label, display_title, short_description, image, label_mode|Repeater, taxonomy chọn ID đơn. Không gán term cho Page|
|products|selection_mode, selected, count, fill|Relationship ID wb_device, sắp theo lựa chọn nếu thủ công|
|news|featured_news, secondary_mode, secondary_news, secondary_count, fill|Post Object ID và Relationship ID wb_news. selected được giữ cho 2.1, ẩn trong trình sửa|
|news|show_date, show_topic, show_excerpt, view_all_label|Thiết lập riêng của trang|

Key trường con là field_wbc_block_ + tên layout + dấu gạch dưới + tên trường. Trường trong repeater thêm cards_ trước tên. Bố cục copy_once khi tạo bản dịch, chỉnh từng trang sau đó. Không bật đồng bộ toàn bộ custom fields. Lựa chọn sai ngôn ngữ không được hiển thị. Giữ sync model, hãng, gallery như bản 2.1.

# Ma trận ACF và Polylang 2.1.0

Các key con dùng đường dẫn logic. Với Options, chế độ dịch Polylang trong định nghĩa không quyết định lưu trữ. Các trường dùng chung có một giá trị, trường dịch có hai tên riêng. Bài dịch sẵn không bị thay bằng bản sao mới. Giá trị kỹ thuật và tên dòng độc lập, không ghép theo chỉ số.

|Trường|Loại|Nơi lưu|Chế độ khai báo|Thao tác|Dự phòng|Kiểm tra|
|---|---|---|---|---|---|---|
|wbc_name|text|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Đã thử ghi|
|wbc_short_name|text|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_brand|image|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_company|image|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_brand_dark|image|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_company_dark|image|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_height|number|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_mobile_height|number|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_gap|number|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_slides|repeater|front_page|copy_once|Sao chép ban đầu, sửa riêng|Bố cục v2|Chưa thử ghi riêng|
|wbc_slides.name|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.enabled|true_false|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.desktop|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.mobile|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.alt|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.primary|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.url|url|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.secondary|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.link|url|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.align|select|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.color|color_picker|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_slides.overlay|range|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks|flexible_content|front_page|copy_once|Sao chép ban đầu, sửa riêng|Bố cục v2|Đã thử ghi|
|wbc_blocks.hero.name|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.hero.enabled|true_false|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.hero.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.hero.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.hero.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.groups.name|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.groups.enabled|true_false|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Đã thử ghi|
|wbc_blocks.groups.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.groups.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.groups.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.products.name|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.products.enabled|true_false|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.products.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.products.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.products.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.products.selected|relationship|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.about.name|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.about.enabled|true_false|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.about.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.about.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.about.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.stats.name|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.stats.enabled|true_false|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.stats.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.stats.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.stats.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.stats.items|repeater|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.stats.items.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.stats.items.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.stats.items.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.solutions.name|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.solutions.enabled|true_false|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.solutions.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.solutions.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.solutions.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.solutions.items|repeater|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.solutions.items.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.solutions.items.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.solutions.items.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.service.name|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.service.enabled|true_false|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.service.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.service.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.service.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.service.items|repeater|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.service.items.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.service.items.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.service.items.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.video.name|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.video.enabled|true_false|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.video.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.video.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.video.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.video.movie|file|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.video.youtube|url|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.news.name|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.news.enabled|true_false|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.news.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.news.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.news.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.news.selected|relationship|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.contact.name|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.contact.enabled|true_false|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.contact.title|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.contact.body|textarea|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.contact.image|image|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.contact.button|text|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_blocks.contact.link|url|front_page|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_model|text|wb_device|sync|Đồng bộ|Meta v2 khi phù hợp|Đã thử ghi|
|wbc_maker|text|wb_device|sync|Đồng bộ|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_origin|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_summary|textarea|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Đã thử ghi|
|wbc_featured|true_false|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_priority|number|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_gallery|gallery|wb_device|sync|Đồng bộ|Meta v2 khi phù hợp|Đã thử ghi|
|wbc_clip|file|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Meta v2 khi phù hợp|Chưa thử ghi riêng|
|wbc_video_url|url|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_cover|image|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_features|repeater|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Meta v2 khi phù hợp|Chưa thử ghi riêng|
|wbc_features.title|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_features.body|textarea|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_features.image|image|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_uses|repeater|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Meta v2 khi phù hợp|Chưa thử ghi riêng|
|wbc_uses.title|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_uses.body|textarea|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_uses.image|image|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_specs|repeater|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Meta v2 khi phù hợp|Đã thử ghi|
|wbc_specs.code|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Đã thử ghi|
|wbc_specs.section|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_specs.label|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Đã thử ghi|
|wbc_specs.value|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Đã thử ghi|
|wbc_specs.unit|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_specs.note|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_documents|repeater|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Meta v2 khi phù hợp|Chưa thử ghi riêng|
|wbc_documents.title|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_documents.kind|select|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_documents.pdf|file|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_documents.url|url|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_documents.language|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_documents.body|text|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_related|relationship|wb_device|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_picture|image|wb_product_category|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_banner|image|wb_product_category|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_sort|number|wb_product_category|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_visible|true_false|wb_product_category|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_lead|textarea|wb_news|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_topic|text|wb_news|copy_once|Sao chép ban đầu, sửa riêng|Ẩn hoặc để trống|Chưa thử ghi riêng|
|wbc_phone|text|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_zalo|text|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_email|email|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_map|url|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_vi|text|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_ko|text|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_hours_vi|text|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_hours_ko|text|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_no_phone|true_false|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_no_email|true_false|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_no_zalo|true_false|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_no_up|true_false|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_facebook|url|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_linkedin|url|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_intro_vi|textarea|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Đã thử ghi|
|wbc_intro_ko|textarea|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Đã thử ghi|
|wbc_movie|file|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_poster|image|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_youtube|url|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
|wbc_hide_demo|true_false|wbc_global|copy_once|Chung hoặc tách theo hậu tố VI/KO|Theme mod v2 hoặc trống|Chưa thử ghi riêng|
