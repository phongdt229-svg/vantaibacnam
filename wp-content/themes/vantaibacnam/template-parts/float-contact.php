<?php
/**
 * Nút nổi gọi hotline và chat Zalo (điện thoại: thanh dưới cùng màn hình).
 *
 * @package vantaibacnam
 */

if ( ! vbn_opt( 'show_float' ) || ! vbn_opt( 'phone' ) ) {
	return;
}
?>
<nav class="vbn-float" aria-label="Liên hệ nhanh">
	<a class="vbn-float-zalo" href="<?php echo esc_url( vbn_zalo() ); ?>" target="_blank" rel="noopener nofollow">
		<span class="vbn-float-icon" aria-hidden="true">Zalo</span>
		<span class="vbn-float-text">Chat Zalo</span>
	</a>
	<a class="vbn-float-phone" href="<?php echo esc_url( vbn_tel() ); ?>">
		<span class="vbn-float-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
		<span class="vbn-float-text">Gọi <?php echo esc_html( vbn_opt( 'phone' ) ); ?></span>
	</a>
</nav>
