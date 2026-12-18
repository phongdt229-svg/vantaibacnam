<?php
/**
 * Không tìm thấy trang.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();
?>
<div class="container vbn-page vbn-empty text-center">
	<p class="vbn-404">404</p>
	<h2>Trang này không còn hoặc đã đổi địa chỉ</h2>
	<p>Bạn có thể tìm kiếm, về trang chủ hoặc gọi <a href="<?php echo esc_url( vbn_tel() ); ?>"><?php echo esc_html( vbn_opt( 'phone' ) ); ?></a> để được hỗ trợ.</p>
	<?php get_search_form(); ?>
	<p><a class="vbn-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Về trang chủ<i class="fa-solid fa-arrow-right"></i></a></p>
</div>
<?php
get_footer();
