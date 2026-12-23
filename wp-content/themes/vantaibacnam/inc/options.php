<?php
/**
 * Nội dung chỉnh được trong Giao diện → Tùy biến → Vận Tải Bắc Nam.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Khai báo mọi trường: section => [ tiêu đề, trường => [ nhãn, kiểu, mặc định ] ].
 * Kiểu "lines": mỗi dòng một mục, các cột cách nhau bằng dấu |.
 */
function vbn_sections() {
	return array(
		'contact' => array(
			'Thông tin liên hệ',
			array(
				'phone'     => array( 'Hotline', 'text', '0946 602 838' ),
				'zalo'      => array( 'Zalo: số điện thoại hoặc link zalo.me (để trống = dùng số hotline)', 'text', '' ),
				'show_float' => array( 'Hiện nút nổi Zalo và hotline', 'checkbox', '1' ),
				'email'     => array( 'Email', 'email', 'lienhe@vantaibacnam.net' ),
				'address'   => array( 'Địa chỉ', 'text', 'Khu phố Trung Lương, phường Trung An, tỉnh Đồng Tháp' ),
				'city'      => array( 'Tỉnh/Thành phố (dùng cho schema)', 'text', 'Đồng Tháp' ),
				'areas'     => array( 'Khu vực hoạt động', 'text', 'Hà Nội – Đà Nẵng – TP. Hồ Chí Minh' ),
				'hours'     => array( 'Giờ làm việc', 'text', 'Thứ 2 - Thứ 7: 7:30 - 18:00, Chủ nhật nghỉ' ),
				'facebook'  => array( 'Link Facebook', 'url', '' ),
				'x'         => array( 'Link X (Twitter)', 'url', '' ),
				'pinterest' => array( 'Link Pinterest', 'url', '' ),
				'instagram' => array( 'Link Instagram', 'url', '' ),
			),
		),
		'hero'    => array(
			'Trang chủ: Banner',
			array(
				'hero_title'     => array( 'Tiêu đề (mỗi dòng một hàng)', 'textarea', "Vận chuyển hàng\nBắc Nam – chành xe\nSài Gòn – Hà Nội" ),
				'hero_desc'      => array( 'Mô tả', 'textarea', 'Vận Tải Bắc Nam là chành xe vận chuyển hàng Bắc Nam và hàng liên tỉnh: nhận gửi hàng ghép, hàng lẻ và cho thuê xe tải nguyên chuyến tuyến Sài Gòn – Đà Nẵng – Hà Nội, có hợp đồng và hóa đơn VAT.' ),
				'hero_hotline'   => array( 'Nhãn hotline', 'text', 'Hotline báo giá 24/7' ),
				'hero_since'     => array( 'Năm bắt đầu hoạt động (để trống = ẩn)', 'text', '2026' ),
				'hero_warehouse' => array( 'Dòng kho bãi', 'text', 'Kho bãi tại TP.HCM, Đà Nẵng, Hà Nội' ),
				'hero_badge'     => array( 'Nhãn trên ảnh', 'text', 'Giao hàng an toàn' ),
				'hero_image'     => array( 'Ảnh banner (nên dùng PNG nền trong)', 'image', '' ),
			),
		),
		'price'   => array(
			'Bảng giá cước',
			array(
				'price_title' => array( 'Tiêu đề', 'text', 'Bảng giá cước vận tải Bắc Nam 2026' ),
				'price_lead'  => array( 'Đoạn mở đầu', 'textarea', 'Giá cước gửi hàng Bắc Nam được tính theo kg/tấn với hàng nặng và theo khối (m³) với hàng nhẹ cồng kềnh. Bảng dưới đây là các tuyến chành xe chính và thời gian vận chuyển dự kiến bằng đường bộ.' ),
				'price_rows'  => array(
					'Các tuyến, mỗi dòng: Tuyến | đ/kg | đ/khối | Thời gian',
					'lines',
					"Sài Gòn (TP.HCM) – Hà Nội | 1.800 – 2.300 | 350.000 – 400.000 | 2 – 3 ngày\nHà Nội – Sài Gòn (TP.HCM) | 1.100 – 1.200 | 250.000 – 300.000 | 2 – 3 ngày\nBình Dương – Hà Nội | 1.800 – 2.300 | Liên hệ | 2 – 3 ngày\nSài Gòn – Hải Dương, Hưng Yên | 1.800 – 2.300 | 350.000 – 400.000 | Liên hệ\nSài Gòn – Hải Phòng, Bắc Ninh | 2.000 – 2.300 | 400.000 – 450.000 | 3 – 4 ngày\nSài Gòn – Bắc Giang, Thái Nguyên, Vĩnh Phúc, Ninh Bình | 2.000 – 2.300 | 400.000 – 450.000 | Liên hệ\nHải Phòng, Bắc Ninh, Bắc Giang, Thái Nguyên, Vĩnh Phúc – Sài Gòn | 1.200 – 1.300 | 280.000 – 320.000 | Liên hệ\nTP.HCM – Đà Nẵng | Liên hệ | Liên hệ | 1 – 2 ngày\nHà Nội – Đà Nẵng | Liên hệ | Liên hệ | 1 – 2 ngày\nSài Gòn – Nghệ An | Liên hệ | Liên hệ | 2 – 3 ngày",
				),
				'price_note'  => array( 'Ghi chú', 'textarea', '* Giá theo kg áp dụng cho lô hàng từ 500 kg đến 7 tấn: mức thấp cho lô từ 2,6 tấn, mức cao cho lô đến 2,5 tấn. Giá theo khối: mức thấp cho lô từ 11 khối, mức cao cho lô 1 – 10 khối. Đây là giá tham khảo, giá chính xác theo báo giá từng lô hàng. Thuê xe tải nguyên chuyến (5 tấn, 8 tấn, 15 tấn, đầu kéo container) báo giá theo chuyến. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa.' ),
			),
		),
		'about'   => array(
			'Giới thiệu & số liệu',
			array(
				'about_title'    => array( 'Tiêu đề (mỗi dòng một hàng)', 'textarea', "Công ty vận tải\nBắc Nam uy tín,\nminh bạch" ),
				'about_desc'     => array( 'Mô tả', 'textarea', 'Vận Tải Bắc Nam là nhà xe vận chuyển hàng Bắc Nam với đội xe tải từ 1 đến 30 tấn, kho bãi tại TP.HCM, Đà Nẵng và Hà Nội. Mọi đơn hàng đều có hợp đồng, hóa đơn VAT và chính sách bồi thường rõ ràng, theo dõi hành trình bằng GPS.' ),
				'about_boxes'    => array( '3 ô dưới phần giới thiệu, mỗi dòng một ô', 'lines', "Thuê xe tải nguyên chuyến\nGửi hàng ghép hàng lẻ Bắc Nam\nVận chuyển hàng đông lạnh" ),
				'stat_staff'     => array( 'Số nhân sự', 'number', '25' ),
				'stat_years'     => array( 'Số năm kinh nghiệm (để trống = ẩn)', 'number', '' ),
				'stat_trips'     => array( 'Số chuyến hoàn thành (nghìn; để trống = hiện số kho bãi)', 'number', '' ),
				'stat_customers' => array( 'Số khách hàng (nghìn; để trống = hiện cam kết hợp đồng, VAT)', 'number', '' ),
			),
		),
		'why'     => array(
			'Vì sao chọn & quy trình',
			array(
				'why_title'     => array( 'Tiêu đề "Vì sao chọn"', 'textarea', "Vì sao chọn chành xe\nVận Tải Bắc Nam?" ),
				'why_subtitle'  => array( 'Dòng cam kết', 'textarea', "Cam kết rõ ràng,\nhàng hóa an toàn" ),
				'why_items'     => array(
					'3 lý do, mỗi dòng: Tiêu đề | Mô tả',
					'lines',
					"Kho bãi tại TP.HCM, Đà Nẵng, Hà Nội | Nhận và trả hàng tại kho ở cả ba miền, hỗ trợ lấy hàng tận nơi và giao tận cửa trên toàn tuyến Bắc Nam.\nHợp đồng & hóa đơn VAT minh bạch | Ký hợp đồng vận chuyển hoặc hợp đồng nguyên tắc, xuất hóa đơn VAT đầy đủ cho khách hàng doanh nghiệp.\nBảo hiểm, bồi thường hàng hóa | Hàng hóa được mua bảo hiểm theo yêu cầu; mức bồi thường khi mất mát, hư hỏng được ghi rõ trong hợp đồng.",
				),
				'process_title' => array( 'Tiêu đề quy trình', 'textarea', "Quy trình gửi hàng\nBắc Nam 3 bước" ),
				'process_items' => array(
					'3 bước, mỗi dòng: Tiêu đề | Mô tả',
					'lines',
					"1. Nhận hàng | Báo giá theo kg hoặc khối, ký hợp đồng, lấy hàng tận nơi hoặc nhận tại kho TP.HCM, Đà Nẵng, Hà Nội.\n2. Vận chuyển | Hàng được đóng gói, bọc lót, xếp lên xe tải hoặc toa tàu và theo dõi hành trình bằng GPS trên toàn tuyến.\n3. Giao hàng | Giao hàng tận nơi, đối soát chứng từ và xuất hóa đơn VAT. Bồi thường theo hợp đồng nếu có sự cố.",
				),
				'marquee'       => array( 'Dòng chữ chạy, mỗi dòng một cụm', 'lines', "VẬN TẢI BẮC NAM\nCHÀNH XE BẮC NAM\nGỬI HÀNG SÀI GÒN HÀ NỘI\nHÀNG GHÉP – HÀNG LẺ\nKHO BÃI" ),
				'show_brands'   => array( 'Hiện dải logo đối tác (đang là logo mẫu)', 'checkbox', '' ),
			),
		),
		'faq'     => array(
			'Câu hỏi thường gặp',
			array(
				'faq_title' => array( 'Tiêu đề', 'text', 'Câu hỏi thường gặp khi gửi hàng Bắc Nam' ),
				'faq_items' => array(
					'Mỗi dòng: Câu hỏi | Trả lời | đường dẫn xem thêm | tên link (2 cột cuối có thể bỏ). Gõ {hotline} để chèn số hotline',
					'lines',
					"Cước gửi hàng Sài Gòn – Hà Nội bao nhiêu tiền 1 kg, 1 khối? | Cước tham khảo của Vận Tải Bắc Nam tuyến Sài Gòn – Hà Nội là 1.800 – 2.300 đ/kg hoặc 350.000 – 400.000 đ/m³; chiều Hà Nội – Sài Gòn là 1.100 – 1.200 đ/kg hoặc 250.000 – 300.000 đ/m³. Giá theo kg áp dụng cho lô hàng từ 500 kg đến 7 tấn và chưa gồm VAT, phí bốc xếp, bảo hiểm hàng hóa. Gọi {hotline} để nhận giá chính xác cho lô hàng của bạn. | /#bang-gia | Bảng giá cước các tuyến\nGửi hàng từ Sài Gòn ra Hà Nội mất bao lâu? | Gửi hàng từ Sài Gòn (TP.HCM) ra Hà Nội bằng đường bộ thường mất khoảng 2–3 ngày, bằng đường sắt khoảng 3–4 ngày. Thời gian thực tế phụ thuộc hình thức gửi (ghép hay nguyên chuyến), loại hàng và lịch xuất xe. Vận Tải Bắc Nam báo trước thời gian giao dự kiến khi nhận hàng. | /tuyen-van-chuyen/chanh-xe-sai-gon-ha-noi/ | Chành xe Sài Gòn – Hà Nội\nCước vận chuyển Bắc Nam tính theo kg hay theo khối (m³)? | Hàng nặng, nhỏ gọn được tính cước theo kg hoặc tấn; hàng nhẹ nhưng cồng kềnh (thùng xốp, bông cách nhiệt, nội thất…) được tính theo khối (m³). Nhà xe so sánh trọng lượng thực và trọng lượng quy đổi theo thể tích, sau đó áp dụng cách tính phù hợp. Liên hệ hotline để được báo giá chính xác. | /cach-tinh-trong-luong-va-the-tich-hang-hoa/ | Cách tính trọng lượng và thể tích hàng\nNên gửi hàng ghép hay thuê xe tải nguyên chuyến Bắc Nam? | Nếu hàng chưa đủ một xe (vài trăm kg đến vài tấn), gửi hàng ghép giúp tiết kiệm chi phí. Nếu hàng đủ tải, cần giao gấp, hàng giá trị cao hoặc cần giao thẳng tới kho, nên thuê xe tải nguyên chuyến (xe 5 tấn, 8 tấn, 15 tấn hoặc đầu kéo container). | /dich-vu/thue-xe-tai-nguyen-chuyen-bac-nam/ | Thuê xe tải nguyên chuyến\nVận Tải Bắc Nam nhận hàng và giao hàng ở đâu? | Vận Tải Bắc Nam có kho bãi tại TP.HCM, Đà Nẵng và Hà Nội. Bạn có thể mang hàng đến kho hoặc yêu cầu lấy hàng tận nơi, và nhận hàng tại kho hoặc được giao đến địa chỉ người nhận. Phí bốc xếp và trung chuyển được thể hiện trong báo giá. | /lien-he/ | Liên hệ Vận Tải Bắc Nam\nGửi hàng Bắc Nam cần những giấy tờ gì? | Người gửi cần cung cấp thông tin liên hệ, giấy tờ tùy thân và chứng từ chứng minh nguồn gốc hàng hóa như hóa đơn, phiếu xuất kho hoặc hợp đồng mua bán. Với hàng số lượng lớn của doanh nghiệp, nên có hóa đơn GTGT đi kèm để tránh bị xử phạt khi lưu thông trên đường. | /thu-tuc-gui-hang-bac-nam-can-giay-to-gi/ | Giấy tờ cần có khi gửi hàng\nVận Tải Bắc Nam có ký hợp đồng và xuất hóa đơn VAT không? | Có. Vận Tải Bắc Nam ký hợp đồng vận chuyển hoặc hợp đồng nguyên tắc với khách hàng doanh nghiệp, xuất hóa đơn VAT đầy đủ và ghi rõ trách nhiệm bồi thường nếu hàng hóa bị mất mát, hư hỏng trong quá trình vận chuyển. | /dieu-khoan-dich-vu/ | Điều khoản dịch vụ\nGửi xe máy Bắc Nam cần chuẩn bị gì? | Khi gửi xe máy Bắc Nam, bạn nên xả bớt xăng, tháo gương và phụ kiện dễ gãy, chuẩn bị giấy đăng ký xe và giấy tờ tùy thân. Xe được bọc lót bằng mút xốp, màng PE và cố định chắc chắn trên xe tải để tránh trầy xước trong suốt hành trình. | /dich-vu/van-chuyen-xe-may-o-to-bac-nam/ | Vận chuyển xe máy, ô tô\nLàm sao để nhận báo giá vận chuyển nhanh? | Gọi {hotline} hoặc gửi biểu mẫu trên trang Liên hệ, kèm loại hàng, trọng lượng hoặc kích thước, điểm nhận, điểm giao và thời gian cần hàng đến nơi. Với máy móc hoặc hàng quá khổ, nên gửi thêm hình ảnh thực tế để Vận Tải Bắc Nam chọn xe và báo giá đúng. | /lien-he/ | Gửi yêu cầu báo giá",
				),
			),
		),
		'footer'  => array(
			'Chân trang & SEO',
			array(
				'footer_cta'      => array( 'Lời kêu gọi (mỗi dòng một hàng)', 'textarea', "Cần gửi hàng Bắc Nam?\nGọi ngay để nhận báo giá\nnhanh và tốt nhất" ),
				'footer_desc'     => array( 'Mô tả chân trang', 'textarea', 'Vận Tải Bắc Nam – dịch vụ vận chuyển hàng hóa tuyến Bắc Nam uy tín, nhanh chóng, giá cạnh tranh.' ),
				'seo_title'       => array( 'Title trang chủ', 'text', 'Vận Tải Bắc Nam – Vận Chuyển Hàng Bắc Nam, Chành Xe Giá Rẻ' ),
				'seo_description' => array( 'Meta description trang chủ', 'textarea', 'Vận chuyển hàng Bắc Nam giá rẻ: gửi hàng ghép, hàng lẻ, thuê xe nguyên chuyến Sài Gòn – Đà Nẵng – Hà Nội. Có hợp đồng, hóa đơn VAT. Báo giá ngay.' ),
				'seo_pages'       => array(
					'SEO trang con, mỗi dòng: đường dẫn | tiêu đề H1 | title | meta description (ô trống = tự động)',
					'lines',
					"dich-vu/van-chuyen-hang-lien-tinh |  | Vận Chuyển Hàng Liên Tỉnh Bắc – Trung – Nam Giá Rẻ | \ndich-vu/van-chuyen-hang-noi-dia |  | Vận Chuyển Hàng Nội Địa Bắc Nam: Xe Tải, Container | \ndich-vu/van-chuyen-hang-duong-bo |  | Vận Chuyển Hàng Đi Đường Bộ Bắc Nam – Giao Tận Nơi | \ntuyen-van-chuyen/van-chuyen-hang-di-ha-noi |  | Vận Chuyển Hàng Đi Hà Nội Giá Rẻ, Giao Tận Nơi | \ngioi-thieu | Giới thiệu Vận Tải Bắc Nam | Giới Thiệu Công Ty Vận Tải Bắc Nam – Kho Bãi 3 Miền | Vận Tải Bắc Nam có đội xe tải từ 1 đến 30 tấn, kho bãi tại TP.HCM, Đà Nẵng, Hà Nội. Đơn hàng có hợp đồng, hóa đơn VAT, theo dõi GPS.\ndich-vu | Dịch vụ vận tải Bắc Nam | Dịch Vụ Vận Tải Bắc Nam: Hàng Ghép, Nguyên Chuyến | Các dịch vụ vận tải Bắc Nam: gửi hàng ghép, hàng lẻ, thuê xe tải nguyên chuyến, gửi xe máy, ô tô, đường sắt, chuyển nhà trọn gói. Xem chi tiết.\ntuyen-van-chuyen | Các tuyến vận tải Bắc Nam | Tuyến Vận Tải Bắc Nam: Sài Gòn – Đà Nẵng – Hà Nội | Các tuyến chành xe Bắc Nam: Sài Gòn – Hà Nội 2–3 ngày, Hà Nội – TP.HCM 2–3 ngày, TP.HCM – Đà Nẵng 1–2 ngày. Nhận hàng tại kho hoặc tận nơi.\ntin-tuc | Cẩm nang vận tải Bắc Nam | Cẩm Nang Vận Tải Bắc Nam: Cước, Thủ Tục, Thời Gian | Hướng dẫn gửi hàng Bắc Nam: cách tính cước theo kg và khối, giấy tờ cần có, thời gian vận chuyển, so sánh đường bộ với đường sắt.\ndoi-ngu | Đội ngũ Vận Tải Bắc Nam | Đội Ngũ Điều Phối Vận Tải Bắc Nam | Đội ngũ Vận Tải Bắc Nam điều phối xe, theo dõi hành trình và hỗ trợ khách gửi hàng trên các tuyến Bắc – Trung – Nam. Gọi hotline để được tư vấn.\nlien-he | Liên hệ Vận Tải Bắc Nam | Liên Hệ Vận Tải Bắc Nam – Nhận Báo Giá Gửi Hàng | Liên hệ Vận Tải Bắc Nam để nhận báo giá gửi hàng tuyến Sài Gòn – Đà Nẵng – Hà Nội. Gọi hotline hoặc gửi thông tin hàng hóa qua biểu mẫu.\ndich-vu/gui-hang-ghep-hang-le-bac-nam | | Gửi Hàng Ghép, Hàng Lẻ Bắc Nam – Cước Theo Kg, Khối | Gửi hàng ghép, hàng lẻ Bắc Nam: chỉ trả cước cho phần hàng của bạn, tính theo kg hoặc khối. Sài Gòn – Hà Nội dự kiến 2–3 ngày, lấy hàng tận nơi.\ndich-vu/thue-xe-tai-nguyen-chuyen-bac-nam | Thuê xe tải nguyên chuyến Bắc Nam | Thuê Xe Tải Nguyên Chuyến Bắc Nam 5, 8, 15 Tấn | Thuê xe tải Bắc Nam nguyên chuyến: xe 5 tấn, 8 tấn, 15 tấn, đầu kéo container. Đi thẳng, không ghép hàng, phù hợp hàng gấp và hàng giá trị cao.\ndich-vu/van-chuyen-xe-may-o-to-bac-nam | Vận chuyển xe máy, ô tô Bắc Nam | Vận Chuyển Xe Máy, Ô Tô Bắc Nam – Giao Tận Nơi | Gửi xe máy, ô tô Bắc Nam: bọc lót chống trầy xước, chở bằng xe tải hoặc xe lồng. Xem giấy tờ cần chuẩn bị, nhận xe tại kho hoặc giao tận nơi.\ndich-vu/van-chuyen-hang-bac-nam-bang-duong-sat | Vận chuyển hàng Bắc Nam bằng đường sắt | Vận Chuyển Hàng Bắc Nam Bằng Đường Sắt 3–4 Ngày | Vận chuyển hàng hóa Bắc Nam bằng đường sắt cho hàng nặng, số lượng lớn. Sài Gòn – Hà Nội khoảng 3–4 ngày, có xe trung chuyển giao nhận tận nơi.\ndich-vu/van-chuyen-may-moc-hang-qua-kho | Vận chuyển máy móc, hàng quá khổ Bắc Nam | Vận Chuyển Máy Móc, Hàng Quá Khổ Bắc Nam | Vận chuyển máy móc thiết bị, hàng quá khổ quá tải tuyến Bắc Nam: khảo sát kích thước, chọn xe và phương án chằng buộc, báo giá theo chuyến.\ndich-vu/chuyen-nha-tron-goi-bac-nam | | Chuyển Nhà Trọn Gói Bắc Nam, Chuyển Văn Phòng | Chuyển nhà trọn gói Bắc Nam: khảo sát, đóng gói, bọc lót đồ dễ vỡ, vận chuyển bằng xe tải kín, bốc dỡ và sắp xếp tại nơi ở hoặc văn phòng mới.\ndich-vu/van-chuyen-hang-dong-lanh-bac-nam | Vận chuyển hàng đông lạnh Bắc Nam | Vận Chuyển Hàng Đông Lạnh Bắc Nam Bằng Xe Lạnh | Vận chuyển hàng đông lạnh Bắc Nam: thủy hải sản, thịt, thực phẩm cần giữ mát. Trao đổi nhiệt độ, đóng gói và lịch xe trước khi nhận hàng.\ndich-vu/van-chuyen-container-bac-nam | Vận chuyển container Bắc Nam | Vận Chuyển Container Bắc Nam Bằng Đầu Kéo | Vận chuyển container Bắc Nam bằng đầu kéo cho hàng số lượng lớn, hàng đóng kiện, hàng doanh nghiệp. Giao nhận tại kho, báo giá theo chuyến.\ndich-vu/van-chuyen-hang-doanh-nghiep-bac-nam | Vận chuyển hàng cho doanh nghiệp | Vận Chuyển Hàng Doanh Nghiệp Bắc Nam, Có Hóa Đơn VAT | Vận chuyển hàng doanh nghiệp Bắc Nam theo hợp đồng nguyên tắc: xưởng sản xuất, nhà phân phối gửi định kỳ, có hóa đơn VAT và biên bản giao nhận.\ndich-vu/van-chuyen-vat-lieu-xay-dung-bac-nam | Vận chuyển vật liệu xây dựng | Vận Chuyển Vật Liệu Xây Dựng Bắc Nam Tới Công Trình | Vận chuyển vật liệu xây dựng Bắc Nam: sắt thép, gạch, đá, ống, thiết bị công trình. Chọn xe theo tải trọng, giao tới kho hoặc chân công trình.\ndich-vu/van-chuyen-nong-san-bac-nam | Vận chuyển nông sản Bắc Nam | Vận Chuyển Nông Sản, Trái Cây Bắc Nam Theo Mùa Vụ | Vận chuyển nông sản Bắc Nam: trái cây, rau củ, gạo, hàng khô. Chọn xe mui bạt, xe thùng hoặc xe lạnh theo độ tươi và thời gian bảo quản.\ndich-vu/luu-kho-trung-chuyen-hang-hoa | Lưu kho, trung chuyển hàng hóa | Lưu Kho Và Trung Chuyển Hàng Hóa TP.HCM, Đà Nẵng, Hà Nội | Lưu kho và trung chuyển hàng hóa tại TP.HCM, Đà Nẵng, Hà Nội: nhận hàng chờ gom chuyến, chờ người nhận, chia hàng đi nhiều điểm giao.\ntuyen-van-chuyen/chanh-xe-sai-gon-ha-noi | | Chành Xe Sài Gòn – Hà Nội: Xe Chạy Hằng Ngày | Chành xe Sài Gòn – Hà Nội xuất bến hằng ngày, đi 2–3 ngày. Nhận hàng ghép, hàng lẻ, nguyên chuyến; giao tận nơi Hà Nội và các tỉnh phía Bắc.\ntuyen-van-chuyen/gui-hang-ha-noi-tphcm | | Gửi Hàng Hà Nội – TP.HCM, Bình Dương, Đồng Nai | Gửi hàng từ Hà Nội vào TP.HCM, Bình Dương, Đồng Nai khoảng 2–3 ngày bằng xe tải. Có hợp đồng, hóa đơn VAT, theo dõi hành trình toàn tuyến.\ntuyen-van-chuyen/gui-hang-tphcm-di-da-nang | | Gửi Hàng TP.HCM Đi Đà Nẵng – Chành Xe 1–2 Ngày | Gửi hàng TP.HCM đi Đà Nẵng và miền Trung khoảng 1–2 ngày. Hàng lẻ tính theo kg hoặc khối, nguyên chuyến báo giá theo chuyến, giao tận nơi.",
				),
			),
		),
	);
}

/** Lấy giá trị một trường (đã lưu hoặc mặc định). */
function vbn_opt( $id ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array();
		foreach ( vbn_sections() as $section ) {
			foreach ( $section[1] as $key => $field ) {
				$defaults[ $key ] = $field[2];
			}
		}
	}
	return (string) get_theme_mod( 'vbn_' . $id, isset( $defaults[ $id ] ) ? $defaults[ $id ] : '' );
}

/** Tách trường nhiều dòng thành mảng, mỗi dòng đủ $cols cột. */
function vbn_lines( $id, $cols = 1 ) {
	$rows = array();
	foreach ( preg_split( '/\r\n|\r|\n/', vbn_opt( $id ) ) as $line ) {
		if ( '' === trim( $line ) ) {
			continue;
		}
		$rows[] = array_pad( array_map( 'trim', explode( '|', $line, $cols ) ), $cols, '' );
	}
	return $rows;
}

/** Câu hỏi thường gặp, dùng chung cho khối trang chủ và schema: [ hỏi, đáp, đường dẫn, tên link ]. */
function vbn_faqs() {
	$faqs = array();
	foreach ( vbn_lines( 'faq_items', 4 ) as $row ) {
		if ( '' === $row[1] ) {
			continue;
		}
		$row[1] = str_replace( '{hotline}', 'hotline ' . vbn_opt( 'phone' ), $row[1] );
		$faqs[] = $row;
	}
	return $faqs;
}

/** Trường nhiều dòng → HTML an toàn có <br>. */
function vbn_br( $text ) {
	// Giữ xuống dòng sau <br> để chữ hai dòng không dính nhau khi máy đọc nội dung (vd. "hàng<br>Bắc").
	return str_replace( array( "\r\n", "\n" ), "<br>\n", esc_html( trim( $text ) ) );
}

/** Link tel: từ số hiển thị. */
function vbn_tel() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', vbn_opt( 'phone' ) );
}

/** Link mở chat Zalo. */
function vbn_zalo() {
	$zalo = trim( vbn_opt( 'zalo' ) );
	if ( preg_match( '#^(https?://)?((www\.|chat\.)?zalo\.me/.+)$#i', $zalo, $match ) ) {
		return 'https://' . $match[2];
	}
	return 'https://zalo.me/' . preg_replace( '/\D/', '', $zalo ? $zalo : vbn_opt( 'phone' ) );
}

function vbn_sanitize_checkbox( $value ) {
	return $value ? '1' : '';
}

add_action( 'customize_register', 'vbn_customize_register' );
function vbn_customize_register( $wp_customize ) {
	$sanitizers = array(
		'text'     => 'sanitize_text_field',
		'email'    => 'sanitize_email',
		'url'      => 'esc_url_raw',
		'image'    => 'esc_url_raw',
		'number'   => 'absint',
		'checkbox' => 'vbn_sanitize_checkbox',
		'textarea' => 'sanitize_textarea_field',
		'lines'    => 'sanitize_textarea_field',
	);

	$wp_customize->add_panel(
		'vbn',
		array(
			'title'    => 'Vận Tải Bắc Nam',
			'priority' => 25,
		)
	);

	foreach ( vbn_sections() as $section_id => $section ) {
		$wp_customize->add_section(
			'vbn_' . $section_id,
			array(
				'title' => $section[0],
				'panel' => 'vbn',
			)
		);

		foreach ( $section[1] as $id => $field ) {
			$setting = 'vbn_' . $id;
			$control = array(
				'label'   => $field[0],
				'section' => 'vbn_' . $section_id,
			);
			$wp_customize->add_setting(
				$setting,
				array(
					'default'           => $field[2],
					'sanitize_callback' => $sanitizers[ $field[1] ],
				)
			);
			if ( 'image' === $field[1] ) {
				$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $setting, $control ) );
				continue;
			}
			$control['type'] = 'lines' === $field[1] ? 'textarea' : $field[1];
			$wp_customize->add_control( $setting, $control );
		}
	}
}
