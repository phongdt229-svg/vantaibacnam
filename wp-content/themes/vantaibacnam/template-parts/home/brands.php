<?php
/**
 * Dải logo đối tác. Thay logo: ghi đè assets/images/main-home/brand-logo*.png.
 *
 * @package vantaibacnam
 */

if ( ! vbn_opt( 'show_brands' ) ) {
	return;
}
?>
<div class="brand-area-one">
	<div class="auto-container"><div class="row">
		<div class="swiper band-active"><div class="swiper-wrapper">
			<?php for ( $i = 0; $i < 10; $i++ ) : ?>
				<div class="swiper-slide"><div class="col-lg-12"><div class="brand-box"><div class="brand-thumb">
					<img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/brand-logo' . ( $i % 5 ? $i % 5 + 1 : '' ) . '.png' ); ?>" alt="<?php esc_attr_e( 'Đối tác vận chuyển', 'vantaibacnam' ); ?>">
				</div></div></div></div>
			<?php endfor; ?>
		</div></div>
	</div></div>
</div>
