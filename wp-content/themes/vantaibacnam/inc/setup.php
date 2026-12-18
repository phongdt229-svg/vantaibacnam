<?php
/**
 * Hỗ trợ theme, menu, widget, CSS/JS.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! isset( $content_width ) ) {
	$content_width = 860;
}

add_action( 'after_setup_theme', 'vbn_setup' );
function vbn_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'custom-logo',
		array(
			'width'       => 260,
			'height'      => 60,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => 'Xanh đậm',
				'slug'  => 'vbn-dark',
				'color' => '#0B4654',
			),
			array(
				'name'  => 'Cam',
				'slug'  => 'vbn-orange',
				'color' => '#FF6D45',
			),
			array(
				'name'  => 'Trắng',
				'slug'  => 'vbn-white',
				'color' => '#FFFFFF',
			),
			array(
				'name'  => 'Nền nhạt',
				'slug'  => 'vbn-light',
				'color' => '#F8F9F5',
			),
		)
	);
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary'  => 'Menu chính',
			'footer-1' => 'Chân trang: Công ty',
			'footer-2' => 'Chân trang: Liên kết',
			'legal'    => 'Chân trang: dòng cuối',
		)
	);
}

add_action( 'widgets_init', 'vbn_widgets' );
function vbn_widgets() {
	$areas = array(
		'blog'    => array( 'Cột bên Tin tức', 'Để trống thì theme tự hiện: tìm kiếm, danh mục, bài mới, thẻ.' ),
		'service' => array( 'Cột bên Dịch vụ & Tuyến', 'Hiện thêm bên dưới danh sách và hộp liên hệ.' ),
		'footer'  => array( 'Chân trang: hàng widget', 'Hiện phía trên dòng bản quyền.' ),
	);
	foreach ( $areas as $id => $area ) {
		register_sidebar(
			array(
				'name'          => $area[0],
				'id'            => $id,
				'description'   => $area[1],
				'before_widget' => 'footer' === $id ? '<div id="%1$s" class="col-lg-4 col-md-6 vbn-footer-widget %2$s">' : '<div id="%1$s" class="widget-sidber %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => 'footer' === $id ? '<h2 class="footer-title">' : '<div class="widget-sidber-content"><h2>',
				'after_title'   => 'footer' === $id ? '</h2>' : '</h2></div>',
			)
		);
	}
}

add_action( 'wp_enqueue_scripts', 'vbn_assets' );
function vbn_assets() {
	$css = VBN_URL . '/assets/css/';
	wp_enqueue_style( 'vbn-bootstrap', $css . 'bootstrap.min.css', array(), '5.0.2' );
	wp_enqueue_style( 'vbn-style', $css . 'style.css', array( 'vbn-bootstrap' ), VBN_VERSION );
	wp_enqueue_style( 'vbn-responsive', $css . 'responsive.css', array( 'vbn-style' ), VBN_VERSION );
	wp_enqueue_style( 'vbn-seo', $css . 'seo.css', array( 'vbn-responsive' ), VBN_VERSION );
	wp_enqueue_style( 'vbn-wp', $css . 'wp.css', array( 'vbn-seo' ), VBN_VERSION );

	$files = array( 'popper.min', 'bootstrap.min', 'magnific', 'wow', 'appear', 'swiper.min', 'waypoints.min', 'jquery.counterup.min', 'nice-select', 'gsap.min', 'ScrollTrigger.min', 'ScrollToPlugin.min', 'SplitText', 'cusor-text', 'script' );
	$prev  = 'jquery';
	foreach ( $files as $file ) {
		$handle = 'vbn-' . strtolower( str_replace( '.', '-', $file ) );
		wp_enqueue_script( $handle, VBN_URL . '/assets/js/' . $file . '.js', array( $prev ), VBN_VERSION, true );
		$prev = $handle;
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

/** Menu chính: class mà CSS/JS của mẫu cần (dropdown, current). */
add_filter( 'nav_menu_css_class', 'vbn_menu_class', 10, 3 );
function vbn_menu_class( $classes, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		// WordPress đánh dấu trang Tin tức là "cha" của mọi loại nội dung; chỉ giữ cho bài viết.
		if ( (int) get_option( 'page_for_posts' ) === (int) $item->object_id && ! is_home() && ! is_singular( 'post' ) && ! is_category() && ! is_tag() && ! is_date() && ! is_author() ) {
			$classes = array_diff( $classes, array( 'current_page_parent' ) );
		}
		if ( in_array( 'menu-item-has-children', $classes, true ) ) {
			$classes[] = 'dropdown';
		}
		if ( array_intersect( array( 'current-menu-item', 'current-menu-ancestor', 'current_page_parent' ), $classes ) ) {
			$classes[] = 'current';
		}
	}
	return $classes;
}

/** script.js nhân bản menu cho bản mobile/sticky nên bỏ id để tránh trùng. */
add_filter( 'nav_menu_item_id', 'vbn_menu_item_id', 10, 3 );
function vbn_menu_item_id( $id, $item, $args ) {
	return isset( $args->theme_location ) && 'primary' === $args->theme_location ? '' : $id;
}

add_filter( 'excerpt_length', 'vbn_excerpt_length' );
function vbn_excerpt_length() {
	return 28;
}

add_filter( 'excerpt_more', 'vbn_excerpt_more' );
function vbn_excerpt_more() {
	return '…';
}

/** Danh sách dịch vụ/tuyến/đội ngũ: hiện hết, theo thứ tự đã sắp. */
add_action( 'pre_get_posts', 'vbn_archive_query' );
function vbn_archive_query( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( array( 'vbn_service', 'vbn_route', 'vbn_team' ) ) ) {
		$query->set( 'posts_per_page', 60 );
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			)
		);
	}
}

/** Ảnh thu nhỏ của PNG/JPG tải lên được tạo dưới dạng WebP cho nhẹ; ảnh gốc giữ nguyên. */
add_filter( 'image_editor_output_format', 'vbn_webp_output' );
function vbn_webp_output( $formats ) {
	if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		$formats['image/png']  = 'image/webp';
		$formats['image/jpeg'] = 'image/webp';
	}
	return $formats;
}

/** GD không ghi được WebP từ PNG dạng bảng màu (lỗi fatal): đổi sang true-color ngay khi nạp. */
add_filter( 'wp_image_editors', 'vbn_image_editors' );
function vbn_image_editors( $editors ) {
	$index = array_search( 'WP_Image_Editor_GD', $editors, true );
	if ( false === $index || ! class_exists( 'WP_Image_Editor_GD' ) ) {
		return $editors;
	}
	require_once VBN_PATH . '/inc/class-vbn-image-editor-gd.php';
	array_splice( $editors, $index, 0, array( 'VBN_Image_Editor_GD' ) );
	return $editors;
}
