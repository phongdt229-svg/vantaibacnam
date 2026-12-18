<?php
/**
 * Dòng chữ chạy.
 *
 * @package vantaibacnam
 */

$items = vbn_lines( 'marquee' );
if ( ! $items ) {
	return;
}
?>
<div class="marquee-section-one">
	<div class="container-fluid"><div class="row"><div class="col-lg-12"><div class="marquee">
		<?php for ( $block = 0; $block < 2; $block++ ) : // Hai khối giống nhau để chạy liền mạch. ?>
			<div class="marquee-block"<?php echo $block ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( $items as $i => $item ) : ?>
					<div class="marquee-item vbn-h3"><span><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/marque-icon' . ( $i % 5 ? $i % 5 + 1 : '' ) . '.png' ); ?>" alt=""></span><?php echo esc_html( $item[0] ); ?></div>
				<?php endforeach; ?>
			</div>
		<?php endfor; ?>
	</div></div></div></div>
</div>
