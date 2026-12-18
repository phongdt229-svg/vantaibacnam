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

$vbn_parts = array( 'hero', 'services', 'price', 'about', 'why', 'routes', 'process', 'marquee', 'team', 'testimonials', 'faq', 'blog', 'brands' );
foreach ( $vbn_parts as $vbn_part ) {
	get_template_part( 'template-parts/home/' . $vbn_part );
}

// Nội dung soạn thêm trong trang được đặt làm trang chủ (nếu có).
if ( is_page() ) {
	while ( have_posts() ) {
		the_post();
		if ( trim( get_the_content() ) ) {
			echo '<div class="container vbn-page vbn-content">';
			the_content();
			echo '</div>';
		}
	}
}

get_footer();
