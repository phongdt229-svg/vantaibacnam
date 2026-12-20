<?php
/**
 * Quy trình 3 bước.
 *
 * @package vantaibacnam
 */

$icons   = array( 'process-icon.png', 'process-icon2.png', 'process-icon3.png' );
$classes = array( 'first before-transprent after-transprent', 'after-transprent', 'first before-transprent' );
?>
<section class="work-process-section-one">
	<div class="auto-container">
		<div class="row"><div class="col-lg-12"><?php vbn_sec_title( 'Quy trình làm việc', vbn_opt( 'process_title' ), 'text-white text-anime-3' ); ?></div></div>
		<div class="row">
			<?php foreach ( array_slice( vbn_lines( 'process_items', 2 ), 0, 3 ) as $i => $step ) : ?>
				<div class="col-xl-4 col-lg-6 col-md-6">
					<div class="working-process-box <?php echo esc_attr( $classes[ $i ] ); ?> fade-in">
						<div class="process-icon"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/' . $icons[ $i ] ); ?>" alt=""></div>
						<div class="process-content"><h3><?php echo esc_html( $step[0] ); ?></h3><p><?php echo esc_html( $step[1] ); ?></p></div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="work-process-shape1"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/process-shape1.png' ); ?>" alt=""></div>
		<div class="work-process-shape2"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/process-shape2.png' ); ?>" alt=""></div>
	</div>
</section>
