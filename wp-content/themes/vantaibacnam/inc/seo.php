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

add_filter( 'pre_get_document_title', 'vbn_document_title' );
function vbn_document_title( $title ) {
	return is_front_page() && ! vbn_has_seo_plugin() && vbn_opt( 'seo_title' ) ? esc_html( vbn_opt( 'seo_title' ) ) : $title;
}

function vbn_description() {
	if ( is_front_page() ) {
		return vbn_opt( 'seo_description' );
	}
	if ( is_singular() && ! post_password_required() ) {
		$post = get_queried_object();
		$text = $post->post_excerpt ? $post->post_excerpt : $post->post_content;
		$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( $text ) ) ) );
		return wp_html_excerpt( $text, 155, '…' );
	}
	if ( is_category() || is_tag() ) {
		return wp_strip_all_tags( term_description() );
	}
	return '';
}

add_action( 'wp_head', 'vbn_head_meta', 5 );
function vbn_head_meta() {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", vbn_img( 'favicon-vantaibacnam.svg' ) );
	}
	echo '<meta name="theme-color" content="#0B4654">' . "\n";

	if ( vbn_has_seo_plugin() || is_404() || is_search() ) {
		return;
	}

	$desc  = trim( vbn_description() );
	$image = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : VBN_URL . '/assets/images/main-home/banner-img.png';
	$url   = is_singular() ? get_permalink() : '';
	if ( is_front_page() ) {
		$url = home_url( '/' );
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
	$business = array(
		'@type' => 'LocalBusiness',
		'@id'   => $home . '#business',
		'name'  => get_bloginfo( 'name' ),
		'url'   => $home,
	);

	if ( is_front_page() ) {
		return vbn_schema_home( $home, $business );
	}

	$graph    = array();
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
			'author'           => $business,
			'publisher'        => $business,
			'image'            => has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : VBN_URL . '/assets/images/main-home/banner-img.png',
			'mainEntityOfPage' => get_permalink(),
		);
	} elseif ( is_singular( 'vbn_service' ) ) {
		$graph[] = array(
			'@type'       => 'Service',
			'name'        => vbn_page_title(),
			'description' => vbn_description(),
			'areaServed'  => 'Việt Nam',
			'provider'    => $business,
		);
	}
	return $graph;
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

	$entity = $business + array(
		'description' => vbn_opt( 'seo_description' ),
		'logo'        => VBN_URL . '/assets/images/logo-vantaibacnam.svg',
		'image'       => VBN_URL . '/assets/images/main-home/banner-img.png',
		'telephone'   => preg_replace( '/^0/', '+84', preg_replace( '/[^0-9+]/', '', vbn_opt( 'phone' ) ) ),
		'email'       => vbn_opt( 'email' ),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => vbn_opt( 'address' ),
			'addressLocality' => vbn_opt( 'city' ),
			'addressCountry'  => 'VN',
		),
		'areaServed'  => 'Việt Nam',
	);
	if ( $offers ) {
		$entity['hasOfferCatalog'] = array(
			'@type'           => 'OfferCatalog',
			'name'            => 'Dịch vụ vận tải Bắc Nam',
			'itemListElement' => $offers,
		);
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
	foreach ( vbn_lines( 'faq_items', 2 ) as $faq ) {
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
