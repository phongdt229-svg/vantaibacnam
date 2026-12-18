<?php
/**
 * Trang chủ. Đổi thứ tự hoặc bỏ khối: sửa danh sách bên dưới.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$vbn_parts = array( 'hero', 'services', 'price', 'about', 'why', 'routes', 'process', 'marquee', 'team', 'testimonials', 'content', 'faq', 'blog', 'brands' );
foreach ( $vbn_parts as $vbn_part ) {
	get_template_part( 'template-parts/home/' . $vbn_part );
}

get_footer();
