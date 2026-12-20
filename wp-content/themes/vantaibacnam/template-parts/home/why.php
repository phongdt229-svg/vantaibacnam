<?php
/**
 * Vì sao chọn chúng tôi.
 *
 * @package vantaibacnam
 */

$icons = array( 'why-choose-item-icon.png', 'why-choose-item-icon2.png', 'why-choose-item-icon3.png' );
?>
<section class="why-choose-section-one">
	<div class="auto-container">
		<div class="row"><div class="col-lg-12"><?php vbn_sec_title( 'Vì sao chọn chúng tôi', vbn_opt( 'why_title' ), 'text-white text-anime-3' ); ?></div></div>
		<div class="row align-items-center">
			<div class="col-xl-6 col-lg-12">
				<div class="why-choose-wrapper">
					<div class="why-choose-thumb">
						<figure class="reveal"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/why-choose-thumb.png' ); ?>" alt="Kho bãi vận tải Bắc Nam"></figure>
						<div class="why-choose-counter">
							<div class="icon"><i class="fa-solid fa-circle-check"></i></div>
							<?php if ( vbn_opt( 'stat_trips' ) ) : ?>
								<div class="counter vbn-h2"><?php echo esc_html( vbn_opt( 'stat_trips' ) ); ?></div>
								<span>k</span>
								<p>Chuyến hàng hoàn thành</p>
							<?php else : ?>
								<div class="counter vbn-h2">3</div>
								<p>Kho bãi Bắc – Trung – Nam</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-6 col-lg-12">
				<div class="why-choose-box">
					<div class="choose-title text-white"><h3 class="text-anime-3"><?php echo vbn_br( vbn_opt( 'why_subtitle' ) ); ?></h3></div>
					<?php foreach ( array_slice( vbn_lines( 'why_items', 2 ), 0, 3 ) as $i => $item ) : ?>
						<div class="single-choose-box fade-in">
							<div class="choose-wrap">
								<div class="choose-icon<?php echo 1 === $i ? ' active' : ''; ?>"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/' . $icons[ $i ] ); ?>" alt=""></div>
								<div class="title"><h3><?php echo esc_html( $item[0] ); ?></h3></div>
							</div>
							<div class="choose-desc"><p><?php echo esc_html( $item[1] ); ?></p></div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
