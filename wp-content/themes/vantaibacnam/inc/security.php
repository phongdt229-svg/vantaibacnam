<?php
/**
 * Tăng cường bảo mật. Phần chặn file nằm ở .htaccess gốc của site.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Không cho sửa code theme/plugin ngay trong trang quản trị.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

/* ---------- Header và thông tin phiên bản ---------- */

add_action( 'send_headers', 'vbn_security_headers' );
add_action( 'login_init', 'vbn_security_headers', 20 ); // Sau send_frame_options_header của WordPress.
add_action( 'admin_init', 'vbn_security_headers', 20 );
function vbn_security_headers() {
	if ( headers_sent() ) {
		return;
	}
	header_remove( 'X-Powered-By' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
	// Trang quản trị giữ CSP mặc định của WordPress để không ảnh hưởng plugin.
	if ( ! is_admin() ) {
		header( "Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'" );
	}
}

add_filter( 'the_generator', '__return_empty_string' );
remove_action( 'wp_head', 'rsd_link' );

/* ---------- XML-RPC: đường dò mật khẩu phổ biến, site không dùng ---------- */

add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', 'vbn_remove_pingback_header' );
function vbn_remove_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}

/* ---------- Mật khẩu ứng dụng: thêm một cửa đăng nhập qua REST, site không dùng ---------- */

add_filter( 'wp_is_application_passwords_available', '__return_false' );

/* ---------- Không để lộ tên đăng nhập, email ---------- */

add_filter( 'rest_pre_dispatch', 'vbn_hide_rest_users', 10, 3 );
function vbn_hide_rest_users( $result, $server, $request ) {
	if ( 0 === strpos( strtolower( $request->get_route() ), '/wp/v2/users' ) && ! is_user_logged_in() ) {
		return new WP_Error( 'rest_forbidden', 'Không có quyền xem.', array( 'status' => 401 ) );
	}
	return $result;
}

add_action( 'template_redirect', 'vbn_hide_author_archive', 1 );
function vbn_hide_author_archive() {
	if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		remove_action( 'template_redirect', 'redirect_canonical' );
		$GLOBALS['wp_query']->set_404();
		status_header( 404 );
		nocache_headers();
	}
}

add_filter( 'the_author', 'vbn_hide_author_email' );
function vbn_hide_author_email( $name ) {
	return ! is_admin() && is_email( (string) $name ) ? get_bloginfo( 'name' ) : $name;
}

add_filter( 'oembed_response_data', 'vbn_hide_oembed_author' );
function vbn_hide_oembed_author( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
}

/* ---------- Giới hạn đăng nhập sai ---------- */

/** Các bộ đếm: 5 lần cho một tài khoản, 20 lần cho mọi tài khoản, tính theo địa chỉ IP trong 15 phút. */
function vbn_login_counters( $username ) {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return array(
		'vbn_login_' . md5( wp_salt() . $ip . '|' . strtolower( trim( $username ) ) ) => 5,
		'vbn_login_' . md5( wp_salt() . $ip ) => 20,
	);
}

function vbn_login_locked( $username ) {
	foreach ( vbn_login_counters( $username ) as $key => $limit ) {
		if ( (int) get_transient( $key ) >= $limit ) {
			return true;
		}
	}
	return false;
}

add_filter( 'authenticate', 'vbn_login_guard', 99, 2 );
function vbn_login_guard( $user, $username ) {
	if ( '' === (string) $username ) {
		return $user;
	}
	if ( vbn_login_locked( $username ) ) {
		return new WP_Error( 'vbn_locked', '<strong>Lỗi:</strong> Đăng nhập sai quá nhiều lần. Vui lòng thử lại sau 15 phút.' );
	}
	// Thông báo chung, không cho biết tài khoản có tồn tại hay không.
	if ( is_wp_error( $user ) && array_intersect( $user->get_error_codes(), array( 'invalid_username', 'invalid_email', 'incorrect_password' ) ) ) {
		return new WP_Error( 'vbn_invalid', '<strong>Lỗi:</strong> Tên đăng nhập hoặc mật khẩu không đúng.' );
	}
	return $user;
}

add_action( 'wp_login_failed', 'vbn_login_failed' );
function vbn_login_failed( $username ) {
	if ( vbn_login_locked( $username ) ) {
		return; // Đang khóa: không kéo dài thêm.
	}
	foreach ( array_keys( vbn_login_counters( $username ) ) as $key ) {
		set_transient( $key, (int) get_transient( $key ) + 1, 15 * MINUTE_IN_SECONDS );
	}
}

add_action( 'wp_login', 'vbn_login_success' );
function vbn_login_success( $username ) {
	foreach ( array_keys( vbn_login_counters( $username ) ) as $key ) {
		delete_transient( $key );
	}
}

/* ---------- Quên mật khẩu ---------- */

/** Tối đa 5 yêu cầu mỗi 15 phút từ một địa chỉ IP, tránh bị dội email. */
add_action( 'lostpassword_post', 'vbn_lostpassword_limit' );
function vbn_lostpassword_limit( $errors ) {
	if ( ! did_action( 'login_init' ) ) {
		return; // Quản trị viên gửi từ trang Thành viên.
	}
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'vbn_lost_' . md5( wp_salt() . $ip );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		$errors->add( 'vbn_locked', '<strong>Lỗi:</strong> Bạn đã yêu cầu quá nhiều lần. Vui lòng thử lại sau 15 phút.' );
		return;
	}
	set_transient( $key, $count + 1, 15 * MINUTE_IN_SECONDS );
}

/** Tài khoản không tồn tại vẫn báo như đã gửi email, để không dò được tên đăng nhập. */
add_filter( 'lostpassword_errors', 'vbn_lostpassword_generic', 99, 2 );
function vbn_lostpassword_generic( $errors, $user_data ) {
	if ( $user_data || ! did_action( 'login_init' ) || in_array( 'vbn_locked', $errors->get_error_codes(), true ) || in_array( 'empty_username', $errors->get_error_codes(), true ) ) {
		return $errors;
	}
	wp_safe_redirect( site_url( 'wp-login.php?checkemail=confirm', 'login' ) );
	exit;
}
