<?php
/**
 * Khóa đăng ký tài khoản và bình luận trên toàn site.
 * Muốn mở lại: bỏ dòng require file này trong functions.php rồi bật trong Cài đặt.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Đăng ký: luôn tắt, kể cả khi ô "Ai cũng có thể đăng ký" bị tích nhầm. Admin vẫn thêm được thành viên.
add_filter( 'pre_option_users_can_register', 'vbn_option_off' );
function vbn_option_off() {
	return '0';
}

// Bình luận, pingback: đóng ở mọi nội dung, ẩn bình luận cũ.
add_filter( 'comments_open', '__return_false', 99 );
add_filter( 'pings_open', '__return_false', 99 );
add_filter( 'get_comments_number', '__return_zero', 99 );
add_filter( 'comments_array', '__return_empty_array', 99 );
add_filter( 'feed_links_show_comments_feed', '__return_false' );

add_filter( 'xmlrpc_methods', 'vbn_xmlrpc_methods' );
function vbn_xmlrpc_methods( $methods ) {
	unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'], $methods['wp.newComment'] );
	return $methods;
}

// Quản trị: bỏ mục Bình luận.
add_action( 'admin_menu', 'vbn_hide_comments_menu', 99 );
function vbn_hide_comments_menu() {
	remove_menu_page( 'edit-comments.php' );
	remove_submenu_page( 'options-general.php', 'options-discussion.php' );
}

add_action( 'admin_bar_menu', 'vbn_hide_comments_bar', 999 );
function vbn_hide_comments_bar( $bar ) {
	$bar->remove_node( 'comments' );
}
