<?php
/**
 * Title, meta, Open Graph và schema. Tự tắt khi có plugin SEO.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vbn_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * H1, title, description khai báo cho trang đang xem (Tùy biến → Chân trang & SEO).
 *
 * @param string $key h1, title hoặc description.
 */
function vbn_page_seo( $key ) {
	static $current = null;
	if ( null === $current ) {
		$current = array();
		if ( ! is_404() && ! is_search() && ! is_paged() && ! is_front_page() ) {
			$path = trim( (string) $GLOBALS['wp']->request, '/' );
			foreach ( vbn_lines( 'seo_pages', 4 ) as $row ) {
				if ( '' !== $path && trim( $row[0], '/' ) === $path ) {
					$current = array(
						'h1'          => $row[1],
						'title'       => $row[2],
						'description' => $row[3],
					);
					break;
				}
			}
		}
	}
	return isset( $current[ $key ] ) ? $current[ $key ] : '';
}

add_filter( 'pre_get_document_title', 'vbn_document_title' );
function vbn_document_title( $title ) {
	if ( vbn_has_seo_plugin() ) {
		return $title;
	}
	$custom = vbn_custom_title();
	return $custom ? esc_html( $custom ) : $title;
}

/** Tiêu đề khai báo trong Tùy biến cho trang đang xem; rỗng = dùng mặc định. */
function vbn_custom_title() {
	$custom = is_front_page() ? vbn_opt( 'seo_title' ) : vbn_page_seo( 'title' );
	if ( ! $custom && is_singular( 'post' ) && mb_strlen( single_post_title( '', false ) . get_bloginfo( 'name' ) ) > 57 ) {
		$custom = single_post_title( '', false );
	}
	return (string) $custom;
}

/** URL chuẩn của trang đang xem, gồm cả trang danh sách và phân trang. */
function vbn_canonical() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return (string) wp_get_canonical_url();
	}
	if ( is_home() ) {
		$url = vbn_blog_url();
	} elseif ( is_post_type_archive() ) {
		$url = get_post_type_archive_link( get_queried_object()->name );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$url = get_term_link( get_queried_object() );
	} else {
		return '';
	}
	if ( ! $url || is_wp_error( $url ) ) {
		return '';
	}
	$paged = (int) get_query_var( 'paged' );
	return $paged > 1 ? user_trailingslashit( trailingslashit( $url ) . 'page/' . $paged ) : $url;
}

/** Trang mỏng, trùng nội dung: không đưa vào kết quả tìm kiếm. */
add_filter( 'wp_robots', 'vbn_robots' );
function vbn_robots( $robots ) {
	if ( ! vbn_has_seo_plugin() && ( is_tag() || is_author() || is_date() ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}

add_filter( 'wp_sitemaps_add_provider', 'vbn_sitemap_provider', 10, 2 );
function vbn_sitemap_provider( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}

add_filter( 'wp_sitemaps_taxonomies', 'vbn_sitemap_taxonomies' );
function vbn_sitemap_taxonomies( $taxonomies ) {
	unset( $taxonomies['post_tag'] );
	return $taxonomies;
}

function vbn_description() {
	if ( is_front_page() ) {
		return vbn_opt( 'seo_description' );
	}
	if ( vbn_page_seo( 'description' ) ) {
		return vbn_page_seo( 'description' );
	}
	if ( is_singular() && ! post_password_required() ) {
		$post = get_queried_object();
		$text = $post->post_excerpt ? $post->post_excerpt : $post->post_content;
		if ( 'vbn_team' === $post->post_type ) { // Thêm tên, chức danh để các thành viên không trùng mô tả.
			$role = get_post_meta( $post->ID, 'vbn_role', true );
			$text = $post->post_title . ( $role ? ' – ' . $role : '' ) . ' tại ' . get_bloginfo( 'name' ) . '. ' . $text;
		}
		$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( $text ) ) ) );
		return wp_html_excerpt( $text, 155, '…' );
	}
	if ( is_category() || is_tag() ) {
		$text  = trim( wp_strip_all_tags( term_description() ) );
		$text  = $text ? $text : sprintf( '%s: bài viết về gửi hàng Bắc Nam, cách tính cước, thủ tục, đóng gói và thời gian vận chuyển từ %s.', single_term_title( '', false ), get_bloginfo( 'name' ) );
		$paged = (int) get_query_var( 'paged' );
		return $paged > 1 ? sprintf( '%s (trang %d)', rtrim( $text, '.' ), $paged ) : $text; // Trang 2 trở đi không trùng mô tả trang đầu.
	}
	if ( is_home() ) { // Trang 2 trở đi; trang đầu lấy từ Tùy biến.
		return sprintf( 'Cẩm nang gửi hàng Bắc Nam của %s, trang %d: cách tính cước, thủ tục, đóng gói và thời gian vận chuyển.', get_bloginfo( 'name' ), max( 1, (int) get_query_var( 'paged' ) ) );
	}
	return '';
}

add_action( 'wp_head', 'vbn_head_meta', 5 );
function vbn_head_meta() {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/png" sizes="96x96">' . "\n", vbn_img( 'favicon-vantaibacnam.png' ) );
	}
	echo '<meta name="theme-color" content="#0B4654">' . "\n";
	// Tác giả là doanh nghiệp (Yoast tự in thẻ này ở bài viết).
	if ( ! ( defined( 'WPSEO_VERSION' ) && is_singular( 'post' ) ) ) {
		printf( '<meta name="author" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	}

	if ( vbn_has_seo_plugin() || is_404() || is_search() ) {
		return;
	}

	$desc  = trim( vbn_description() );
	$image = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : VBN_URL . '/assets/images/van-tai/van-tai-bac-nam-og.jpg';
	$url   = vbn_canonical();
	if ( $url && ! is_singular() ) { // Trang đơn đã có canonical của WordPress.
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}

	$og = array(
		'og:type'      => is_singular( 'post' ) ? 'article' : 'website',
		'og:locale'    => 'vi' === get_locale() ? 'vi_VN' : get_locale(),
		'og:site_name' => get_bloginfo( 'name' ),
		'og:title'     => html_entity_decode( wp_get_document_title(), ENT_QUOTES, 'UTF-8' ),
		'og:url'       => $url,
		'og:image'     => $image,
	);
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		$og['og:description'] = $desc;
	}
	foreach ( array_filter( $og ) as $property => $content ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => vbn_schema(),
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
	);
	echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON_HEX_TAG.
}

function vbn_schema() {
	$home     = home_url( '/' );
	$business = vbn_schema_business();
	$ref      = array( '@id' => $business['@id'] );

	if ( is_front_page() ) {
		return vbn_schema_home( $home, $business );
	}

	$graph    = array( $business );
	$list     = array();
	$position = 1;
	foreach ( vbn_breadcrumb_items() as $label => $url ) {
		$list[] = array(
			'@type'    => 'ListItem',
			'position' => $position++,
			'name'     => $label,
			'item'     => $url,
		);
	}
	$list[]  = array(
		'@type'    => 'ListItem',
		'position' => $position,
		'name'     => vbn_page_title(),
	);
	$graph[] = array(
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $list,
	);

	if ( is_singular( 'post' ) ) {
		$graph[] = array(
			'@type'            => 'BlogPosting',
			'headline'         => vbn_page_title(),
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
			'author'           => $ref,
			'publisher'        => $ref,
			'image'            => has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : VBN_URL . '/assets/images/van-tai/van-tai-bac-nam-og.jpg',
			'mainEntityOfPage' => get_permalink(),
		);
	} elseif ( is_singular( 'vbn_service' ) ) {
		$graph[] = array(
			'@type'       => 'Service',
			'name'        => vbn_page_title(),
			'description' => vbn_description(),
			'areaServed'  => 'Việt Nam',
			'provider'    => $ref,
		);
	} elseif ( is_singular( 'vbn_route' ) ) {
		$areas   = array_values( array_filter( array( get_post_meta( get_the_ID(), 'vbn_from', true ), get_post_meta( get_the_ID(), 'vbn_to', true ) ) ) );
		$graph[] = array(
			'@type'       => 'Service',
			'name'        => vbn_page_title(),
			'serviceType' => 'Vận chuyển hàng hóa',
			'description' => vbn_description(),
			'areaServed'  => $areas ? $areas : 'Việt Nam',
			'provider'    => $ref,
		);
	}
	$questions = is_singular() ? vbn_content_faqs( get_queried_object() ) : array();
	if ( $questions ) {
		$graph[] = array(
			'@type'      => 'FAQPage',
			'@id'        => get_permalink() . '#faq',
			'mainEntity' => $questions,
		);
	}
	if ( is_singular() ) {
		$graph[] = array(
			'@type'        => 'WebPage',
			'url'          => get_permalink(),
			'name'         => vbn_page_title(),
			'inLanguage'   => 'vi-VN',
			'dateModified' => get_the_modified_date( 'c' ),
			'about'        => $ref,
		);
	}
	return $graph;
}

/**
 * Hỏi đáp trong nội dung: mục H2 "Câu hỏi thường gặp", mỗi câu hỏi là một H3, câu trả lời là phần bên dưới.
 *
 * @return array Các Question cho schema FAQPage, rỗng nếu trang không có mục này.
 */
function vbn_content_faqs( $post ) {
	if ( ! $post instanceof WP_Post || post_password_required( $post ) ) {
		return array();
	}
	if ( ! preg_match( '#<h2[^>]*>[^<]*Câu hỏi thường gặp[^<]*</h2>(.*?)(?=<h2|\z)#su', $post->post_content, $section ) ) {
		return array();
	}
	preg_match_all( '#<h3[^>]*>(.*?)</h3>(.*?)(?=<h3|\z)#su', $section[1], $items, PREG_SET_ORDER );
	$questions = array();
	foreach ( $items as $item ) {
		$question = trim( wp_strip_all_tags( $item[1] ) );
		$answer   = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( preg_replace( '/<!--.*?-->/s', ' ', $item[2] ) ) ) );
		if ( '' === $question || '' === $answer ) {
			continue;
		}
		$questions[] = array(
			'@type'          => 'Question',
			'name'           => html_entity_decode( $question, ENT_QUOTES, 'UTF-8' ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => html_entity_decode( $answer, ENT_QUOTES, 'UTF-8' ),
			),
		);
	}
	return $questions;
}

function vbn_schema_home( $home, $business ) {
	$offers = array();
	foreach ( vbn_query( 'vbn_service' )->posts as $service ) {
		$offers[] = array(
			'@type'       => 'Offer',
			'itemOffered' => array(
				'@type'       => 'Service',
				'name'        => $service->post_title,
				'description' => wp_strip_all_tags( $service->post_excerpt ),
				'url'         => get_permalink( $service ),
				'areaServed'  => 'Việt Nam',
				'provider'    => array( '@id' => $business['@id'] ),
			),
		);
	}

	$entity = $business;
	if ( $offers ) {
		$entity['hasOfferCatalog'] = array(
			'@type'           => 'OfferCatalog',
			'name'            => 'Dịch vụ vận tải Bắc Nam',
			'itemListElement' => $offers,
		);
	}

	$prices = vbn_schema_prices( $business['@id'] );
	if ( $prices ) {
		$entity['hasOfferCatalog'] = isset( $entity['hasOfferCatalog'] ) ? array( $entity['hasOfferCatalog'], $prices ) : $prices;
	}

	$graph = array(
		$entity,
		array(
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'url'        => $home,
			'name'       => get_bloginfo( 'name' ),
			'inLanguage' => 'vi-VN',
			'publisher'  => array( '@id' => $business['@id'] ),
		),
	);

	$questions = array();
	foreach ( vbn_faqs() as $faq ) {
		$questions[] = array(
			'@type'          => 'Question',
			'name'           => $faq[0],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq[1],
			),
		);
	}
	if ( $questions ) {
		$graph[] = array(
			'@type'      => 'FAQPage',
			'@id'        => $home . '#faq',
			'mainEntity' => $questions,
		);
	}
	return $graph;
}

/*
 * Dùng chung SEO của theme với Yoast SEO (theme ngừng tự in thẻ meta khi Yoast bật, xem vbn_head_meta):
 * - Tiêu đề, mô tả khai báo trong Tùy biến (trang chủ, seo_pages) khi ô tương ứng trong Yoast để trống.
 * - Doanh nghiệp (LocalBusiness), bảng giá, dịch vụ và hỏi đáp vào schema của Yoast.
 * - Không lập chỉ mục trang thẻ, tác giả, ngày; bỏ thẻ và tác giả khỏi sitemap.
 * Plugin nạp trước theme nên WPSEO_VERSION đã có khi chạy tới đây.
 */
if ( defined( 'WPSEO_VERSION' ) ) {
	/** Giá trị Yoast nhập riêng cho trang đang xem (trang đơn), rỗng nếu chưa nhập. */
	function vbn_yoast_own( $key ) {
		$id = is_front_page() ? (int) get_option( 'page_on_front' ) : ( is_singular() ? get_queried_object_id() : 0 );
		return $id ? trim( (string) get_post_meta( $id, '_yoast_wpseo_' . $key, true ) ) : '';
	}

	add_filter( 'wpseo_title', 'vbn_yoast_title', 20 );
	function vbn_yoast_title( $title ) {
		if ( is_404() || is_search() || vbn_yoast_own( 'title' ) ) {
			return $title;
		}
		$custom = vbn_custom_title();
		return $custom ? $custom : $title;
	}

	add_filter( 'wpseo_metadesc', 'vbn_yoast_description', 20 );
	function vbn_yoast_description( $desc ) {
		if ( is_404() || is_search() || vbn_yoast_own( 'metadesc' ) ) {
			return $desc;
		}
		$custom = trim( vbn_description() );
		return $custom ? $custom : $desc;
	}

	add_filter( 'wpseo_opengraph_title', 'vbn_yoast_og_title', 20 );
	function vbn_yoast_og_title( $title ) {
		return vbn_yoast_own( 'opengraph-title' ) ? $title : vbn_yoast_title( $title );
	}

	add_filter( 'wpseo_opengraph_desc', 'vbn_yoast_og_description', 20 );
	function vbn_yoast_og_description( $desc ) {
		return vbn_yoast_own( 'opengraph-description' ) ? $desc : vbn_yoast_description( $desc );
	}

	add_filter( 'wpseo_robots_array', 'vbn_yoast_robots' );
	function vbn_yoast_robots( $robots ) {
		if ( is_tag() || is_author() || is_date() ) {
			$robots['index']  = 'noindex';
			$robots['follow'] = 'follow';
		}
		return $robots;
	}

	add_filter( 'wpseo_sitemap_exclude_taxonomy', 'vbn_yoast_sitemap_taxonomy', 10, 2 );
	function vbn_yoast_sitemap_taxonomy( $exclude, $taxonomy ) {
		return 'post_tag' === $taxonomy ? true : $exclude;
	}

	add_filter( 'wpseo_sitemap_exclude_author', '__return_empty_array' );

	// Trang không có ảnh đại diện (vd. trang chủ): dùng ảnh banner cho og:image / twitter:image.
	add_filter( 'wpseo_add_opengraph_additional_images', 'vbn_yoast_og_image' );
	function vbn_yoast_og_image( $images ) {
		if ( is_object( $images ) && method_exists( $images, 'has_images' ) && ! $images->has_images() ) {
			$images->add_image_by_url( VBN_URL . '/assets/images/van-tai/van-tai-bac-nam-og.jpg' );
		}
		return $images;
	}

	// Bỏ nhãn "Written by" (tên tài khoản) trong thẻ chia sẻ.
	add_filter( 'wpseo_enhanced_slack_data', '__return_empty_array' );

	/**
	 * Thêm doanh nghiệp, bảng giá, dịch vụ, hỏi đáp của theme vào schema Yoast; bỏ phần Yoast đã có.
	 * Tác giả, đơn vị xuất bản là doanh nghiệp, không dùng Person (lộ ảnh Gravatar theo email tài khoản).
	 */
	add_filter( 'wpseo_schema_graph', 'vbn_yoast_schema', 20 );
	function vbn_yoast_schema( $graph ) {
		if ( ! is_array( $graph ) || is_404() || is_search() ) {
			return $graph;
		}
		$ref = array( '@id' => home_url( '/' ) . '#business' );
		$out = array();
		foreach ( $graph as $piece ) {
			$type = isset( $piece['@type'] ) ? (array) $piece['@type'] : array();
			if ( in_array( 'Person', $type, true ) ) {
				continue;
			}
			if ( in_array( 'Article', $type, true ) ) {
				$piece['author']    = $ref;
				$piece['publisher'] = $ref;
			}
			if ( in_array( 'WebSite', $type, true ) ) {
				$piece['publisher'] = $ref;
			}
			if ( array_intersect( array( 'WebPage', 'CollectionPage' ), $type ) && empty( $piece['author'] ) ) {
				$piece['author'] = $ref;
			}
			$out[] = $piece;
		}
		foreach ( vbn_schema() as $piece ) {
			$type = isset( $piece['@type'] ) ? $piece['@type'] : '';
			if ( in_array( $type, array( 'WebSite', 'WebPage', 'BreadcrumbList', 'BlogPosting' ), true ) ) {
				continue;
			}
			$out[] = $piece;
		}
		return $out;
	}
}
