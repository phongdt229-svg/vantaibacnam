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
				'phone'     => array( 'Hotline', 'text', '0123 456 789' ),
				'email'     => array( 'Email', 'email', 'lienhe@vantaibacnam.vn' ),
				'address'   => array( 'Địa chỉ', 'text', 'Số 1 Đường ABC, Quận XYZ, Hà Nội' ),
				'city'      => array( 'Tỉnh/Thành phố (dùng cho schema)', 'text', 'Hà Nội' ),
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
				'hero_title'     => array( 'Tiêu đề (mỗi dòng một hàng)', 'textarea', "Vận tải Bắc Nam\nchành xe gửi hàng\nSài Gòn – Hà Nội" ),
				'hero_desc'      => array( 'Mô tả', 'textarea', 'Vận Tải Bắc Nam là chành xe vận chuyển hàng hóa Bắc Nam: nhận gửi hàng ghép, hàng lẻ và cho thuê xe tải nguyên chuyến tuyến Sài Gòn – Đà Nẵng – Hà Nội, có hợp đồng và hóa đơn VAT.' ),
				'hero_hotline'   => array( 'Nhãn hotline', 'text', 'Hotline báo giá 24/7' ),
				'hero_since'     => array( 'Năm bắt đầu hoạt động (để trống = ẩn)', 'text', '1998' ),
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
					"Sài Gòn (TP.HCM) – Hà Nội | Liên hệ | Liên hệ | 2 – 3 ngày\nHà Nội – Sài Gòn (TP.HCM) | Liên hệ | Liên hệ | 2 – 3 ngày\nTP.HCM – Đà Nẵng | Liên hệ | Liên hệ | 1 – 2 ngày\nHà Nội – Đà Nẵng | Liên hệ | Liên hệ | 1 – 2 ngày\nBình Dương, Đồng Nai – Hà Nội | Liên hệ | Liên hệ | 2 – 3 ngày\nSài Gòn – Hải Phòng, Bắc Ninh | Liên hệ | Liên hệ | 3 – 4 ngày\nSài Gòn – Nghệ An | Liên hệ | Liên hệ | 2 – 3 ngày",
				),
				'price_note'  => array( 'Ghi chú', 'textarea', '* Thuê xe tải nguyên chuyến (5 tấn, 8 tấn, 15 tấn, đầu kéo container) báo giá theo chuyến. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa.' ),
			),
		),
		'about'   => array(
			'Giới thiệu & số liệu',
			array(
				'about_title'    => array( 'Tiêu đề (mỗi dòng một hàng)', 'textarea', "Công ty vận tải\nBắc Nam uy tín,\nminh bạch" ),
				'about_desc'     => array( 'Mô tả', 'textarea', 'Vận Tải Bắc Nam là nhà xe vận chuyển hàng Bắc Nam với đội xe tải từ 1 đến 30 tấn, kho bãi tại TP.HCM, Đà Nẵng và Hà Nội. Mọi đơn hàng đều có hợp đồng, hóa đơn VAT và chính sách bồi thường rõ ràng, theo dõi hành trình bằng GPS.' ),
				'about_boxes'    => array( '3 ô dưới phần giới thiệu, mỗi dòng một ô', 'lines', "Thuê xe tải nguyên chuyến\nGửi hàng ghép hàng lẻ Bắc Nam\nVận chuyển hàng đông lạnh" ),
				'stat_staff'     => array( 'Số nhân sự', 'number', '25' ),
				'stat_years'     => array( 'Số năm kinh nghiệm', 'number', '30' ),
				'stat_trips'     => array( 'Số chuyến hoàn thành (nghìn)', 'number', '10' ),
				'stat_customers' => array( 'Số khách hàng (nghìn)', 'number', '5' ),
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
				'show_brands'   => array( 'Hiện dải logo đối tác (đang là logo mẫu)', 'checkbox', '1' ),
			),
		),
		'faq'     => array(
			'Câu hỏi thường gặp',
			array(
				'faq_title' => array( 'Tiêu đề', 'text', 'Câu hỏi thường gặp khi gửi hàng Bắc Nam' ),
				'faq_items' => array(
					'Mỗi dòng: Câu hỏi | Trả lời',
					'lines',
					"Gửi hàng từ Sài Gòn ra Hà Nội mất bao lâu? | Gửi hàng từ Sài Gòn (TP.HCM) ra Hà Nội bằng đường bộ thường mất khoảng 2–3 ngày, bằng đường sắt khoảng 3–4 ngày. Thời gian thực tế phụ thuộc hình thức gửi (ghép hay nguyên chuyến), loại hàng và lịch xuất xe. Vận Tải Bắc Nam báo trước thời gian giao dự kiến khi nhận hàng.\nCước vận chuyển Bắc Nam tính theo kg hay theo khối (m³)? | Hàng nặng, nhỏ gọn được tính cước theo kg hoặc tấn; hàng nhẹ nhưng cồng kềnh (thùng xốp, bông cách nhiệt, nội thất…) được tính theo khối (m³). Nhà xe so sánh trọng lượng thực và trọng lượng quy đổi theo thể tích, sau đó áp dụng cách tính phù hợp. Liên hệ hotline để được báo giá chính xác.\nNên gửi hàng ghép hay thuê xe tải nguyên chuyến Bắc Nam? | Nếu hàng chưa đủ một xe (vài trăm kg đến vài tấn), gửi hàng ghép giúp tiết kiệm chi phí. Nếu hàng đủ tải, cần giao gấp, hàng giá trị cao hoặc cần giao thẳng tới kho, nên thuê xe tải nguyên chuyến (xe 5 tấn, 8 tấn, 15 tấn hoặc đầu kéo container).\nGửi hàng Bắc Nam cần những giấy tờ gì? | Người gửi cần cung cấp thông tin liên hệ, giấy tờ tùy thân và chứng từ chứng minh nguồn gốc hàng hóa như hóa đơn, phiếu xuất kho hoặc hợp đồng mua bán. Với hàng số lượng lớn của doanh nghiệp, nên có hóa đơn GTGT đi kèm để tránh bị xử phạt khi lưu thông trên đường.\nVận Tải Bắc Nam có ký hợp đồng và xuất hóa đơn VAT không? | Có. Vận Tải Bắc Nam ký hợp đồng vận chuyển hoặc hợp đồng nguyên tắc với khách hàng doanh nghiệp, xuất hóa đơn VAT đầy đủ và ghi rõ trách nhiệm bồi thường nếu hàng hóa bị mất mát, hư hỏng trong quá trình vận chuyển.\nGửi xe máy Bắc Nam cần chuẩn bị gì? | Khi gửi xe máy Bắc Nam, bạn nên xả bớt xăng, tháo gương và phụ kiện dễ gãy, chuẩn bị giấy đăng ký xe và giấy tờ tùy thân. Xe được bọc lót bằng mút xốp, màng PE và cố định chắc chắn trên xe tải để tránh trầy xước trong suốt hành trình.",
				),
			),
		),
		'footer'  => array(
			'Chân trang & SEO',
			array(
				'footer_cta'      => array( 'Lời kêu gọi (mỗi dòng một hàng)', 'textarea', "Cần gửi hàng Bắc Nam?\nGọi ngay để nhận báo giá\nnhanh và tốt nhất" ),
				'footer_desc'     => array( 'Mô tả chân trang', 'textarea', 'Vận Tải Bắc Nam – dịch vụ vận chuyển hàng hóa tuyến Bắc Nam uy tín, nhanh chóng, giá cạnh tranh.' ),
				'seo_title'       => array( 'Title trang chủ', 'text', 'Vận Tải Bắc Nam – Chành Xe Gửi Hàng Sài Gòn Hà Nội Giá Rẻ' ),
				'seo_description' => array( 'Meta description trang chủ', 'textarea', 'Chành xe vận chuyển hàng hóa Bắc Nam uy tín: gửi hàng ghép, hàng lẻ, thuê xe tải nguyên chuyến Sài Gòn – Đà Nẵng – Hà Nội. Có hợp đồng, hóa đơn VAT.' ),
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

/** Trường nhiều dòng → HTML an toàn có <br>. */
function vbn_br( $text ) {
	return str_replace( array( "\r\n", "\n" ), '<br>', esc_html( trim( $text ) ) );
}

/** Link tel: từ số hiển thị. */
function vbn_tel() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', vbn_opt( 'phone' ) );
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
