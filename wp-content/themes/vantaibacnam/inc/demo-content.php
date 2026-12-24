<?php
/**
 * Dữ liệu cho "Nhập nội dung mẫu". Cú pháp content: "## " tiêu đề, "### " tiêu đề con (câu hỏi trong mục "Câu hỏi thường gặp" → schema FAQPage), "- " danh sách, "| a | b |" hàng của bảng (dòng đầu là tiêu đề), "![mô tả](van-tai/anh.webp)" ảnh của theme, còn lại là đoạn văn.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$review = 'Hàng hóa luôn được giao đúng hẹn, nguyên vẹn. Nhân viên tư vấn nhiệt tình, giá cước hợp lý – chúng tôi sẽ tiếp tục đồng hành lâu dài.';

$reviews = array();
for ( $i = 1; $i <= 4; $i++ ) {
	$reviews[] = array(
		'slug'    => 'danh-gia-mau-' . $i,
		'title'   => 'Khách hàng',
		'content' => $review,
		'image'   => 'main-home/testi-autor1.png',
		'meta'    => array(
			'vbn_role'    => 'Đại diện',
			'vbn_company' => 'Doanh nghiệp đối tác',
			'vbn_stars'   => 5,
		),
	);
}

$team = array();
foreach ( array( 'Nguyễn Văn An', 'Trần Minh Đức', 'Lê Thị Hoa', 'Phạm Quốc Huy' ) as $i => $name ) {
	$team[] = array(
		'slug'    => sanitize_title( $name ),
		'title'   => $name,
		'content' => 'Phụ trách điều phối xe, theo dõi hành trình và hỗ trợ khách hàng trên các tuyến Bắc – Trung – Nam.',
		'image'   => 'main-home/team-thumb' . ( $i ? $i + 1 : '' ) . '.png',
		'meta'    => array( 'vbn_role' => 'Nhân viên điều phối' ),
	);
}

return array(
	'page'            => array(
		array(
			'slug'    => 'trang-chu',
			'title'   => 'Trang chủ',
			'content' => "## Vận chuyển hàng Bắc Nam gồm những hình thức nào?\nVận chuyển hàng Bắc Nam là việc chở hàng hóa giữa các tỉnh miền Bắc, miền Trung và miền Nam, chủ yếu bằng xe tải đường bộ và tàu hỏa. Chọn đúng hình thức giúp bạn trả đúng phần cước cần trả và chủ động thời gian nhận hàng.\n- [Vận chuyển hàng đi đường bộ](/dich-vu/van-chuyen-hang-duong-bo/): xe tải chở thẳng, giao tận nơi, nhanh nhất trên tuyến.\n- [Gửi hàng ghép, hàng lẻ Bắc Nam](/dich-vu/gui-hang-ghep-hang-le-bac-nam/): hàng chưa đủ một xe, trả cước theo kg hoặc theo khối.\n- [Thuê xe tải nguyên chuyến Bắc Nam](/dich-vu/thue-xe-tai-nguyen-chuyen-bac-nam/): hàng đủ tải, cần giao gấp hoặc giao thẳng tới kho.\n- [Vận chuyển hàng Bắc Nam bằng đường sắt](/dich-vu/van-chuyen-hang-bac-nam-bang-duong-sat/): hàng nặng, số lượng lớn, không quá gấp.\n- [Vận chuyển xe máy, ô tô Bắc Nam](/dich-vu/van-chuyen-xe-may-o-to-bac-nam/): xe được bọc lót, nhận tại kho hoặc giao tận nơi.\n- [Vận chuyển máy móc, hàng quá khổ](/dich-vu/van-chuyen-may-moc-hang-qua-kho/): khảo sát trước để chọn xe và cách chằng buộc.\n- [Chuyển nhà trọn gói Bắc Nam](/dich-vu/chuyen-nha-tron-goi-bac-nam/): đóng gói, vận chuyển và sắp xếp tại nơi ở mới.\nNgoài trục Bắc Nam, chúng tôi nhận [vận chuyển hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/) giữa các tỉnh trên tuyến và [vận chuyển hàng nội địa](/dich-vu/van-chuyen-hang-noi-dia/) bằng container, xe lạnh, đường sắt.\n## Cước vận tải Bắc Nam phụ thuộc vào yếu tố nào?\nHai lô hàng cùng tuyến vẫn có thể có mức cước khác nhau. Khi báo giá, nhà xe xét các yếu tố sau:\n- Trọng lượng và thể tích: hàng nặng tính theo kg hoặc tấn, hàng cồng kềnh tính theo khối. Xem [cách tính trọng lượng và thể tích hàng hóa](/cach-tinh-trong-luong-va-the-tich-hang-hoa/).\n- Điểm nhận và điểm giao: giao tại kho khác với lấy hàng, giao hàng tận nơi.\n- Loại hàng: hàng dễ vỡ, quá khổ hoặc giá trị cao cần đóng gói và phương tiện riêng.\n- Hình thức gửi: hàng ghép chia sẻ chi phí chuyến xe, nguyên chuyến báo giá theo xe.\n## Thời gian vận chuyển các tuyến Bắc Nam chính\n| Tuyến | Đường bộ | Đường sắt |\n| [Chành xe Sài Gòn – Hà Nội](/tuyen-van-chuyen/chanh-xe-sai-gon-ha-noi/) | 2–3 ngày | 3–4 ngày |\n| [Gửi hàng Hà Nội – TP.HCM](/tuyen-van-chuyen/gui-hang-ha-noi-tphcm/) | 2–3 ngày | Liên hệ |\n| [Gửi hàng TP.HCM đi Đà Nẵng](/tuyen-van-chuyen/gui-hang-tphcm-di-da-nang/) | 1–2 ngày | Liên hệ |\n| [Vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/) từ TP.HCM, Bình Dương, Đồng Nai, Đà Nẵng | 1–3 ngày | Liên hệ |\nThời gian tính từ khi xe xuất bến, có thể thay đổi theo lịch gom hàng và địa chỉ giao.\nNếu còn phân vân giữa hai phương tiện, xem bài [so sánh vận chuyển đường bộ và đường sắt tuyến Bắc Nam](/so-sanh-van-chuyen-duong-bo-va-duong-sat-bac-nam/).\n## Cần cung cấp gì để nhận báo giá nhanh?\nBạn chuẩn bị loại hàng, trọng lượng hoặc kích thước, điểm nhận, điểm giao và thời gian cần hàng tới nơi. Doanh nghiệp nên có sẵn chứng từ nguồn gốc, xem [giấy tờ cần có khi gửi hàng Bắc Nam](/thu-tuc-gui-hang-bac-nam-can-giay-to-gi/). Sau đó [gửi yêu cầu báo giá cho Vận Tải Bắc Nam](/lien-he/) hoặc gọi hotline.",
		),
		array(
			'slug'  => 'gioi-thieu',
			'title' => 'Giới thiệu',
			'meta'  => array( '_wp_page_template' => 'page-templates/about.php' ),
		),
		array(
			'slug'  => 'tin-tuc',
			'title' => 'Tin tức',
		),
		array(
			'slug'  => 'lien-he',
			'title' => 'Liên hệ',
			'meta'  => array( '_wp_page_template' => 'page-templates/contact.php' ),
		),
		array(
			'slug'    => 'chinh-sach-bao-mat',
			'title'   => 'Chính sách bảo mật',
			'content' => "Chính sách này cho biết Vận Tải Bắc Nam thu thập thông tin gì khi bạn dùng website, dùng để làm gì và bạn có những quyền gì. Chúng tôi xử lý dữ liệu cá nhân theo Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15 và các văn bản liên quan.
## Thông tin chúng tôi thu thập
- Thông tin bạn gửi qua biểu mẫu báo giá: họ tên, số điện thoại, email (nếu có), dịch vụ quan tâm và nội dung mô tả hàng hóa, điểm đi, điểm đến.
- Địa chỉ IP, dùng để hạn chế gửi biểu mẫu tự động và bảo vệ website. Máy chủ có thể ghi địa chỉ IP, loại trình duyệt và thời điểm truy cập vào nhật ký hệ thống.
- Thông tin bạn cung cấp khi gọi điện, nhắn Zalo, gửi email hoặc ký hợp đồng vận chuyển.
## Mục đích sử dụng
- Liên hệ lại, tư vấn và báo giá.
- Thực hiện đơn vận chuyển, lập hợp đồng, hóa đơn và giải quyết khiếu nại.
- Phòng chống thư rác, truy cập trái phép và thực hiện nghĩa vụ theo pháp luật.
Khi gửi biểu mẫu, bạn đồng ý để chúng tôi dùng thông tin cho các mục đích trên. Chúng tôi không bán dữ liệu cá nhân của bạn.
## Chia sẻ thông tin
Thông tin chỉ được chia sẻ trong các trường hợp sau:
- Cho nhân viên, lái xe và đơn vị phối hợp vận chuyển, ở mức cần thiết để giao nhận hàng.
- Cho nhà cung cấp dịch vụ máy chủ và email phục vụ website.
- Cho cơ quan nhà nước có thẩm quyền khi pháp luật yêu cầu.
## Cookie và dịch vụ của bên thứ ba
Website không đặt cookie theo dõi hay quảng cáo đối với khách truy cập. Phông chữ được tải từ Google Fonts, nên Google nhận được địa chỉ IP của bạn khi trang tải. Khi bạn bấm vào liên kết Zalo, Facebook hoặc trang ngoài khác, chính sách của bên đó sẽ được áp dụng.
## Lưu trữ và bảo vệ
Chúng tôi lưu thông tin trong thời gian cần thiết để phục vụ các mục đích nêu trên và theo thời hạn pháp luật quy định, sau đó xóa. Quyền truy cập được giới hạn cho người có nhiệm vụ. Không có hệ thống nào an toàn tuyệt đối, khi xảy ra sự cố chúng tôi sẽ xử lý và thông báo theo quy định.
## Quyền của bạn
Bạn có quyền được biết, đồng ý hoặc rút lại đồng ý, xem, chỉnh sửa, yêu cầu cung cấp, xóa, hạn chế hoặc phản đối việc xử lý dữ liệu của mình, và khiếu nại theo quy định pháp luật.
## Liên hệ
Để thực hiện các quyền trên, liên hệ hotline " . vbn_opt( 'phone' ) . ", email " . vbn_opt( 'email' ) . " hoặc địa chỉ " . vbn_opt( 'address' ) . ". Khi chính sách thay đổi, bản mới được đăng tại trang này.",
		),
		array(
			'slug'    => 'dieu-khoan-dich-vu',
			'title'   => 'Điều khoản dịch vụ',
			'content' => "Điều khoản này áp dụng khi bạn dùng website và dịch vụ vận chuyển của Vận Tải Bắc Nam. Nếu hợp đồng hoặc báo giá đã xác nhận có nội dung khác, hợp đồng hoặc báo giá đó được ưu tiên.
## Báo giá và đặt dịch vụ
- Giá và thời gian vận chuyển đăng trên website là để tham khảo.
- Giá chính thức theo báo giá cho từng lô hàng. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa, trừ khi báo giá ghi khác.
- Gửi biểu mẫu báo giá chưa phải là đặt dịch vụ. Đơn hàng được xác lập khi hai bên xác nhận.
## Trách nhiệm của khách hàng
- Khai đúng loại hàng, số lượng, trọng lượng, kích thước, giá trị và đặc tính cần lưu ý.
- Chuẩn bị đầy đủ chứng từ về nguồn gốc và lưu thông hàng hóa.
- Đóng gói phù hợp, trừ khi đã thuê chúng tôi đóng gói.
- Thanh toán đúng số tiền và thời hạn đã thỏa thuận.
## Hàng hóa không nhận vận chuyển
- Hàng cấm, hàng nhập lậu, hàng không rõ nguồn gốc.
- Vũ khí, chất nổ, chất ma túy và các hàng nguy hiểm khi không có giấy phép theo quy định.
Chúng tôi có quyền kiểm tra hàng và từ chối nhận nếu hàng không đúng khai báo.
## Giao nhận và thời gian vận chuyển
Thời gian vận chuyển là dự kiến, có thể thay đổi do thời tiết, giao thông, yêu cầu kiểm tra của cơ quan chức năng hoặc sự kiện bất khả kháng. Chúng tôi sẽ thông báo khi có chậm trễ. Người nhận kiểm tra tình trạng và số lượng hàng khi nhận, ghi rõ vào biên bản nếu có hư hỏng hoặc thiếu hụt.
## Bồi thường và khiếu nại
Trách nhiệm bồi thường khi hàng mất mát, hư hỏng được thực hiện theo hợp đồng vận chuyển và quy định pháp luật. Với hàng giá trị cao, nên mua bảo hiểm hàng hóa. Khiếu nại cần gửi sớm, kèm chứng từ, biên bản giao nhận và hình ảnh, trong thời hạn ghi tại hợp đồng hoặc theo pháp luật.
## Sử dụng website
Nội dung, hình ảnh và biểu trưng trên website không được sao chép cho mục đích thương mại khi chưa được đồng ý. Không được gửi thông tin giả, thư rác hoặc can thiệp vào hoạt động của website. Cách xử lý dữ liệu cá nhân được nêu tại [Chính sách bảo mật](/chinh-sach-bao-mat/).
## Luật áp dụng và liên hệ
Điều khoản này theo pháp luật Việt Nam. Tranh chấp được ưu tiên giải quyết bằng thương lượng, nếu không thành thì đưa ra tòa án có thẩm quyền. Mọi thắc mắc xin liên hệ hotline " . vbn_opt( 'phone' ) . " hoặc email " . vbn_opt( 'email' ) . ".",
		),
	),

	'vbn_service'     => array(
		array(
			'slug'    => 'gui-hang-ghep-hang-le-bac-nam',
			'title'   => 'Gửi hàng ghép, hàng lẻ Bắc Nam',
			'image'   => 'van-tai/gui-hang-ghep-hang-le-bac-nam.webp',
			'excerpt' => 'Vận chuyển hàng ghép, hàng lẻ tuyến Bắc Nam giá rẻ, tính cước theo kg hoặc theo khối.',
			'content' => "Gửi hàng ghép là hình thức nhiều khách hàng cùng chia sẻ một chuyến xe. Bạn chỉ trả cước cho phần trọng lượng hoặc thể tích hàng của mình, phù hợp khi hàng chưa đủ một xe, từ vài trăm kg đến vài tấn.\n![Kho giao nhận hàng ghép, hàng lẻ của Vận Tải Bắc Nam](van-tai/giao-nhan-hang-tan-noi.webp)\n## Khi nào nên gửi hàng ghép?\n- Hàng chưa đủ tải cho một xe riêng\n- Không cần giao gấp trong ngày\n- Muốn tiết kiệm chi phí vận chuyển\n## Cước tính như thế nào?\nHàng nặng, nhỏ gọn được tính theo kg hoặc tấn. Hàng nhẹ nhưng cồng kềnh được tính theo khối (m³). Nhà xe so sánh trọng lượng thực với trọng lượng quy đổi theo thể tích rồi áp dụng cách tính phù hợp.\n## Nhận và giao hàng\nHàng được nhận tại kho TP.HCM, Đà Nẵng, Hà Nội hoặc lấy tận nơi. Thời gian dự kiến tuyến Sài Gòn – Hà Nội là 2–3 ngày bằng đường bộ.\nHàng ghép đi các tỉnh, xem [vận chuyển hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/); hàng ra Hà Nội, xem [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/).",
		),
		array(
			'slug'    => 'thue-xe-tai-nguyen-chuyen-bac-nam',
			'title'   => 'Thuê xe tải nguyên chuyến',
			'image'   => 'van-tai/thue-xe-tai-nguyen-chuyen-bac-nam.webp',
			'excerpt' => 'Cho thuê xe tải 5 tấn, 8 tấn, 15 tấn và đầu kéo container chở hàng nguyên chuyến Bắc Nam.',
			'content' => "Thuê nguyên chuyến nghĩa là cả xe chỉ chở hàng của bạn và đi thẳng từ điểm nhận đến điểm giao, không trung chuyển hay ghép thêm hàng.\n## Các loại xe\n- Xe tải 5 tấn\n- Xe tải 8 tấn\n- Xe tải 15 tấn\n- Đầu kéo container\n## Khi nào nên thuê nguyên chuyến?\n- Hàng đủ tải hoặc gần đủ tải một xe\n- Hàng cần giao gấp, đúng lịch\n- Hàng giá trị cao, hạn chế bốc xếp nhiều lần\n- Cần giao thẳng tới kho hoặc công trình\n## Báo giá\nCước nguyên chuyến báo theo chuyến, dựa trên loại xe, điểm đi và điểm đến. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa.\nXe nguyên chuyến chạy thẳng theo [vận chuyển hàng đường bộ](/dich-vu/van-chuyen-hang-duong-bo/), phù hợp cả [hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/) cần giao đúng giờ.",
		),
		array(
			'slug'    => 'van-chuyen-xe-may-o-to-bac-nam',
			'title'   => 'Vận chuyển xe máy, ô tô',
			'image'   => 'van-tai/van-chuyen-o-to-bang-xe-long.webp',
			'excerpt' => 'Vận chuyển xe máy và ô tô bằng xe lồng tuyến Bắc Nam, bọc lót kỹ, giao tận nơi.',
			'content' => "Xe máy được bọc lót bằng mút xốp, màng PE và cố định chắc chắn trên xe tải. Ô tô được chở bằng xe lồng chuyên dụng để tránh trầy xước trong suốt hành trình.\n![Xe máy được chằng buộc trên xe tải tuyến Bắc Nam](van-tai/van-chuyen-xe-may-bac-nam.webp)\n## Cần chuẩn bị gì khi gửi xe máy?\n- Xả bớt xăng trong bình\n- Tháo gương và phụ kiện dễ gãy\n- Giấy đăng ký xe và giấy tờ tùy thân của người gửi\n## Nhận xe ở đâu?\nBạn có thể nhận xe tại kho TP.HCM, Đà Nẵng, Hà Nội hoặc yêu cầu giao tận nơi.\nXem các dịch vụ [vận chuyển hàng Bắc Nam](/) khác tại trang chủ.",
		),
		array(
			'slug'    => 'van-chuyen-hang-bac-nam-bang-duong-sat',
			'title'   => 'Vận chuyển bằng đường sắt',
			'image'   => 'van-tai/van-chuyen-hang-bac-nam-bang-duong-sat.webp',
			'excerpt' => 'Vận chuyển hàng hóa Bắc Nam bằng đường sắt cho hàng nặng, số lượng lớn với chi phí tối ưu.',
			'content' => "Đường sắt phù hợp với hàng nặng, số lượng lớn và không quá gấp. Thời gian tuyến Sài Gòn – Hà Nội thường khoảng 3–4 ngày.\n## Ưu điểm\n- Chở được khối lượng lớn trong một chuyến\n- Lịch tàu ổn định, ít bị ảnh hưởng bởi tình trạng giao thông\n- Chi phí tối ưu cho hàng nặng\n## Giao nhận tận nơi\nXe tải trung chuyển nhận hàng từ kho của bạn tới ga và giao từ ga đến địa chỉ người nhận.\nCần giao nhanh hoặc giao tận nơi, xem [vận chuyển hàng đi đường bộ](/dich-vu/van-chuyen-hang-duong-bo/).",
		),
		array(
			'slug'    => 'van-chuyen-may-moc-hang-qua-kho',
			'title'   => 'Vận chuyển máy móc, hàng quá khổ',
			'image'   => 'van-tai/van-chuyen-may-moc-hang-qua-kho.webp',
			'excerpt' => 'Vận chuyển máy móc thiết bị, hàng quá khổ quá tải tuyến Bắc Nam.',
			'content' => "Máy móc, thiết bị và hàng quá khổ cần được khảo sát kích thước, trọng lượng trước để chọn phương tiện và phương án chằng buộc phù hợp.\n![Xe đầu kéo chở thiết bị siêu trường siêu trọng](van-tai/van-chuyen-hang-sieu-truong-sieu-trong.webp)\n## Thông tin cần cung cấp\n- Kích thước dài, rộng, cao và trọng lượng\n- Hình ảnh thực tế của hàng\n- Điều kiện đường vào và thiết bị nâng hạ ở hai đầu\n- Thời gian cần giao\nSau khi có thông tin, bộ phận điều phối sẽ tư vấn phương án và báo giá theo chuyến.\nMáy móc thường đi [vận chuyển hàng đường bộ](/dich-vu/van-chuyen-hang-duong-bo/) để giao thẳng tới xưởng.",
		),
		array(
			'slug'    => 'chuyen-nha-tron-goi-bac-nam',
			'title'   => 'Chuyển nhà trọn gói Bắc Nam',
			'image'   => 'van-tai/chuyen-nha-tron-goi-bac-nam.webp',
			'excerpt' => 'Dịch vụ chuyển nhà, chuyển văn phòng trọn gói tuyến Bắc Nam.',
			'content' => "Dịch vụ trọn gói gồm đóng gói, bốc xếp, vận chuyển và sắp xếp đồ đạc tại nơi ở hoặc văn phòng mới.\n![Nhân viên bốc xếp đồ đạc khi chuyển nhà trọn gói](van-tai/chuyen-nha-van-phong-tron-goi.webp)\n## Các bước thực hiện\n- Khảo sát và lập danh sách đồ đạc\n- Đóng gói, dán nhãn, bọc lót đồ dễ vỡ\n- Vận chuyển bằng xe tải kín\n- Bốc dỡ và sắp xếp tại điểm đến\n## Lưu ý\nBạn nên tự giữ giấy tờ quan trọng, tiền mặt và trang sức trong suốt quá trình chuyển nhà.\nChuyển nhà ra Hà Nội, xem thời gian và cách giao tại [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/).",
		),
		array(
			'slug'    => 'van-chuyen-hang-dong-lanh-bac-nam',
			'title'   => 'Vận chuyển hàng đông lạnh Bắc Nam',
			'image'   => 'van-tai/van-chuyen-hang-dong-lanh-bac-nam.webp',
			'excerpt' => 'Chở thủy hải sản, thịt, thực phẩm đông lạnh và hàng cần giữ mát bằng xe lạnh tuyến Bắc Nam.',
			'content' => "Hàng đông lạnh và hàng cần giữ mát phải đi bằng xe lạnh, giữ nhiệt độ ổn định từ lúc xếp hàng đến khi giao.\n## Loại hàng thường gửi\n- Thủy hải sản, thịt đông lạnh\n- Thực phẩm chế biến, sữa và sản phẩm từ sữa\n- Rau củ, trái cây cần giữ mát\n## Cần thống nhất trước khi gửi\n- Mức nhiệt độ yêu cầu của hàng\n- Quy cách đóng thùng và khối lượng\n- Giờ nhận hàng và giờ giao, để hàng không nằm chờ ngoài kho lạnh\n- Chứng từ kiểm dịch, an toàn thực phẩm theo loại hàng\n## Lưu ý khi đóng hàng\nHàng nên được làm lạnh đủ nhiệt trước khi lên xe, đóng thùng chắc và chừa khe cho khí lạnh lưu thông.\n## Nhận báo giá\nGửi loại hàng, khối lượng, điểm đi, điểm đến và thời gian cần giao qua [trang liên hệ](/lien-he/) hoặc gọi hotline. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa, trừ khi báo giá ghi khác.\nCác phương tiện khác cho hàng trong nước, xem [vận chuyển hàng nội địa](/dich-vu/van-chuyen-hang-noi-dia/).",
		),
		array(
			'slug'    => 'van-chuyen-container-bac-nam',
			'title'   => 'Vận chuyển container Bắc Nam',
			'image'   => 'van-tai/van-chuyen-container-bac-nam.webp',
			'excerpt' => 'Đầu kéo container chở hàng số lượng lớn, hàng đóng kiện giữa TP.HCM, Đà Nẵng và Hà Nội.',
			'content' => "Vận chuyển bằng đầu kéo container phù hợp với lô hàng lớn, hàng đóng kiện đồng đều hoặc hàng cần niêm phong suốt hành trình.\n![Xe đầu kéo container chạy tuyến Bắc Nam](van-tai/xe-dau-keo-container-bac-nam.webp)\n## Khi nào nên đi container?\n- Lô hàng đủ lớn để đi riêng một chuyến\n- Hàng cần che mưa nắng và niêm chì\n- Kho nhận, kho giao có chỗ cho đầu kéo ra vào và thiết bị nâng hạ\n## Thông tin cần cung cấp\n- Loại container cần dùng hoặc tổng khối lượng, số khối\n- Địa chỉ đóng hàng và trả hàng\n- Thời gian đóng hàng, thời gian cần nhận\n## So với xe tải thường\nContainer chở được nhiều hơn trong một chuyến nhưng khó vào đường nhỏ và khu vực cấm tải. Hàng ít hơn có thể [thuê xe tải nguyên chuyến](/dich-vu/thue-xe-tai-nguyen-chuyen-bac-nam/).\n## Nhận báo giá\nGửi loại hàng, khối lượng, điểm đi, điểm đến và thời gian cần giao qua [trang liên hệ](/lien-he/) hoặc gọi hotline. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa, trừ khi báo giá ghi khác.\nLô hàng nhỏ hơn một container, xem [vận chuyển hàng nội địa](/dich-vu/van-chuyen-hang-noi-dia/) bằng xe tải hoặc đường sắt.",
		),
		array(
			'slug'    => 'van-chuyen-hang-doanh-nghiep-bac-nam',
			'title'   => 'Vận chuyển hàng cho doanh nghiệp',
			'image'   => 'van-tai/van-chuyen-hang-doanh-nghiep-bac-nam.webp',
			'excerpt' => 'Hợp đồng nguyên tắc, hóa đơn VAT và lịch giao định kỳ cho xưởng sản xuất, nhà phân phối.',
			'content' => "Doanh nghiệp gửi hàng thường xuyên cần giá ổn định, chứng từ đầy đủ và một đầu mối theo dõi đơn.\n![Xếp hàng tiêu dùng của doanh nghiệp lên xe tải](van-tai/van-chuyen-hang-tieu-dung-may-mac.webp)\n## Phù hợp với\n- Xưởng sản xuất chuyển hàng ra Bắc hoặc vào Nam\n- Nhà phân phối giao hàng cho đại lý\n- Công ty chuyển hàng giữa các chi nhánh\n## Cách hợp tác\n- Ký hợp đồng vận chuyển hoặc hợp đồng nguyên tắc\n- Đặt chuyến theo kế hoạch hoặc theo từng đơn\n- Đối chiếu biên bản giao nhận và xuất hóa đơn VAT\n## Cần chuẩn bị\nDanh mục hàng, sản lượng ước tính mỗi tháng, địa chỉ nhận giao và yêu cầu về chứng từ. Xem [giấy tờ cần có khi gửi hàng](/thu-tuc-gui-hang-bac-nam-can-giay-to-gi/).\n## Nhận báo giá\nGửi loại hàng, khối lượng, điểm đi, điểm đến và thời gian cần giao qua [trang liên hệ](/lien-he/) hoặc gọi hotline. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa, trừ khi báo giá ghi khác.\nDoanh nghiệp có thể kết hợp xe tải, container, xe lạnh và tàu hỏa, xem [vận chuyển hàng nội địa](/dich-vu/van-chuyen-hang-noi-dia/).",
		),
		array(
			'slug'    => 'van-chuyen-vat-lieu-xay-dung-bac-nam',
			'title'   => 'Vận chuyển vật liệu xây dựng',
			'image'   => 'van-tai/van-chuyen-vat-lieu-xay-dung.webp',
			'excerpt' => 'Chở sắt thép, gạch đá, thiết bị công trình tuyến Bắc Nam, giao tới kho hoặc công trình.',
			'content' => "Vật liệu xây dựng nặng và dài, cần chọn xe đúng tải trọng, đúng kích thước thùng và chằng buộc kỹ.\n![Xe cẩu nâng hạ hàng nặng lên xe tải](van-tai/boc-xep-nang-ha-hang-hoa.webp)\n## Loại hàng thường gửi\n- Sắt thép, ống, xà gồ\n- Gạch ốp lát, đá, thiết bị vệ sinh\n- Cửa, khung nhôm kính, thiết bị công trình\n## Cần cung cấp\n- Chiều dài lớn nhất và tổng trọng lượng\n- Đường vào công trình, giờ cấm tải\n- Phương án bốc dỡ ở hai đầu: công nhân, xe nâng hay cẩu\n## Lưu ý an toàn\nXe chở đúng tải trọng cho phép. Hàng dễ vỡ như gạch men, đá, kính cần kê lót và đóng kiện trước khi xếp.\n## Nhận báo giá\nGửi loại hàng, khối lượng, điểm đi, điểm đến và thời gian cần giao qua [trang liên hệ](/lien-he/) hoặc gọi hotline. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa, trừ khi báo giá ghi khác.\nCần giao thẳng tới công trình, chọn [vận chuyển hàng đường bộ](/dich-vu/van-chuyen-hang-duong-bo/); lô rất nặng và không gấp có thể đi đường sắt để tiết kiệm.",
		),
		array(
			'slug'    => 'van-chuyen-nong-san-bac-nam',
			'title'   => 'Vận chuyển nông sản Bắc Nam',
			'image'   => 'van-tai/van-chuyen-nong-san-bac-nam.webp',
			'excerpt' => 'Chở nông sản, trái cây, hàng khô theo mùa vụ tuyến Bắc Nam, chọn xe phù hợp từng loại hàng.',
			'content' => "Nông sản có thời gian bảo quản khác nhau, nên cần chọn đúng loại xe và hẹn lịch trước mùa thu hoạch.\n## Chọn xe theo loại hàng\n- Gạo, hạt, hàng khô: xe thùng kín hoặc mui bạt, tránh ẩm\n- Trái cây, rau củ tươi: xe thông thoáng hoặc xe lạnh tùy độ chín\n- Hàng cần giữ lạnh: xem [vận chuyển hàng đông lạnh](/dich-vu/van-chuyen-hang-dong-lanh-bac-nam/)\n## Đóng gói\nDùng sọt, thùng có lỗ thông hơi, không xếp quá cao để lớp dưới không bị dập.\n## Trước mùa vụ\nBáo sớm sản lượng và ngày thu hoạch dự kiến để sắp xe.\n## Nhận báo giá\nGửi loại hàng, khối lượng, điểm đi, điểm đến và thời gian cần giao qua [trang liên hệ](/lien-he/) hoặc gọi hotline. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa, trừ khi báo giá ghi khác.\nXem thêm [vận chuyển hàng nội địa](/dich-vu/van-chuyen-hang-noi-dia/) bằng xe tải, xe lạnh và đường sắt.",
		),
		array(
			'slug'    => 'luu-kho-trung-chuyen-hang-hoa',
			'title'   => 'Lưu kho, trung chuyển hàng hóa',
			'image'   => 'van-tai/kho-hang-ha-noi-van-tai-bac-nam.webp',
			'excerpt' => 'Gửi hàng tạm tại kho TP.HCM, Đà Nẵng, Hà Nội để gom chuyến hoặc chờ giao.',
			'content' => "Vận Tải Bắc Nam có kho bãi tại TP.HCM, Đà Nẵng và Hà Nội để nhận hàng trước khi xe chạy hoặc giữ hàng chờ giao.\n![Kệ hàng trong kho trung chuyển Bắc Nam](van-tai/he-thong-kho-bai-bac-trung-nam.webp)\n## Khi nào cần lưu kho?\n- Hàng về nhiều đợt, muốn gom đủ rồi đi một chuyến\n- Người nhận chưa sẵn sàng nhận hàng\n- Cần chia một lô hàng ra nhiều điểm giao\n## Cần thỏa thuận trước\n- Loại hàng, số kiện, diện tích chiếm chỗ\n- Thời gian lưu và phí lưu kho\n- Cách kiểm đếm khi nhập và xuất kho\n## Hàng không nhận\nHàng cấm, hàng không rõ nguồn gốc và hàng nguy hiểm không có giấy phép.\n## Nhận báo giá\nGửi loại hàng, khối lượng, điểm đi, điểm đến và thời gian cần giao qua [trang liên hệ](/lien-he/) hoặc gọi hotline. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa, trừ khi báo giá ghi khác.\nHàng lưu kho được chuyển tiếp bằng [vận chuyển hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/) hoặc [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/).",
		),
		array(
			'slug'    => 'van-chuyen-hang-lien-tinh',
			'title'   => 'Vận chuyển hàng liên tỉnh',
			'image'   => 'van-tai/van-chuyen-hang-lien-tinh.webp',
			'excerpt' => 'Vận chuyển hàng liên tỉnh Bắc – Trung – Nam bằng xe tải: gửi hàng ghép từ vài trăm kg hoặc thuê nguyên chuyến, nhận và giao tận nơi.',
			'content' => "Vận chuyển hàng liên tỉnh là chở hàng từ tỉnh này sang tỉnh khác, ví dụ từ TP.HCM ra Hà Nội, từ Hà Nội vào Đà Nẵng hay từ Sài Gòn đi Hải Phòng, Bắc Ninh. Vận Tải Bắc Nam nhận hàng liên tỉnh trên các tuyến Bắc – Trung – Nam bằng xe tải, kết hợp đường sắt khi hàng nặng và không gấp.
![Điều phối viên theo dõi hành trình xe tải bằng GPS](van-tai/giam-sat-hanh-trinh-gps.webp)
## Các tuyến liên tỉnh thường gửi
- [Sài Gòn – Hà Nội](/tuyen-van-chuyen/chanh-xe-sai-gon-ha-noi/) và chiều [Hà Nội – TP.HCM](/tuyen-van-chuyen/gui-hang-ha-noi-tphcm/)
- [TP.HCM đi Đà Nẵng](/tuyen-van-chuyen/gui-hang-tphcm-di-da-nang/) và các tỉnh miền Trung
- Sài Gòn đi Hải Phòng, Bắc Ninh, Hưng Yên, Thái Nguyên, Ninh Bình, Nghệ An
- Bình Dương, Đồng Nai [đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/) và các tỉnh phía Bắc
## Chọn hình thức gửi
- Hàng vài trăm kg đến vài tấn: [gửi hàng ghép](/dich-vu/gui-hang-ghep-hang-le-bac-nam/), trả cước theo kg hoặc theo khối.
- Hàng đủ tải hoặc cần giao đúng giờ: [thuê xe tải nguyên chuyến](/dich-vu/thue-xe-tai-nguyen-chuyen-bac-nam/).
- Hàng nặng, số lượng lớn, không gấp: [vận chuyển bằng đường sắt](/dich-vu/van-chuyen-hang-bac-nam-bang-duong-sat/).
## Cước vận chuyển hàng liên tỉnh
Cước phụ thuộc tuyến, trọng lượng hoặc số khối, loại hàng và việc lấy, giao tận nơi. Mức tham khảo cho hàng nặng:
| Tuyến | Cước hàng nặng | Thời gian đường bộ |
| Sài Gòn – Hà Nội | 1.800 – 2.300 đ/kg | 2–3 ngày |
| Hà Nội – Sài Gòn | 1.100 – 1.200 đ/kg | 2–3 ngày |
| Sài Gòn – Hải Phòng, Bắc Ninh | 2.000 – 2.300 đ/kg | 3–4 ngày |
Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa. Xem đủ các tuyến tại [bảng giá cước](/#bang-gia).
## Quy trình gửi hàng liên tỉnh
- Gửi thông tin hàng, điểm nhận và điểm giao để nhận báo giá
- Ký hợp đồng hoặc xác nhận đơn, hẹn lịch lấy hàng
- Hàng được cân, đo, dán nhãn và xếp lên xe
- Theo dõi hành trình bằng GPS, giao hàng và ký biên bản giao nhận
## Vì sao chọn Vận Tải Bắc Nam?
- Kho bãi tại TP.HCM, Đà Nẵng và Hà Nội, nhận hàng trước khi xe chạy
- Hợp đồng vận chuyển, hóa đơn VAT, mức bồi thường ghi rõ trong hợp đồng
- Theo dõi hành trình bằng GPS trên toàn tuyến
- Xe tải từ 1 đến 30 tấn, gửi ghép hoặc nguyên chuyến
## Câu hỏi thường gặp
### Gửi hàng liên tỉnh mất bao lâu?
Đường bộ Sài Gòn – Hà Nội khoảng 2–3 ngày, TP.HCM – Đà Nẵng khoảng 1–2 ngày, Sài Gòn – Hải Phòng, Bắc Ninh khoảng 3–4 ngày. Thời gian giao dự kiến được báo khi nhận hàng.
### Gửi hàng liên tỉnh tối thiểu bao nhiêu kg?
Giá theo kg áp dụng cho lô hàng từ 500 kg đến 7 tấn. Lô nhỏ hơn vẫn nhận, vui lòng liên hệ để được báo giá theo lô.
### Có lấy hàng và giao hàng tận nơi không?
Có. Bạn mang hàng đến kho hoặc yêu cầu lấy tận nơi, người nhận lấy tại kho hoặc được giao đến địa chỉ. Phí bốc xếp và trung chuyển được ghi trong báo giá.
### Hàng nào không nhận vận chuyển liên tỉnh?
Hàng cấm, hàng không rõ nguồn gốc và hàng nguy hiểm không có giấy phép. Xem [điều khoản dịch vụ](/dieu-khoan-dich-vu/).
## Dịch vụ liên quan
Xem thêm [vận chuyển hàng Bắc Nam](/), [vận chuyển hàng nội địa](/dich-vu/van-chuyen-hang-noi-dia/), [vận chuyển hàng đi đường bộ](/dich-vu/van-chuyen-hang-duong-bo/) và [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/).
[Gửi yêu cầu báo giá](/lien-he/) hoặc gọi hotline để được tư vấn tuyến và lịch xe.",
		),
		array(
			'slug'    => 'van-chuyen-hang-noi-dia',
			'title'   => 'Vận chuyển hàng nội địa',
			'image'   => 'van-tai/van-chuyen-hang-noi-dia.webp',
			'excerpt' => 'Vận chuyển hàng nội địa bằng xe tải, container, xe lạnh và đường sắt trên tuyến Bắc – Trung – Nam, có hợp đồng và hóa đơn VAT.',
			'content' => "Vận chuyển hàng nội địa là chở hàng hóa trong lãnh thổ Việt Nam, không qua thủ tục hải quan. Vận Tải Bắc Nam phục vụ vận tải nội địa trên trục Bắc – Trung – Nam, với kho bãi tại TP.HCM, Đà Nẵng và Hà Nội.
## Phương tiện vận chuyển
- Xe tải từ 1 đến 30 tấn cho hàng ghép và hàng nguyên chuyến
- [Đầu kéo container](/dich-vu/van-chuyen-container-bac-nam/) cho lô hàng lớn, cần niêm phong
- [Xe lạnh](/dich-vu/van-chuyen-hang-dong-lanh-bac-nam/) cho thực phẩm, thủy hải sản
- [Tàu hỏa](/dich-vu/van-chuyen-hang-bac-nam-bang-duong-sat/) cho hàng nặng, số lượng lớn
## Loại hàng nhận vận chuyển
- Hàng tiêu dùng, hàng của cửa hàng và doanh nghiệp
- Máy móc, thiết bị, [vật liệu xây dựng](/dich-vu/van-chuyen-vat-lieu-xay-dung-bac-nam/)
- [Nông sản](/dich-vu/van-chuyen-nong-san-bac-nam/), thực phẩm
- [Xe máy, ô tô](/dich-vu/van-chuyen-xe-may-o-to-bac-nam/) và đồ đạc khi chuyển nhà
Hàng cấm, hàng không rõ nguồn gốc không được nhận vận chuyển, xem [điều khoản dịch vụ](/dieu-khoan-dich-vu/).
## Vận chuyển nội địa cho doanh nghiệp
Doanh nghiệp có thể ký hợp đồng theo chuyến hoặc dài hạn, nhận hóa đơn VAT và đối soát chứng từ theo kỳ. Xem [vận chuyển hàng cho doanh nghiệp](/dich-vu/van-chuyen-hang-doanh-nghiep-bac-nam/).
## Chứng từ cần chuẩn bị
Hàng nội địa không cần tờ khai hải quan, nhưng nên có hóa đơn hoặc chứng từ chứng minh nguồn gốc. Xem [thủ tục gửi hàng Bắc Nam](/thu-tuc-gui-hang-bac-nam-can-giay-to-gi/).
## Cước vận chuyển nội địa tham khảo
| Tuyến | Hàng nặng (đ/kg) | Hàng nhẹ cồng kềnh (đ/m³) |
| Sài Gòn – Hà Nội | 1.800 – 2.300 | 350.000 – 400.000 |
| Hà Nội – Sài Gòn | 1.100 – 1.200 | 250.000 – 300.000 |
| Sài Gòn – Hải Phòng, Bắc Ninh | 2.000 – 2.300 | 400.000 – 450.000 |
Container, xe lạnh và xe nguyên chuyến báo giá theo chuyến. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa. Xem đủ các tuyến tại [bảng giá cước](/#bang-gia).
## Câu hỏi thường gặp
### Vận chuyển hàng nội địa khác vận chuyển quốc tế thế nào?
Hàng nội địa đi trong lãnh thổ Việt Nam nên không làm thủ tục hải quan, chỉ cần chứng từ chứng minh nguồn gốc như hóa đơn, phiếu xuất kho hoặc hợp đồng mua bán.
### Nên chọn xe tải, container hay đường sắt?
Xe tải hợp với hàng ghép và hàng cần giao tận nơi. Container hợp với lô hàng lớn cần niêm phong. Đường sắt hợp với hàng nặng, số lượng lớn và không gấp.
### Doanh nghiệp có được ký hợp đồng và xuất hóa đơn VAT không?
Có. Doanh nghiệp ký hợp đồng theo chuyến hoặc dài hạn, nhận hóa đơn VAT và đối soát chứng từ theo kỳ.
### Hàng hóa có được bảo hiểm không?
Hàng hóa được mua bảo hiểm theo yêu cầu, mức bồi thường khi mất mát, hư hỏng ghi rõ trong hợp đồng.
## Dịch vụ liên quan
Xem thêm [vận chuyển hàng Bắc Nam](/), [vận chuyển hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/), [vận chuyển hàng đi đường bộ](/dich-vu/van-chuyen-hang-duong-bo/) và [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/).
## Nhận báo giá
Cho biết loại hàng, khối lượng, điểm đi, điểm đến và thời gian cần giao để được [báo giá](/lien-he/) theo kg, theo khối hoặc theo chuyến.",
		),
		array(
			'slug'    => 'van-chuyen-hang-duong-bo',
			'title'   => 'Vận chuyển hàng đi đường bộ Bắc Nam',
			'image'   => 'van-tai/van-chuyen-hang-duong-bo-bac-nam.webp',
			'excerpt' => 'Vận chuyển hàng đi đường bộ bằng xe tải tuyến Bắc Nam: Sài Gòn – Hà Nội 2–3 ngày, giao tận nơi, gửi ghép hoặc thuê nguyên chuyến.',
			'content' => "Đi đường bộ là cách gửi hàng Bắc Nam phổ biến nhất: xe tải nhận hàng tại kho hoặc tận nơi và chở đến địa chỉ người nhận, không phải trung chuyển qua ga tàu.
![Đóng kiện gỗ cho hàng trước khi đi đường bộ](van-tai/dong-kien-go-hang-hoa.webp)
## Thời gian vận chuyển đường bộ
- Sài Gòn – Hà Nội và chiều ngược lại: khoảng 2–3 ngày
- Sài Gòn – Hải Phòng, Bắc Ninh: khoảng 3–4 ngày
- TP.HCM – Đà Nẵng, Hà Nội – Đà Nẵng: khoảng 1–2 ngày
- Sài Gòn – Nghệ An: khoảng 2–3 ngày
## Ưu điểm khi gửi hàng đường bộ
- Giao tận nơi, linh hoạt giờ nhận và giờ giao
- Nhanh hơn đường sắt trên cùng tuyến
- Nhận cả hàng lẻ vài trăm kg lẫn hàng nguyên xe
## Phương tiện
- Xe tải từ 1 đến 30 tấn, [gửi ghép](/dich-vu/gui-hang-ghep-hang-le-bac-nam/) hoặc [thuê nguyên chuyến](/dich-vu/thue-xe-tai-nguyen-chuyen-bac-nam/)
- [Đầu kéo container](/dich-vu/van-chuyen-container-bac-nam/) cho lô hàng lớn
- [Xe lạnh](/dich-vu/van-chuyen-hang-dong-lanh-bac-nam/) cho hàng cần giữ nhiệt
## Khi nào nên chọn đường sắt?
Hàng rất nặng, số lượng lớn và không gấp có thể tiết kiệm hơn khi đi [đường sắt](/dich-vu/van-chuyen-hang-bac-nam-bang-duong-sat/). Xem bài [so sánh vận chuyển đường bộ và đường sắt](/so-sanh-van-chuyen-duong-bo-va-duong-sat-bac-nam/).
## Giá cước đường bộ
Hàng ghép tính theo kg hoặc theo khối, nguyên chuyến báo giá theo chuyến. Sài Gòn – Hà Nội tham khảo 1.800 – 2.300 đ/kg hoặc 350.000 – 400.000 đ/m³, chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa. Xem [bảng giá cước](/#bang-gia) và [cách tính trọng lượng, thể tích](/cach-tinh-trong-luong-va-the-tich-hang-hoa/).
## Quy trình gửi hàng đường bộ
- Gửi thông tin hàng, điểm nhận và điểm giao để nhận báo giá
- Xác nhận đơn hoặc ký hợp đồng, hẹn lịch lấy hàng
- Hàng được cân, đo, dán nhãn, chằng buộc trên xe
- Theo dõi hành trình bằng GPS, giao hàng và ký biên bản giao nhận
## Câu hỏi thường gặp
### Gửi hàng đường bộ Sài Gòn – Hà Nội mất mấy ngày?
Khoảng 2–3 ngày, tính từ khi xe xuất bến. Hàng ghép phụ thuộc lịch gom hàng, xe nguyên chuyến chạy thẳng nên chủ động hơn.
### Cước đường bộ tính theo kg hay theo khối?
Hàng nặng, nhỏ gọn tính theo kg; hàng nhẹ, cồng kềnh tính theo khối (m³). Nhà xe so trọng lượng thực với trọng lượng quy đổi theo thể tích rồi áp cách tính phù hợp.
### Gửi đường bộ hay đường sắt rẻ hơn?
Hàng rất nặng, số lượng lớn và không gấp thường tiết kiệm hơn khi đi đường sắt. Hàng ghép, hàng cần giao nhanh hoặc giao tận nơi nên đi đường bộ.
### Có theo dõi được hàng trên đường không?
Có. Xe được theo dõi hành trình bằng GPS trên toàn tuyến.
## Dịch vụ liên quan
Xem thêm [vận chuyển hàng Bắc Nam](/), [vận chuyển hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/), [vận chuyển hàng nội địa](/dich-vu/van-chuyen-hang-noi-dia/) và [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/).
[Gửi yêu cầu báo giá](/lien-he/) để được xác nhận giá và lịch xe.",
		),
	),

	'vbn_route'       => array(
		array(
			'slug'    => 'chanh-xe-sai-gon-ha-noi',
			'title'   => 'Chành xe Sài Gòn – Hà Nội',
			'image'   => 'van-tai/chanh-xe-sai-gon-ha-noi.webp',
			'excerpt' => 'Chành xe Sài Gòn Hà Nội xuất bến hằng ngày, nhận hàng ghép, hàng lẻ và nguyên chuyến, giao tận nơi tại Hà Nội và các tỉnh phía Bắc.',
			'content' => "Tuyến Sài Gòn – Hà Nội mất khoảng 2–3 ngày bằng đường bộ hoặc 3–4 ngày bằng đường sắt. Xe xuất bến hằng ngày, nhận cả hàng ghép, hàng lẻ và nguyên chuyến.\n## Khu vực nhận và giao\n- Nhận hàng tại TP.HCM, Bình Dương, Đồng Nai\n- Giao tận nơi tại Hà Nội, Hải Phòng, Bắc Ninh và các tỉnh phía Bắc\n## Quy trình\nBáo giá theo kg hoặc khối, ký hợp đồng, nhận hàng, vận chuyển có theo dõi GPS và giao hàng kèm chứng từ.\nGửi từ Bình Dương, Đồng Nai hoặc Đà Nẵng? Xem [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/).",
			'meta'    => array(
				'vbn_from'      => 'TP.HCM',
				'vbn_to'        => 'Hà Nội',
				'vbn_duration'  => '2 – 3 ngày',
				'vbn_type'      => 'Xe tải, đường sắt',
				'vbn_frequency' => 'Hằng ngày',
			),
		),
		array(
			'slug'    => 'gui-hang-ha-noi-tphcm',
			'title'   => 'Gửi hàng Hà Nội – TP.HCM',
			'image'   => 'van-tai/gui-hang-ha-noi-tphcm.webp',
			'excerpt' => 'Gửi hàng từ Hà Nội vào TP.HCM, Bình Dương, Đồng Nai bằng xe tải hoặc đường sắt, có hợp đồng và theo dõi hành trình.',
			'content' => "Gửi hàng từ Hà Nội vào TP.HCM mất khoảng 2–3 ngày bằng đường bộ. Hàng được nhận tại kho Hà Nội hoặc lấy tận nơi.\n## Khu vực giao\n- TP.HCM\n- Bình Dương\n- Đồng Nai\n## Chứng từ\nMỗi lô hàng có hợp đồng vận chuyển, hóa đơn VAT theo yêu cầu và được theo dõi hành trình trên toàn tuyến.\nChiều ra Bắc, xem [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/) và dịch vụ [vận chuyển hàng Bắc Nam](/).",
			'meta'    => array(
				'vbn_from'     => 'Hà Nội',
				'vbn_to'       => 'TP.HCM, Bình Dương, Đồng Nai',
				'vbn_duration' => '2 – 3 ngày',
				'vbn_type'     => 'Xe tải, đường sắt',
			),
		),
		array(
			'slug'    => 'gui-hang-tphcm-di-da-nang',
			'title'   => 'Gửi hàng TP.HCM đi Đà Nẵng',
			'image'   => 'van-tai/gui-hang-tphcm-di-da-nang.webp',
			'excerpt' => 'Chành xe đi Đà Nẵng và miền Trung: nhận hàng tại TP.HCM, giao nhanh 1–2 ngày, giá cước cạnh tranh.',
			'content' => "Tuyến TP.HCM – Đà Nẵng mất khoảng 1–2 ngày bằng đường bộ, phục vụ hàng đi Đà Nẵng và các tỉnh miền Trung.\n## Hình thức gửi\n- Hàng ghép, hàng lẻ tính theo kg hoặc khối\n- Xe tải nguyên chuyến báo giá theo chuyến\n## Nhận hàng\nNgười nhận có thể lấy hàng tại kho Đà Nẵng hoặc yêu cầu giao tận nơi.\nCác tuyến khác trên trục Bắc – Trung – Nam, xem [vận chuyển hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/).",
			'meta'    => array(
				'vbn_from'     => 'TP.HCM',
				'vbn_to'       => 'Đà Nẵng, miền Trung',
				'vbn_duration' => '1 – 2 ngày',
				'vbn_type'     => 'Xe tải',
			),
		),
		array(
			'slug'    => 'van-chuyen-hang-di-ha-noi',
			'title'   => 'Vận chuyển hàng đi Hà Nội',
			'image'   => 'van-tai/van-chuyen-hang-di-ha-noi.webp',
			'excerpt' => 'Vận chuyển hàng đi Hà Nội từ TP.HCM, Bình Dương, Đồng Nai, Đà Nẵng: 1–3 ngày, giao tận nơi nội thành và ngoại thành Hà Nội.',
			'content' => "Vận Tải Bắc Nam nhận vận chuyển hàng đi Hà Nội từ các tỉnh phía Nam và miền Trung, bằng xe tải hoặc đường sắt, giao tại kho Hà Nội hoặc tận nơi.
## Thời gian và cước tham khảo
| Điểm đi | Thời gian đường bộ | Cước tham khảo |
| [TP.HCM](/tuyen-van-chuyen/chanh-xe-sai-gon-ha-noi/) | 2–3 ngày | 1.800 – 2.300 đ/kg hoặc 350.000 – 400.000 đ/m³ |
| [Bình Dương](/gui-hang-binh-duong-di-ha-noi/) | 2–3 ngày | 1.800 – 2.300 đ/kg |
| Đồng Nai | Đi cùng tuyến Sài Gòn – Hà Nội | Liên hệ báo giá |
| [Đà Nẵng](/gui-hang-da-nang-di-ha-noi/) | 1–2 ngày | Liên hệ báo giá |
Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa.
## Giao hàng tại Hà Nội
Hàng được giao tận nơi trong nội thành và ngoại thành Hà Nội, hoặc người nhận đến lấy tại kho. Với hàng cồng kềnh, nên báo trước giờ giao và đường vào để bố trí xe phù hợp, vì nhiều tuyến phố nội thành hạn chế giờ xe tải.
## Hàng thường gửi đi Hà Nội
- Hàng hóa của xưởng, doanh nghiệp, cửa hàng
- Đồ nội thất, đồ gia dụng khi [chuyển nhà](/dich-vu/chuyen-nha-tron-goi-bac-nam/)
- [Xe máy, ô tô](/dich-vu/van-chuyen-xe-may-o-to-bac-nam/), [máy móc thiết bị](/dich-vu/van-chuyen-may-moc-hang-qua-kho/)
## Câu hỏi thường gặp
### Gửi hàng từ TP.HCM đi Hà Nội bao nhiêu tiền 1 kg?
Cước tham khảo 1.800 – 2.300 đ/kg hoặc 350.000 – 400.000 đ/m³, áp dụng cho lô hàng từ 500 kg đến 7 tấn, chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa.
### Vận chuyển hàng đi Hà Nội mất bao lâu?
Từ TP.HCM và Bình Dương khoảng 2–3 ngày đường bộ, từ Đà Nẵng khoảng 1–2 ngày. Đi đường sắt từ TP.HCM khoảng 3–4 ngày.
### Có giao tận nơi trong nội thành Hà Nội không?
Có. Hàng được giao tận nơi nội thành và ngoại thành Hà Nội. Hàng cồng kềnh nên báo trước giờ giao và đường vào vì nhiều tuyến phố hạn chế giờ xe tải.
### Xe đi Hà Nội xuất bến khi nào?
Xe từ TP.HCM xuất bến hằng ngày. Các điểm đi khác vui lòng liên hệ để được báo lịch xe.
## Dịch vụ liên quan
Xem thêm [vận chuyển hàng Bắc Nam](/), [vận chuyển hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/), [vận chuyển hàng nội địa](/dich-vu/van-chuyen-hang-noi-dia/) và [vận chuyển hàng đi đường bộ](/dich-vu/van-chuyen-hang-duong-bo/).
## Đặt chuyến
[Gửi yêu cầu báo giá](/lien-he/) kèm loại hàng, khối lượng và địa chỉ giao tại Hà Nội. Chiều ngược lại xem [gửi hàng Hà Nội – TP.HCM](/tuyen-van-chuyen/gui-hang-ha-noi-tphcm/).",
			'meta'    => array(
				'vbn_from'      => 'TP.HCM, Bình Dương, Đồng Nai, Đà Nẵng',
				'vbn_to'        => 'Hà Nội',
				'vbn_duration'  => '1 – 3 ngày',
				'vbn_type'      => 'Xe tải, đường sắt',
				'vbn_frequency' => 'Hằng ngày từ TP.HCM',
			),
		),
	),

	'vbn_team'        => $team,
	'vbn_testimonial' => $reviews,

	'post'            => array(
		array(
			'slug'    => 'so-sanh-van-chuyen-duong-bo-va-duong-sat-bac-nam',
			'title'   => 'So sánh vận chuyển đường bộ và đường sắt tuyến Bắc Nam',
			'image'   => 'van-tai/duong-bo-va-duong-sat-bac-nam.webp',
			'tags'    => array( 'đường sắt', 'đường bộ' ),
			'excerpt' => 'So sánh vận chuyển đường bộ và đường sắt Bắc Nam: đường bộ 2–3 ngày, giao tận nơi; đường sắt 3–4 ngày, hợp hàng nặng, số lượng lớn. Nên chọn gì?',
			'content' => "Đường bộ phù hợp khi cần giao nhanh và giao tận nơi, tuyến Sài Gòn – Hà Nội khoảng 2–3 ngày. Đường sắt phù hợp với hàng nặng, số lượng lớn và không quá gấp, thời gian khoảng 3–4 ngày.\n## Bảng so sánh đường bộ và đường sắt\n| Tiêu chí | Đường bộ | Đường sắt |\n| Thời gian Sài Gòn – Hà Nội | Khoảng 2–3 ngày | Khoảng 3–4 ngày |\n| Hàng phù hợp | Hàng ghép, hàng lẻ, cần giao tận nơi | Hàng nặng, khối lượng lớn |\n| Giao nhận | Giao tận cửa, hạn chế trung chuyển | Xe tải trung chuyển từ kho tới ga và từ ga tới người nhận |\n| Ưu điểm chính | Nhanh, xuất hàng linh hoạt theo ngày | Tối ưu chi phí cho lô hàng lớn |\n## Khi nào chọn đường bộ?\n- Hàng ghép, hàng lẻ\n- Cần giao tận cửa, hạn chế trung chuyển\n- Cần xuất hàng linh hoạt theo ngày\n## Khi nào chọn đường sắt?\n- Hàng nặng, khối lượng lớn\n- Có thể chờ thêm khoảng một ngày\n- Ưu tiên tối ưu chi phí\nNếu chưa chắc nên chọn hình thức nào, hãy gửi thông tin hàng hóa để được tư vấn.\nXem dịch vụ [vận chuyển hàng đi đường bộ](/dich-vu/van-chuyen-hang-duong-bo/) và [vận chuyển bằng đường sắt](/dich-vu/van-chuyen-hang-bac-nam-bang-duong-sat/).\nXem thêm [cước vận chuyển hàng Bắc Nam](/cuoc-van-chuyen-hang-bac-nam/).\nTổng quan các hình thức [vận chuyển hàng Bắc Nam](/) có tại trang chủ.",
		),
		array(
			'slug'    => 'cach-tinh-trong-luong-va-the-tich-hang-hoa',
			'title'   => 'Cách tính trọng lượng và thể tích hàng hóa khi gửi xe tải',
			'image'   => 'van-tai/xep-hang-len-xe-tai.webp',
			'tags'    => array( 'cước vận chuyển', 'hàng ghép' ),
			'excerpt' => 'Cách tính trọng lượng và thể tích hàng hóa khi gửi xe tải: công thức tính số khối (m³), ví dụ cụ thể và vì sao hàng cồng kềnh tính cước theo khối.',
			'content' => "Thể tích hàng (m³) bằng chiều dài × chiều rộng × chiều cao, đều tính bằng mét. Hàng nặng tính cước theo kg hoặc tấn, hàng nhẹ cồng kềnh tính theo khối.\n## Ví dụ tính số khối\nMột thùng hàng dài 1,2 m, rộng 0,8 m, cao 1 m có thể tích 1,2 × 0,8 × 1 = 0,96 m³. Nếu gửi 10 thùng, tổng thể tích là 9,6 m³.\n## Vì sao có hai cách tính?\nXe tải bị giới hạn cả về tải trọng lẫn không gian thùng xe. Hàng như thùng xốp hay bông cách nhiệt rất nhẹ nhưng chiếm nhiều chỗ, nên nhà xe so sánh trọng lượng thực với trọng lượng quy đổi theo thể tích.\n## Mẹo giảm cước\n- Đóng gói gọn, hạn chế khoảng trống trong thùng\n- Tháo rời đồ nội thất nếu có thể\n- Dùng thùng cùng kích thước để dễ xếp chồng\nXem thêm [cước vận chuyển hàng Bắc Nam](/cuoc-van-chuyen-hang-bac-nam/).\nCách tính này áp dụng khi [gửi hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/) và [vận chuyển hàng đường bộ](/dich-vu/van-chuyen-hang-duong-bo/) theo kg hoặc theo khối.",
		),
		array(
			'slug'    => 'thu-tuc-gui-hang-bac-nam-can-giay-to-gi',
			'title'   => 'Thủ tục gửi hàng Bắc Nam cần giấy tờ gì?',
			'image'   => 'van-tai/kiem-tra-giay-to-gui-hang.webp',
			'tags'    => array( 'giấy tờ', 'hóa đơn VAT' ),
			'excerpt' => 'Thủ tục gửi hàng Bắc Nam: giấy tờ cá nhân và doanh nghiệp cần chuẩn bị, hóa đơn chứng minh nguồn gốc hàng để tránh bị xử phạt khi đi đường.',
			'content' => "Người gửi cần cung cấp thông tin liên hệ, giấy tờ tùy thân và chứng từ chứng minh nguồn gốc hàng hóa như hóa đơn, phiếu xuất kho hoặc hợp đồng mua bán.\n## Với khách hàng cá nhân\n- Giấy tờ tùy thân của người gửi\n- Họ tên, số điện thoại, địa chỉ người nhận\n- Giấy đăng ký xe nếu gửi xe máy, ô tô\n## Với doanh nghiệp\n- Hóa đơn GTGT hoặc phiếu xuất kho\n- Hợp đồng mua bán (nếu có)\n- Hợp đồng vận chuyển ký với nhà xe\nHàng số lượng lớn nên có hóa đơn GTGT đi kèm để tránh bị xử phạt khi lưu thông trên đường.\nXem thêm [cách chọn chành xe Bắc Nam](/chanh-xe-bac-nam-la-gi-cach-chon/).\nHàng đi trong nước không cần tờ khai hải quan, xem thêm [vận chuyển hàng nội địa](/dich-vu/van-chuyen-hang-noi-dia/).",
		),
		array(
			'slug'    => 'gui-hang-tu-sai-gon-ra-ha-noi-mat-bao-lau',
			'title'   => 'Gửi hàng từ Sài Gòn ra Hà Nội mất bao lâu?',
			'image'   => 'van-tai/xe-tai-tuyen-sai-gon-ha-noi.webp',
			'tags'    => array( 'Sài Gòn – Hà Nội', 'thời gian giao hàng' ),
			'excerpt' => 'Gửi hàng từ Sài Gòn ra Hà Nội mất bao lâu? Đường bộ khoảng 2–3 ngày, đường sắt 3–4 ngày. Các yếu tố làm thời gian thay đổi và cách gửi nhanh hơn.',
			'content' => "Gửi hàng từ Sài Gòn (TP.HCM) ra Hà Nội bằng đường bộ thường mất khoảng 2–3 ngày, bằng đường sắt khoảng 3–4 ngày.\n## Yếu tố ảnh hưởng đến thời gian\n- Hình thức gửi: nguyên chuyến đi thẳng, hàng ghép cần thời gian gom và phân hàng\n- Loại hàng: hàng quá khổ cần chuẩn bị phương án riêng\n- Lịch xuất xe và địa điểm giao cuối cùng\n- Thời tiết và tình trạng giao thông\n## Làm sao để hàng đi nhanh hơn?\n- Đóng gói và dán nhãn sẵn trước khi xe đến\n- Chuẩn bị đủ chứng từ hàng hóa\n- Chọn xe nguyên chuyến nếu cần giao gấp\nXem lịch và giá tại [chành xe Sài Gòn – Hà Nội](/tuyen-van-chuyen/chanh-xe-sai-gon-ha-noi/).\nGửi từ Bình Dương, Đồng Nai hoặc Đà Nẵng, xem [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/).",
		),
		array(
			'slug'    => 'chanh-xe-bac-nam-la-gi-cach-chon',
			'title'   => 'Chành xe Bắc Nam là gì? Cách chọn chành xe gửi hàng',
			'image'   => 'van-tai/chanh-xe-van-tai-bac-nam.webp',
			'tags'    => array( 'chành xe Bắc Nam', 'gửi hàng' ),
			'excerpt' => 'Chành xe Bắc Nam là gì, khác gì chuyển phát nhanh? Những điểm cần kiểm tra về kho bãi, báo giá, biên nhận và bồi thường trước khi gửi hàng.',
			'content' => "Chành xe Bắc Nam là đơn vị nhận hàng, gom hàng và chở bằng xe tải theo các tuyến giữa miền Nam, miền Trung và miền Bắc. Khách có thể gửi vài trăm kg hàng ghép chung chuyến, hoặc thuê trọn một xe.\n## Chành xe khác gì chuyển phát nhanh?\nChuyển phát nhanh phù hợp với bưu kiện nhỏ, giá trị cước tính trên từng kiện. Chành xe phù hợp với hàng nặng, hàng cồng kềnh, hàng số lượng lớn, tính cước theo kg, theo khối hoặc theo chuyến.\n## Những điểm cần kiểm tra trước khi gửi\n- Địa chỉ và kho bãi rõ ràng ở đầu gửi và đầu nhận\n- Báo giá ghi rõ cước đã gồm hay chưa gồm VAT, bốc xếp, bảo hiểm\n- Có biên nhận hoặc hợp đồng ghi loại hàng, số kiện, trọng lượng\n- Có quy định bồi thường khi hàng mất mát, hư hỏng\n- Thời gian giao dự kiến và cách liên hệ để hỏi hành trình\n## Nên gửi hàng ghép hay nguyên chuyến?\nHàng chưa đủ một xe thì [gửi hàng ghép, hàng lẻ](/dich-vu/gui-hang-ghep-hang-le-bac-nam/) giúp tiết kiệm chi phí. Hàng đủ tải, cần giao gấp hoặc giá trị cao thì nên [thuê xe tải nguyên chuyến](/dich-vu/thue-xe-tai-nguyen-chuyen-bac-nam/).\n## Vận Tải Bắc Nam nhận hàng ở đâu?\nVận Tải Bắc Nam có kho bãi tại TP.HCM, Đà Nẵng và Hà Nội, có hợp đồng và hóa đơn VAT. Xem [bảng giá cước](/#bang-gia) hoặc [gửi yêu cầu báo giá](/lien-he/).\nĐọc tiếp: [cước vận chuyển hàng Bắc Nam](/cuoc-van-chuyen-hang-bac-nam/) và [giấy tờ cần có khi gửi hàng](/thu-tuc-gui-hang-bac-nam-can-giay-to-gi/).\nVận Tải Bắc Nam nhận [vận chuyển hàng Bắc Nam](/) và [vận chuyển hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/) có hợp đồng, hóa đơn VAT.",
		),
		array(
			'slug'    => 'cuoc-van-chuyen-hang-bac-nam',
			'title'   => 'Cước vận chuyển hàng Bắc Nam: cách tính và mẹo tiết kiệm',
			'image'   => 'van-tai/kho-bai-van-tai-bac-nam.webp',
			'tags'    => array( 'cước vận chuyển', 'bảng giá' ),
			'excerpt' => 'Cước vận chuyển hàng Bắc Nam tính theo kg, khối hoặc chuyến. Sài Gòn – Hà Nội từ 1.800 đ/kg, có ví dụ tính tiền và cách tiết kiệm chi phí.',
			'content' => "Cước vận chuyển hàng Bắc Nam được tính theo ba cách: theo kg với hàng nặng, theo khối (m³) với hàng nhẹ cồng kềnh, và theo chuyến khi thuê nguyên xe.\n## Mức cước tham khảo tuyến chính\n| Tuyến | Theo kg | Theo khối |\n| Sài Gòn đi Hà Nội | 1.800 – 2.300 đ/kg | 350.000 – 400.000 đ/m³ |\n| Hà Nội đi Sài Gòn | 1.100 – 1.200 đ/kg | 250.000 – 300.000 đ/m³ |\nGiá theo kg áp dụng cho lô từ 500 kg đến 7 tấn. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa. Các tuyến khác xem tại [bảng giá cước](/#bang-gia).\n## Ví dụ tính cước\nLô hàng nặng 3 tấn từ Sài Gòn ra Hà Nội áp mức thấp: 3.000 kg × 1.800 đ = 5.400.000 đ.\nLô hàng cồng kềnh 5 khối cùng tuyến áp mức cho lô 1 – 10 khối: 5 × 400.000 đ = 2.000.000 đ.\nĐây là số tính tham khảo, giá chính thức theo báo giá của từng lô hàng.\n## Cách tiết kiệm cước\n- Đóng gói gọn, hạn chế khoảng trống trong thùng\n- Gom đơn để đạt mốc khối lượng có giá tốt hơn\n- Mang hàng đến kho nếu thuận tiện\n- Gửi sớm, tránh yêu cầu giao gấp\nXem thêm [cách tính trọng lượng và thể tích hàng hóa](/cach-tinh-trong-luong-va-the-tich-hang-hoa/).\nTheo tuyến: [gửi hàng Sài Gòn đi Hải Phòng](/gui-hang-sai-gon-di-hai-phong/), [gửi hàng Bình Dương đi Hà Nội](/gui-hang-binh-duong-di-ha-noi/).\nXem tổng quan dịch vụ [vận chuyển hàng Bắc Nam](/) và cước [gửi hàng đi đường bộ](/dich-vu/van-chuyen-hang-duong-bo/).",
		),
		array(
			'slug'    => 'gui-hang-sai-gon-di-hai-phong',
			'title'   => 'Gửi hàng Sài Gòn đi Hải Phòng: thời gian và giá cước',
			'image'   => 'van-tai/doi-xe-tai-van-tai-bac-nam.webp',
			'tags'    => array( 'Sài Gòn – Hải Phòng', 'gửi hàng' ),
			'excerpt' => 'Gửi hàng Sài Gòn đi Hải Phòng khoảng 3–4 ngày, cước tham khảo 2.000 – 2.300 đ/kg hoặc 400.000 – 450.000 đ/khối. Xem ví dụ tính và đồ cần chuẩn bị.',
			'content' => "Gửi hàng từ Sài Gòn (TP.HCM) đi Hải Phòng bằng đường bộ dự kiến mất khoảng 3–4 ngày.\n## Giá cước tham khảo\n| Chiều | Hàng nặng | Hàng nhẹ cồng kềnh |\n| Sài Gòn đi Hải Phòng | 2.000 – 2.300 đ/kg | 400.000 – 450.000 đ/m³ |\n| Hải Phòng về Sài Gòn | 1.200 – 1.300 đ/kg | 280.000 – 320.000 đ/m³ |\nGiá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa. Thuê xe nguyên chuyến báo giá theo chuyến.\n## Ví dụ\nLô hàng 1 tấn đi Hải Phòng áp mức 2.300 đ/kg, cước tham khảo là 2.300.000 đ.\n## Cần chuẩn bị gì?\n- Loại hàng, số kiện, trọng lượng hoặc kích thước\n- Địa chỉ lấy hàng và giao hàng\n- Chứng từ nguồn gốc hàng hóa, xem [giấy tờ cần có](/thu-tuc-gui-hang-bac-nam-can-giay-to-gi/)\n## Đặt chuyến\n[Gửi yêu cầu báo giá](/lien-he/) kèm thông tin hàng để được xác nhận giá và lịch xe.\nXem thêm [cách tính cước vận chuyển hàng Bắc Nam](/cuoc-van-chuyen-hang-bac-nam/).\nCác tuyến khác như Bắc Ninh, Hưng Yên, Nghệ An, xem [vận chuyển hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/).",
		),
		array(
			'slug'    => 'gui-hang-binh-duong-di-ha-noi',
			'title'   => 'Gửi hàng Bình Dương đi Hà Nội cho xưởng và doanh nghiệp',
			'image'   => 'van-tai/van-chuyen-hang-khu-cong-nghiep.webp',
			'tags'    => array( 'Bình Dương – Hà Nội', 'hàng doanh nghiệp' ),
			'excerpt' => 'Gửi hàng Bình Dương đi Hà Nội khoảng 2–3 ngày, cước 1.800 – 2.300 đ/kg. Hàng ghép hoặc nguyên chuyến cho xưởng, doanh nghiệp, có hóa đơn VAT.',
			'content' => "Khu vực Bình Dương (nay thuộc TP.HCM) có nhiều xưởng cần chuyển hàng ra miền Bắc. Tuyến Bình Dương – Hà Nội đi đường bộ dự kiến 2–3 ngày.\n## Giá cước tham khảo\nHàng nặng 1.800 – 2.300 đ/kg. Hàng tính theo khối vui lòng liên hệ để được báo giá. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa.\n## Chọn hình thức gửi\n- Lô nhỏ, không gấp: [gửi hàng ghép](/dich-vu/gui-hang-ghep-hang-le-bac-nam/)\n- Đủ tải hoặc giao theo lịch sản xuất: [thuê xe nguyên chuyến](/dich-vu/thue-xe-tai-nguyen-chuyen-bac-nam/)\n- Máy móc, hàng quá khổ: [vận chuyển máy móc](/dich-vu/van-chuyen-may-moc-hang-qua-kho/)\n## Chứng từ cho doanh nghiệp\n- Hóa đơn GTGT hoặc phiếu xuất kho\n- Hợp đồng mua bán nếu có\n- Danh sách kiện hàng và thông tin người nhận\n## Lưu ý khi giao nhận\nĐóng kiện chắc, dán nhãn người nhận trên từng kiện và đối chiếu số kiện khi giao. [Gửi yêu cầu báo giá](/lien-he/) để được tư vấn lịch xe.\nXem thêm [cách tính cước vận chuyển hàng Bắc Nam](/cuoc-van-chuyen-hang-bac-nam/).\nThời gian và cước từ TP.HCM, Đồng Nai, Đà Nẵng có tại trang [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/).",
		),
		array(
			'slug'    => 'cach-dong-goi-hang-de-vo-gui-bac-nam',
			'title'   => 'Cách đóng gói hàng dễ vỡ khi gửi xe Bắc Nam',
			'image'   => 'van-tai/dong-thung-go-hang-de-vo.webp',
			'tags'    => array( 'đóng gói', 'hàng dễ vỡ' ),
			'excerpt' => 'Cách đóng gói hàng dễ vỡ gửi xe Bắc Nam: vật liệu chèn lót, các bước đóng thùng, lưu ý cho kính, gốm, thiết bị điện tử và chất lỏng.',
			'content' => "Hàng đi tuyến Bắc Nam trải qua vài ngày trên đường và nhiều lần bốc xếp. Với hàng dễ vỡ, đóng gói đúng là bước quan trọng nhất.\n## Vật liệu nên dùng\n- Thùng carton nhiều lớp hoặc thùng gỗ\n- Màng xốp hơi, mút xốp, giấy vụn để chèn\n- Băng keo bản rộng, dây đai\n## Các bước đóng gói\n- Bọc riêng từng món, không để các món chạm nhau\n- Lót một lớp chèn dưới đáy thùng\n- Lấp kín khoảng trống để đồ không xê dịch khi lắc\n- Dán kín, gia cố các góc và đáy thùng\n- Ghi rõ hàng dễ vỡ và chiều đặt thùng\n## Hàng kính, gốm, thiết bị\nKính và tranh khổ lớn nên đóng khung gỗ. Thiết bị điện tử nên giữ hộp và xốp gốc nếu còn. Chai lọ chứa chất lỏng cần niêm phong nắp và bọc chống rò rỉ.\n## Trước khi giao cho nhà xe\nChụp ảnh tình trạng hàng, khai đúng giá trị và cân nhắc mua bảo hiểm với hàng giá trị cao. [Liên hệ Vận Tải Bắc Nam](/lien-he/) nếu cần tư vấn đóng gói.\nGửi đồ trong nhà? Xem [gửi đồ nội thất Bắc Nam](/gui-do-noi-that-bac-nam/).\nHàng dễ vỡ nên đi [vận chuyển hàng đường bộ](/dich-vu/van-chuyen-hang-duong-bo/) để được giao tận nơi, không phải trung chuyển qua ga tàu.",
		),
		array(
			'slug'    => 'gui-do-noi-that-bac-nam',
			'title'   => 'Gửi đồ nội thất, đồ gia dụng Bắc Nam cần lưu ý gì?',
			'image'   => 'van-tai/boc-xep-do-noi-that.webp',
			'tags'    => array( 'nội thất', 'chuyển nhà' ),
			'excerpt' => 'Gửi đồ nội thất Bắc Nam: cách tháo lắp, bọc giường tủ bàn ghế, chuẩn bị tủ lạnh, máy giặt và đo số khối để ước tính cước trước khi gửi.',
			'content' => "Đồ nội thất và đồ gia dụng thường nhẹ so với kích thước, nên cước hay được tính theo khối (m³).\n## Chuẩn bị giường, tủ, bàn ghế\n- Tháo rời phần tháo được, gom ốc vít vào túi và ghi nhãn\n- Bọc góc cạnh bằng mút xốp, quấn màng PE chống trầy\n- Kính, gương tháo riêng và đóng khung\n## Tủ lạnh, máy giặt\nTủ lạnh nên rút điện, xả đá và lau khô trước khi gửi, giữ ở tư thế đứng. Máy giặt cần xả hết nước và cố định lồng giặt nếu có chốt đi kèm.\n## Đo khối để ước tính cước\nLấy dài × rộng × cao của từng món rồi cộng lại. Một tủ dài 1,6 m, sâu 0,6 m, cao 2 m chiếm 1,92 m³. Xem [cách tính thể tích](/cach-tinh-trong-luong-va-the-tich-hang-hoa/) và [bảng giá cước](/#bang-gia).\n## Khi chuyển cả nhà\nNếu đồ nhiều, dịch vụ [chuyển nhà trọn gói Bắc Nam](/dich-vu/chuyen-nha-tron-goi-bac-nam/) gồm đóng gói, vận chuyển và sắp xếp tại nơi ở mới.\nCó đồ dễ vỡ? Xem [cách đóng gói hàng dễ vỡ](/cach-dong-goi-hang-de-vo-gui-bac-nam/).\nChuyển đồ ra Hà Nội, xem [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/); gửi giữa các tỉnh khác, xem [vận chuyển hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/).",
		),
		array(
			'slug'    => 'gui-hang-da-nang-di-ha-noi',
			'title'   => 'Gửi hàng Đà Nẵng đi Hà Nội: thời gian, cước và lưu ý',
			'image'   => 'van-tai/chanh-xe-ha-noi-da-nang-tphcm.webp',
			'tags'    => array( 'Đà Nẵng', 'Hà Nội' ),
			'excerpt' => 'Gửi hàng Đà Nẵng đi Hà Nội mất khoảng 1–2 ngày bằng xe tải. Cách tính cước, chọn gửi ghép hay nguyên chuyến, giao tận nơi tại Hà Nội và giấy tờ cần có.',
			'content' => "Gửi hàng Đà Nẵng đi Hà Nội bằng xe tải thường mất khoảng 1–2 ngày. Vận Tải Bắc Nam có kho tại Đà Nẵng và Hà Nội, nhận hàng ghép, hàng lẻ và xe nguyên chuyến trên tuyến này.
## Thời gian vận chuyển
Tuyến Đà Nẵng – Hà Nội mất khoảng 1–2 ngày bằng đường bộ. Thời gian thực tế phụ thuộc hình thức gửi, lịch gom hàng và địa chỉ giao tại Hà Nội. Thời gian giao dự kiến được báo khi nhận hàng.
## Cước gửi hàng Đà Nẵng đi Hà Nội
Cước tuyến này được báo theo từng lô hàng. Hàng nặng, nhỏ gọn tính theo kg; hàng nhẹ, cồng kềnh tính theo khối (m³). Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa. Xem [cách tính trọng lượng và thể tích](/cach-tinh-trong-luong-va-the-tich-hang-hoa/) để ước lượng trước.
## Gửi ghép hay thuê xe nguyên chuyến?
- Hàng vài trăm kg đến vài tấn: [gửi hàng ghép](/dich-vu/gui-hang-ghep-hang-le-bac-nam/) để chia chi phí chuyến xe.
- Hàng đủ tải, cần giao gấp hoặc giao thẳng tới kho: [thuê xe tải nguyên chuyến](/dich-vu/thue-xe-tai-nguyen-chuyen-bac-nam/).
## Giao hàng tại Hà Nội
Người nhận có thể lấy hàng tại kho Hà Nội hoặc được giao tận nơi trong nội thành và ngoại thành. Nhiều tuyến phố nội thành hạn chế giờ xe tải, nên báo trước giờ nhận và đường vào với hàng cồng kềnh.
## Giấy tờ cần chuẩn bị
Thông tin người gửi, người nhận và chứng từ nguồn gốc hàng như hóa đơn, phiếu xuất kho hoặc hợp đồng mua bán. Xem [thủ tục gửi hàng Bắc Nam](/thu-tuc-gui-hang-bac-nam-can-giay-to-gi/).
## Đóng gói trước khi gửi
Hàng dễ vỡ cần bọc riêng từng món và chèn kín thùng. Xem [cách đóng gói hàng dễ vỡ](/cach-dong-goi-hang-de-vo-gui-bac-nam/).
Thời gian và cước từ TP.HCM, Bình Dương, Đồng Nai có tại [vận chuyển hàng đi Hà Nội](/tuyen-van-chuyen/van-chuyen-hang-di-ha-noi/). [Gửi yêu cầu báo giá](/lien-he/) kèm loại hàng, khối lượng và địa chỉ giao để nhận giá tuyến Đà Nẵng – Hà Nội.",
		),
		array(
			'slug'    => 'cach-giam-cuoc-gui-hang-lien-tinh',
			'title'   => 'Cách giảm cước gửi hàng liên tỉnh: 6 mẹo cho shop và doanh nghiệp',
			'image'   => 'van-tai/phan-loai-hang-gui-lien-tinh.webp',
			'tags'    => array( 'cước vận chuyển', 'liên tỉnh' ),
			'excerpt' => '6 cách giảm cước gửi hàng liên tỉnh: gom lô lớn để hưởng mức giá thấp, đóng gói gọn giảm số khối, gửi ghép, đi đường sắt với hàng nặng và nhận hàng tại kho.',
			'content' => "Cước gửi hàng liên tỉnh phụ thuộc tuyến, trọng lượng hoặc số khối, loại hàng và việc lấy, giao tận nơi. Hiểu cách tính cước giúp bạn giảm chi phí mà không phải hy sinh an toàn của hàng.
## 1. Gom hàng thành lô lớn hơn
Giá theo kg áp dụng cho lô từ 500 kg đến 7 tấn: lô đến 2,5 tấn tính mức cao, lô từ 2,6 tấn tính mức thấp. Giá theo khối cũng vậy: lô 1 – 10 khối tính mức cao, lô từ 11 khối tính mức thấp. Gom nhiều đơn nhỏ thành một chuyến có thể đưa lô hàng sang mức giá thấp hơn.
## 2. Đóng gói gọn để giảm số khối
Hàng nhẹ, cồng kềnh bị tính theo khối. Tháo rời đồ lắp ráp, chọn thùng vừa với hàng và xếp chồng được giúp giảm thể tích phải trả. Xem [cách tính trọng lượng và thể tích](/cach-tinh-trong-luong-va-the-tich-hang-hoa/).
## 3. Gửi ghép khi hàng chưa đủ xe
Hàng vài trăm kg đến vài tấn nên [gửi hàng ghép](/dich-vu/gui-hang-ghep-hang-le-bac-nam/) để chia chi phí chuyến xe với các chủ hàng khác, thay vì thuê nguyên xe.
## 4. Chọn đường sắt với hàng nặng, không gấp
Hàng rất nặng, số lượng lớn và có thể chờ thêm khoảng một ngày thường tiết kiệm hơn khi đi [đường sắt](/dich-vu/van-chuyen-hang-bac-nam-bang-duong-sat/). Hàng cần nhanh hoặc cần giao tận nơi vẫn nên đi [đường bộ](/dich-vu/van-chuyen-hang-duong-bo/).
## 5. Mang hàng đến kho hoặc nhận tại kho
Lấy hàng và giao tận nơi phát sinh thêm phí bốc xếp, trung chuyển. Nếu thuận tiện, mang hàng đến kho và để người nhận lấy tại kho TP.HCM, Đà Nẵng hoặc Hà Nội.
## 6. Lên kế hoạch cho chiều hàng về
Chiều Hà Nội – Sài Gòn có giá tham khảo 1.100 – 1.200 đ/kg, thấp hơn chiều Sài Gòn – Hà Nội 1.800 – 2.300 đ/kg. Nếu có hàng hai chiều, nên tận dụng chiều về.
## Đừng tiết kiệm sai chỗ
Khai đúng giá trị hàng và đóng gói kỹ hàng dễ vỡ, vì mức bồi thường khi mất mát, hư hỏng được ghi rõ trong hợp đồng. Hàng giá trị cao nên mua bảo hiểm.
Xem các tuyến và hình thức gửi tại [vận chuyển hàng liên tỉnh](/dich-vu/van-chuyen-hang-lien-tinh/) và [bảng giá cước](/#bang-gia), hoặc [gửi yêu cầu báo giá](/lien-he/).",
		),
	),
);
