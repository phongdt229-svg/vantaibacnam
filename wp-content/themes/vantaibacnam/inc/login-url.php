<?php
/**
 * Đường đăng nhập riêng thay cho wp-login.php và wp-admin.
 * Đổi tại Cài đặt → Tổng quan → Đường đăng nhập. Để trống = dùng mặc định của WordPress.
 * Quên đường dẫn: thêm define( 'VBN_LOGIN_OFF', true ); vào wp-config.php rồi vào bằng wp-login.php.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vbn_login_slug() {
	return defined( 'VBN_LOGIN_OFF' ) && VBN_LOGIN_OFF ? '' : (string) get_option( 'vbn_login_slug', '' );
}

/** Đổi phần đường dẫn wp-login.php trong URL, giữ nguyên tham số. */
function vbn_login_replace( $url ) {
	$slug = vbn_login_slug();
	if ( ! $slug ) {
		return $url;
	}
	$parts = explode( '?', $url, 2 );
	if ( ! preg_match( '#(^|/)wp-login\.php$#', $parts[0] ) ) {
		return $url;
	}
	$host = wp_parse_url( $parts[0], PHP_URL_HOST );
	if ( $host && wp_parse_url( home_url(), PHP_URL_HOST ) !== $host ) {
		return $url;
	}
	$scheme = wp_parse_url( $parts[0], PHP_URL_SCHEME );
	return home_url( user_trailingslashit( $slug ), $scheme ? $scheme : null ) . ( isset( $parts[1] ) ? '?' . $parts[1] : '' );
}
add_filter( 'site_url', 'vbn_login_replace', 99 );
add_filter( 'network_site_url', 'vbn_login_replace', 99 );
add_filter( 'wp_redirect', 'vbn_login_replace', 99 );

add_action( 'wp_loaded', 'vbn_login_route' );
function vbn_login_route() {
	global $pagenow;
	$slug = vbn_login_slug();
	if ( ! $slug || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}

	// /admin, /login, /dashboard của WordPress sẽ làm lộ đường dẫn mới.
	remove_action( 'template_redirect', 'wp_redirect_admin_locations', 1000 );

	// wp-signup.php và wp-activate.php chuyển hướng khách tới trang đăng nhập nên cũng làm lộ đường dẫn mới.
	if ( in_array( $pagenow, array( 'wp-login.php', 'wp-signup.php', 'wp-activate.php' ), true ) ) {
		vbn_login_not_found();
	}
	// admin-ajax.php và admin-post.php phải mở vì biểu mẫu ngoài trang dùng tới.
	if ( is_admin() && ! is_user_logged_in() && ! wp_doing_ajax() && 'admin-post.php' !== $pagenow ) {
		vbn_login_not_found();
	}

	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- chỉ dùng để so sánh.
	$path = trim( rawurldecode( explode( '?', $uri, 2 )[0] ), '/' );
	$base = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	if ( 'index.php' === $pagenow && ! is_admin() && trim( $base . '/' . $slug, '/' ) === $path ) {
		global $error, $interim_login, $action, $user_login; // wp-login.php cần các biến toàn cục này.
		$pagenow = 'wp-login.php'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		require_once ABSPATH . 'wp-login.php';
		exit;
	}
}

function vbn_login_not_found() {
	nocache_headers();
	wp_die( 'Không tìm thấy trang.', 'Không tìm thấy trang', array( 'response' => 404 ) );
}

add_action( 'admin_init', 'vbn_login_setting' );
function vbn_login_setting() {
	register_setting(
		'general',
		'vbn_login_slug',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'vbn_login_sanitize',
			'show_in_rest'      => false,
		)
	);
	add_settings_field( 'vbn_login_slug', '<label for="vbn_login_slug">Đường đăng nhập</label>', 'vbn_login_field', 'general' );
}

function vbn_login_field() {
	printf(
		'<code>%s</code> <input type="text" id="vbn_login_slug" name="vbn_login_slug" value="%s" class="regular-text"><p class="description">Thay cho wp-admin và wp-login.php. Chỉ dùng chữ thường, số, dấu gạch ngang. Nhớ lưu lại đường dẫn mới. Để trống = dùng mặc định.</p>',
		esc_html( home_url( '/' ) ),
		esc_attr( get_option( 'vbn_login_slug', '' ) )
	);
}

function vbn_login_sanitize( $value ) {
	$old  = (string) get_option( 'vbn_login_slug', '' );
	$slug = sanitize_title( $value );
	if ( '' === $slug || $slug === $old ) {
		return $slug;
	}
	$message = '';
	if ( ! get_option( 'permalink_structure' ) ) {
		$message = 'Cần bật đường dẫn tĩnh trước khi đổi đường đăng nhập.';
	} elseif ( strlen( $slug ) < 5 || 0 === strpos( $slug, 'wp-' ) || in_array( $slug, array( 'admin', 'login', 'dashboard' ), true ) ) {
		$message = 'Đường đăng nhập cần từ 5 ký tự, không bắt đầu bằng "wp-" và không quá dễ đoán.';
	} elseif ( get_page_by_path( $slug, OBJECT, array( 'page', 'post' ) ) || in_array( $slug, array( 'dich-vu', 'tuyen-van-chuyen', 'doi-ngu', 'category' ), true ) ) {
		$message = 'Đường đăng nhập trùng với một trang đang có.';
	}
	if ( $message ) {
		if ( function_exists( 'add_settings_error' ) ) {
			add_settings_error( 'vbn_login_slug', 'vbn_login_slug', $message );
		}
		return $old;
	}
	return $slug;
}
