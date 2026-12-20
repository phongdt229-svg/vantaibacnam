<?php
/**
 * Dữ liệu cho "Nhập nội dung mẫu". Cú pháp content: "## " tiêu đề, "- " danh sách, còn lại là đoạn văn.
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
			'content' => "## Vận tải Bắc Nam gồm những hình thức nào?\nVận tải Bắc Nam là việc vận chuyển hàng hóa giữa các tỉnh miền Bắc, miền Trung và miền Nam, chủ yếu bằng xe tải đường bộ và tàu hỏa. Chọn đúng hình thức giúp bạn trả đúng phần cước cần trả và chủ động thời gian nhận hàng.\n- [Gửi hàng ghép, hàng lẻ Bắc Nam](/dich-vu/gui-hang-ghep-hang-le-bac-nam/): hàng chưa đủ một xe, trả cước theo kg hoặc theo khối.\n- [Thuê xe tải nguyên chuyến Bắc Nam](/dich-vu/thue-xe-tai-nguyen-chuyen-bac-nam/): hàng đủ tải, cần giao gấp hoặc giao thẳng tới kho.\n- [Vận chuyển hàng Bắc Nam bằng đường sắt](/dich-vu/van-chuyen-hang-bac-nam-bang-duong-sat/): hàng nặng, số lượng lớn, không quá gấp.\n- [Vận chuyển xe máy, ô tô Bắc Nam](/dich-vu/van-chuyen-xe-may-o-to-bac-nam/): xe được bọc lót, nhận tại kho hoặc giao tận nơi.\n- [Vận chuyển máy móc, hàng quá khổ](/dich-vu/van-chuyen-may-moc-hang-qua-kho/): khảo sát trước để chọn xe và cách chằng buộc.\n- [Chuyển nhà trọn gói Bắc Nam](/dich-vu/chuyen-nha-tron-goi-bac-nam/): đóng gói, vận chuyển và sắp xếp tại nơi ở mới.\n## Cước vận tải Bắc Nam phụ thuộc vào yếu tố nào?\nHai lô hàng cùng tuyến vẫn có thể có mức cước khác nhau. Khi báo giá, nhà xe xét các yếu tố sau:\n- Trọng lượng và thể tích: hàng nặng tính theo kg hoặc tấn, hàng cồng kềnh tính theo khối. Xem [cách tính trọng lượng và thể tích hàng hóa](/cach-tinh-trong-luong-va-the-tich-hang-hoa/).\n- Điểm nhận và điểm giao: giao tại kho khác với lấy hàng, giao hàng tận nơi.\n- Loại hàng: hàng dễ vỡ, quá khổ hoặc giá trị cao cần đóng gói và phương tiện riêng.\n- Hình thức gửi: hàng ghép chia sẻ chi phí chuyến xe, nguyên chuyến báo giá theo xe.\n## Thời gian vận chuyển các tuyến Bắc Nam chính\n- [Chành xe Sài Gòn – Hà Nội](/tuyen-van-chuyen/chanh-xe-sai-gon-ha-noi/): khoảng 2–3 ngày bằng đường bộ, 3–4 ngày bằng đường sắt.\n- [Gửi hàng Hà Nội – TP.HCM](/tuyen-van-chuyen/gui-hang-ha-noi-tphcm/): khoảng 2–3 ngày bằng đường bộ.\n- [Gửi hàng TP.HCM đi Đà Nẵng](/tuyen-van-chuyen/gui-hang-tphcm-di-da-nang/): khoảng 1–2 ngày bằng đường bộ.\nNếu còn phân vân giữa hai phương tiện, xem bài [so sánh vận chuyển đường bộ và đường sắt tuyến Bắc Nam](/so-sanh-van-chuyen-duong-bo-va-duong-sat-bac-nam/).\n## Cần cung cấp gì để nhận báo giá nhanh?\nBạn chuẩn bị loại hàng, trọng lượng hoặc kích thước, điểm nhận, điểm giao và thời gian cần hàng tới nơi. Doanh nghiệp nên có sẵn chứng từ nguồn gốc, xem [giấy tờ cần có khi gửi hàng Bắc Nam](/thu-tuc-gui-hang-bac-nam-can-giay-to-gi/). Sau đó [gửi yêu cầu báo giá cho Vận Tải Bắc Nam](/lien-he/) hoặc gọi hotline.",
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
			'image'   => 'main-home/service-img.png',
			'excerpt' => 'Vận chuyển hàng ghép, hàng lẻ tuyến Bắc Nam giá rẻ, tính cước theo kg hoặc theo khối.',
			'content' => "Gửi hàng ghép là hình thức nhiều khách hàng cùng chia sẻ một chuyến xe. Bạn chỉ trả cước cho phần trọng lượng hoặc thể tích hàng của mình, phù hợp khi hàng chưa đủ một xe, từ vài trăm kg đến vài tấn.\n## Khi nào nên gửi hàng ghép?\n- Hàng chưa đủ tải cho một xe riêng\n- Không cần giao gấp trong ngày\n- Muốn tiết kiệm chi phí vận chuyển\n## Cước tính như thế nào?\nHàng nặng, nhỏ gọn được tính theo kg hoặc tấn. Hàng nhẹ nhưng cồng kềnh được tính theo khối (m³). Nhà xe so sánh trọng lượng thực với trọng lượng quy đổi theo thể tích rồi áp dụng cách tính phù hợp.\n## Nhận và giao hàng\nHàng được nhận tại kho TP.HCM, Đà Nẵng, Hà Nội hoặc lấy tận nơi. Thời gian dự kiến tuyến Sài Gòn – Hà Nội là 2–3 ngày bằng đường bộ.",
		),
		array(
			'slug'    => 'thue-xe-tai-nguyen-chuyen-bac-nam',
			'title'   => 'Thuê xe tải nguyên chuyến',
			'image'   => 'main-home/service-img2.png',
			'excerpt' => 'Cho thuê xe tải 5 tấn, 8 tấn, 15 tấn và đầu kéo container chở hàng nguyên chuyến Bắc Nam.',
			'content' => "Thuê nguyên chuyến nghĩa là cả xe chỉ chở hàng của bạn và đi thẳng từ điểm nhận đến điểm giao, không trung chuyển hay ghép thêm hàng.\n## Các loại xe\n- Xe tải 5 tấn\n- Xe tải 8 tấn\n- Xe tải 15 tấn\n- Đầu kéo container\n## Khi nào nên thuê nguyên chuyến?\n- Hàng đủ tải hoặc gần đủ tải một xe\n- Hàng cần giao gấp, đúng lịch\n- Hàng giá trị cao, hạn chế bốc xếp nhiều lần\n- Cần giao thẳng tới kho hoặc công trình\n## Báo giá\nCước nguyên chuyến báo theo chuyến, dựa trên loại xe, điểm đi và điểm đến. Giá chưa gồm VAT, phí bốc xếp và bảo hiểm hàng hóa.",
		),
		array(
			'slug'    => 'van-chuyen-xe-may-o-to-bac-nam',
			'title'   => 'Vận chuyển xe máy, ô tô',
			'image'   => 'main-home/service-img3.png',
			'excerpt' => 'Vận chuyển xe máy và ô tô bằng xe lồng tuyến Bắc Nam, bọc lót kỹ, giao tận nơi.',
			'content' => "Xe máy được bọc lót bằng mút xốp, màng PE và cố định chắc chắn trên xe tải. Ô tô được chở bằng xe lồng chuyên dụng để tránh trầy xước trong suốt hành trình.\n## Cần chuẩn bị gì khi gửi xe máy?\n- Xả bớt xăng trong bình\n- Tháo gương và phụ kiện dễ gãy\n- Giấy đăng ký xe và giấy tờ tùy thân của người gửi\n## Nhận xe ở đâu?\nBạn có thể nhận xe tại kho TP.HCM, Đà Nẵng, Hà Nội hoặc yêu cầu giao tận nơi.",
		),
		array(
			'slug'    => 'van-chuyen-hang-bac-nam-bang-duong-sat',
			'title'   => 'Vận chuyển bằng đường sắt',
			'image'   => 'main-home/service-img4.png',
			'excerpt' => 'Vận chuyển hàng hóa Bắc Nam bằng đường sắt cho hàng nặng, số lượng lớn với chi phí tối ưu.',
			'content' => "Đường sắt phù hợp với hàng nặng, số lượng lớn và không quá gấp. Thời gian tuyến Sài Gòn – Hà Nội thường khoảng 3–4 ngày.\n## Ưu điểm\n- Chở được khối lượng lớn trong một chuyến\n- Lịch tàu ổn định, ít bị ảnh hưởng bởi tình trạng giao thông\n- Chi phí tối ưu cho hàng nặng\n## Giao nhận tận nơi\nXe tải trung chuyển nhận hàng từ kho của bạn tới ga và giao từ ga đến địa chỉ người nhận.",
		),
		array(
			'slug'    => 'van-chuyen-may-moc-hang-qua-kho',
			'title'   => 'Vận chuyển máy móc, hàng quá khổ',
			'image'   => 'home2-classic/service-thumb1.png',
			'excerpt' => 'Vận chuyển máy móc thiết bị, hàng quá khổ quá tải tuyến Bắc Nam.',
			'content' => "Máy móc, thiết bị và hàng quá khổ cần được khảo sát kích thước, trọng lượng trước để chọn phương tiện và phương án chằng buộc phù hợp.\n## Thông tin cần cung cấp\n- Kích thước dài, rộng, cao và trọng lượng\n- Hình ảnh thực tế của hàng\n- Điều kiện đường vào và thiết bị nâng hạ ở hai đầu\n- Thời gian cần giao\nSau khi có thông tin, bộ phận điều phối sẽ tư vấn phương án và báo giá theo chuyến.",
		),
		array(
			'slug'    => 'chuyen-nha-tron-goi-bac-nam',
			'title'   => 'Chuyển nhà trọn gói Bắc Nam',
			'image'   => 'home2-classic/service-thumb3.png',
			'excerpt' => 'Dịch vụ chuyển nhà, chuyển văn phòng trọn gói tuyến Bắc Nam.',
			'content' => "Dịch vụ trọn gói gồm đóng gói, bốc xếp, vận chuyển và sắp xếp đồ đạc tại nơi ở hoặc văn phòng mới.\n## Các bước thực hiện\n- Khảo sát và lập danh sách đồ đạc\n- Đóng gói, dán nhãn, bọc lót đồ dễ vỡ\n- Vận chuyển bằng xe tải kín\n- Bốc dỡ và sắp xếp tại điểm đến\n## Lưu ý\nBạn nên tự giữ giấy tờ quan trọng, tiền mặt và trang sức trong suốt quá trình chuyển nhà.",
		),
	),

	'vbn_route'       => array(
		array(
			'slug'    => 'chanh-xe-sai-gon-ha-noi',
			'title'   => 'Chành xe Sài Gòn – Hà Nội',
			'image'   => 'main-home/project-item-bg.png',
			'excerpt' => 'Chành xe Sài Gòn Hà Nội xuất bến hằng ngày, nhận hàng ghép, hàng lẻ và nguyên chuyến, giao tận nơi tại Hà Nội và các tỉnh phía Bắc.',
			'content' => "Tuyến Sài Gòn – Hà Nội mất khoảng 2–3 ngày bằng đường bộ hoặc 3–4 ngày bằng đường sắt. Xe xuất bến hằng ngày, nhận cả hàng ghép, hàng lẻ và nguyên chuyến.\n## Khu vực nhận và giao\n- Nhận hàng tại TP.HCM, Bình Dương, Đồng Nai\n- Giao tận nơi tại Hà Nội, Hải Phòng, Bắc Ninh và các tỉnh phía Bắc\n## Quy trình\nBáo giá theo kg hoặc khối, ký hợp đồng, nhận hàng, vận chuyển có theo dõi GPS và giao hàng kèm chứng từ.",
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
			'image'   => 'main-home/project-item-bg2.png',
			'excerpt' => 'Gửi hàng từ Hà Nội vào TP.HCM, Bình Dương, Đồng Nai bằng xe tải hoặc đường sắt, có hợp đồng và theo dõi hành trình.',
			'content' => "Gửi hàng từ Hà Nội vào TP.HCM mất khoảng 2–3 ngày bằng đường bộ. Hàng được nhận tại kho Hà Nội hoặc lấy tận nơi.\n## Khu vực giao\n- TP.HCM\n- Bình Dương\n- Đồng Nai\n## Chứng từ\nMỗi lô hàng có hợp đồng vận chuyển, hóa đơn VAT theo yêu cầu và được theo dõi hành trình trên toàn tuyến.",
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
			'image'   => 'main-home/project-item-bg3.png',
			'excerpt' => 'Chành xe đi Đà Nẵng và miền Trung: nhận hàng tại TP.HCM, giao nhanh 1–2 ngày, giá cước cạnh tranh.',
			'content' => "Tuyến TP.HCM – Đà Nẵng mất khoảng 1–2 ngày bằng đường bộ, phục vụ hàng đi Đà Nẵng và các tỉnh miền Trung.\n## Hình thức gửi\n- Hàng ghép, hàng lẻ tính theo kg hoặc khối\n- Xe tải nguyên chuyến báo giá theo chuyến\n## Nhận hàng\nNgười nhận có thể lấy hàng tại kho Đà Nẵng hoặc yêu cầu giao tận nơi.",
			'meta'    => array(
				'vbn_from'     => 'TP.HCM',
				'vbn_to'       => 'Đà Nẵng, miền Trung',
				'vbn_duration' => '1 – 2 ngày',
				'vbn_type'     => 'Xe tải',
			),
		),
	),

	'vbn_team'        => $team,
	'vbn_testimonial' => $reviews,

	'post'            => array(
		array(
			'slug'    => 'so-sanh-van-chuyen-duong-bo-va-duong-sat-bac-nam',
			'title'   => 'So sánh vận chuyển đường bộ và đường sắt tuyến Bắc Nam',
			'image'   => 'main-home/blog-thumb4.png',
			'tags'    => array( 'đường sắt', 'đường bộ' ),
			'excerpt' => 'Đường bộ nhanh và linh hoạt hơn, đường sắt hợp với hàng nặng, số lượng lớn.',
			'content' => "Đường bộ phù hợp khi cần giao nhanh và giao tận nơi, tuyến Sài Gòn – Hà Nội khoảng 2–3 ngày. Đường sắt phù hợp với hàng nặng, số lượng lớn và không quá gấp, thời gian khoảng 3–4 ngày.\n## Khi nào chọn đường bộ?\n- Hàng ghép, hàng lẻ\n- Cần giao tận cửa, hạn chế trung chuyển\n- Cần xuất hàng linh hoạt theo ngày\n## Khi nào chọn đường sắt?\n- Hàng nặng, khối lượng lớn\n- Có thể chờ thêm khoảng một ngày\n- Ưu tiên tối ưu chi phí\nNếu chưa chắc nên chọn hình thức nào, hãy gửi thông tin hàng hóa để được tư vấn.",
		),
		array(
			'slug'    => 'cach-tinh-trong-luong-va-the-tich-hang-hoa',
			'title'   => 'Cách tính trọng lượng và thể tích hàng hóa khi gửi xe tải',
			'image'   => 'main-home/blog-thumb3.png',
			'tags'    => array( 'cước vận chuyển', 'hàng ghép' ),
			'excerpt' => 'Cách đo số khối và vì sao hàng nhẹ cồng kềnh lại tính cước theo m³.',
			'content' => "Thể tích hàng (m³) bằng chiều dài × chiều rộng × chiều cao, đều tính bằng mét. Hàng nặng tính cước theo kg hoặc tấn, hàng nhẹ cồng kềnh tính theo khối.\n## Ví dụ tính số khối\nMột thùng hàng dài 1,2 m, rộng 0,8 m, cao 1 m có thể tích 1,2 × 0,8 × 1 = 0,96 m³. Nếu gửi 10 thùng, tổng thể tích là 9,6 m³.\n## Vì sao có hai cách tính?\nXe tải bị giới hạn cả về tải trọng lẫn không gian thùng xe. Hàng như thùng xốp hay bông cách nhiệt rất nhẹ nhưng chiếm nhiều chỗ, nên nhà xe so sánh trọng lượng thực với trọng lượng quy đổi theo thể tích.\n## Mẹo giảm cước\n- Đóng gói gọn, hạn chế khoảng trống trong thùng\n- Tháo rời đồ nội thất nếu có thể\n- Dùng thùng cùng kích thước để dễ xếp chồng",
		),
		array(
			'slug'    => 'thu-tuc-gui-hang-bac-nam-can-giay-to-gi',
			'title'   => 'Thủ tục gửi hàng Bắc Nam cần giấy tờ gì?',
			'image'   => 'main-home/blog-thumb2.png',
			'tags'    => array( 'giấy tờ', 'hóa đơn VAT' ),
			'excerpt' => 'Danh sách giấy tờ cho cá nhân và doanh nghiệp khi gửi hàng tuyến Bắc Nam.',
			'content' => "Người gửi cần cung cấp thông tin liên hệ, giấy tờ tùy thân và chứng từ chứng minh nguồn gốc hàng hóa như hóa đơn, phiếu xuất kho hoặc hợp đồng mua bán.\n## Với khách hàng cá nhân\n- Giấy tờ tùy thân của người gửi\n- Họ tên, số điện thoại, địa chỉ người nhận\n- Giấy đăng ký xe nếu gửi xe máy, ô tô\n## Với doanh nghiệp\n- Hóa đơn GTGT hoặc phiếu xuất kho\n- Hợp đồng mua bán (nếu có)\n- Hợp đồng vận chuyển ký với nhà xe\nHàng số lượng lớn nên có hóa đơn GTGT đi kèm để tránh bị xử phạt khi lưu thông trên đường.",
		),
		array(
			'slug'    => 'gui-hang-tu-sai-gon-ra-ha-noi-mat-bao-lau',
			'title'   => 'Gửi hàng từ Sài Gòn ra Hà Nội mất bao lâu?',
			'image'   => 'main-home/blog-thumb.png',
			'tags'    => array( 'Sài Gòn – Hà Nội', 'thời gian giao hàng' ),
			'excerpt' => 'Đường bộ khoảng 2–3 ngày, đường sắt khoảng 3–4 ngày. Những yếu tố nào làm thời gian thay đổi?',
			'content' => "Gửi hàng từ Sài Gòn (TP.HCM) ra Hà Nội bằng đường bộ thường mất khoảng 2–3 ngày, bằng đường sắt khoảng 3–4 ngày.\n## Yếu tố ảnh hưởng đến thời gian\n- Hình thức gửi: nguyên chuyến đi thẳng, hàng ghép cần thời gian gom và phân hàng\n- Loại hàng: hàng quá khổ cần chuẩn bị phương án riêng\n- Lịch xuất xe và địa điểm giao cuối cùng\n- Thời tiết và tình trạng giao thông\n## Làm sao để hàng đi nhanh hơn?\n- Đóng gói và dán nhãn sẵn trước khi xe đến\n- Chuẩn bị đủ chứng từ hàng hóa\n- Chọn xe nguyên chuyến nếu cần giao gấp",
		),
	),
);
