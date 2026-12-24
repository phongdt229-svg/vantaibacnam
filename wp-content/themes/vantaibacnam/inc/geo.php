<?php
/**
 * GEO: dữ liệu cho trợ lý AI đọc – hồ sơ doanh nghiệp, bảng giá dạng schema và /llms.txt.
 * Lấy thẳng từ Tùy biến và nội dung đang đăng nên không phải sửa hai nơi.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Hồ sơ doanh nghiệp dùng chung cho mọi trang. */
function vbn_schema_business() {
	$home  = home_url( '/' );
	$phone = preg_replace( '/^0/', '+84', preg_replace( '/[^0-9+]/', '', vbn_opt( 'phone' ) ) );
	$areas = array_values( array_filter( array_map( 'trim', preg_split( '/[–,|]|\s-\s/u', vbn_opt( 'areas' ) ) ) ) );

	$business = array(
		'@type'        => 'LocalBusiness',
		'@id'          => $home . '#business',
		'name'         => get_bloginfo( 'name' ),
		'url'          => $home,
		'description'  => vbn_opt( 'seo_description' ),
		'logo'         => VBN_URL . '/assets/images/logo-vantaibacnam.webp',
		'image'        => VBN_URL . '/assets/images/van-tai/van-tai-bac-nam-og.jpg',
		'telephone'    => $phone,
		'email'        => vbn_opt( 'email' ),
		'address'      => array(
			'@type'          => 'PostalAddress',
			'streetAddress'  => vbn_opt( 'address' ),
			'addressRegion'  => vbn_opt( 'city' ),
			'addressCountry' => 'VN',
		),
		'areaServed'   => $areas ? $areas : 'Việt Nam',
		'contactPoint' => array(
			'@type'             => 'ContactPoint',
			'telephone'         => $phone,
			'contactType'       => 'customer service',
			'availableLanguage' => 'vi',
		),
	);

	$same = array_values( array_filter( array( vbn_opt( 'facebook' ), vbn_opt( 'x' ), vbn_opt( 'pinterest' ), vbn_opt( 'instagram' ) ) ) );
	if ( $same ) {
		$business['sameAs'] = $same;
	}
	return $business;
}

/** "1.800 – 2.300" → khoảng giá; ô "Liên hệ" trả về null. */
function vbn_price_spec( $text, $unit, $unit_name ) {
	if ( ! preg_match_all( '/\d[\d.]*/', $text, $match ) ) {
		return null;
	}
	$numbers = array_map(
		static function ( $n ) {
			return (int) str_replace( '.', '', $n );
		},
		$match[0]
	);
	return array(
		'@type'                 => 'UnitPriceSpecification',
		'minPrice'              => min( $numbers ),
		'maxPrice'              => max( $numbers ),
		'priceCurrency'         => 'VND',
		'unitCode'              => $unit,
		'unitText'              => $unit_name,
		'valueAddedTaxIncluded' => false,
	);
}

/** Bảng giá cước của trang chủ dưới dạng OfferCatalog. */
function vbn_schema_prices( $business_id ) {
	$offers = array();
	foreach ( vbn_lines( 'price_rows', 4 ) as $row ) {
		$specs = array_values( array_filter( array( vbn_price_spec( $row[1], 'KGM', 'kg' ), vbn_price_spec( $row[2], 'MTQ', 'm³' ) ) ) );
		if ( $specs ) {
			$offers[] = array(
				'@type'              => 'Offer',
				'priceSpecification' => $specs,
				'itemOffered'        => array(
					'@type'    => 'Service',
					'name'     => 'Vận chuyển hàng ' . $row[0],
					'provider' => array( '@id' => $business_id ),
				),
			);
		}
	}
	return $offers ? array(
		'@type'           => 'OfferCatalog',
		'name'            => vbn_opt( 'price_title' ),
		'itemListElement' => $offers,
	) : array();
}

/* ---------- /llms.txt ---------- */

add_action( 'template_redirect', 'vbn_llms_txt', 0 );
function vbn_llms_txt() {
	$path = trim( (string) $GLOBALS['wp']->request, '/' );
	if ( 'llms.txt' !== $path ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex' );
	echo vbn_llms_content(); // phpcs:ignore WordPress.Security.EscapeOutput -- văn bản thuần.
	exit;
}

function vbn_llms_content() {
	$plain = static function ( $text ) {
		return trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' ) ) );
	};

	$out  = '# ' . $plain( get_bloginfo( 'name' ) ) . "\n\n";
	$out .= '> ' . $plain( vbn_opt( 'seo_description' ) ) . "\n\n";
	$out .= "## Liên hệ\n\n";
	foreach ( array( 'Hotline' => 'phone', 'Email' => 'email', 'Địa chỉ' => 'address', 'Khu vực hoạt động' => 'areas' ) as $label => $key ) {
		if ( vbn_opt( $key ) ) {
			$out .= '- ' . $label . ': ' . $plain( vbn_opt( $key ) ) . "\n";
		}
	}

	$rows = vbn_lines( 'price_rows', 4 );
	if ( $rows ) {
		$out .= "\n## " . $plain( vbn_opt( 'price_title' ) ) . "\n\n| Tuyến | đ/kg | đ/khối | Thời gian |\n| --- | --- | --- | --- |\n";
		foreach ( $rows as $row ) {
			$out .= '| ' . implode( ' | ', array_map( $plain, $row ) ) . " |\n";
		}
		$out .= "\n" . $plain( vbn_opt( 'price_note' ) ) . "\n";
	}

	foreach ( array( 'vbn_service' => 'Dịch vụ', 'vbn_route' => 'Tuyến vận chuyển', 'post' => 'Cẩm nang' ) as $type => $label ) {
		$posts = get_posts(
			array(
				'post_type'    => $type,
				'numberposts'  => 20,
				'has_password' => false,
				'orderby'      => 'post' === $type ? 'date' : 'menu_order',
				'order'        => 'post' === $type ? 'DESC' : 'ASC',
			)
		);
		if ( $posts ) {
			$out .= "\n## " . $label . "\n\n";
			foreach ( $posts as $item ) {
				$out .= '- [' . $plain( $item->post_title ) . '](' . get_permalink( $item ) . ')' . ( $item->post_excerpt ? ': ' . $plain( $item->post_excerpt ) : '' ) . "\n";
			}
		}
	}

	$faqs = vbn_faqs();
	if ( $faqs ) {
		$out .= "\n## " . $plain( vbn_opt( 'faq_title' ) ) . "\n";
		foreach ( $faqs as $faq ) {
			$out .= "\n### " . $plain( $faq[0] ) . "\n\n" . $plain( $faq[1] ) . "\n";
		}
	}
	return $out;
}
