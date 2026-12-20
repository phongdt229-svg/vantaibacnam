<?php
/**
 * Đánh giá khách hàng.
 *
 * @package vantaibacnam
 */

$reviews = vbn_query( 'vbn_testimonial', 4 );
if ( ! $reviews->have_posts() ) {
	return;
}
?>
<section class="testimonial-section-one">
	<div class="auto-container">
		<div class="row"><div class="col-lg-12"><?php vbn_sec_title( 'Khách hàng nói gì', "Khách hàng đánh giá\nVận Tải Bắc Nam", 'text-white text-anime-3' ); ?></div></div>
		<div class="row" id="scroll-container">
			<div class="col-lg-6">
				<?php
				while ( $reviews->have_posts() ) :
					$reviews->the_post();
					get_template_part( 'template-parts/card-testimonial' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<div class="col-lg-6 testi-wrap">
				<div class="testimonial-wrapper" id="sticky-box">
					<div class="testi-thumb">
						<figure class="reveal"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/testi-thumb1.png' ); ?>" alt=""></figure>
						<span></span>
						<div class="autor-box">
							<?php if ( vbn_opt( 'stat_customers' ) ) : ?>
								<div class="autor-img-box">
									<div class="author-image"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/testi-img1.png' ); ?>" alt=""></div>
									<div class="author-image"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/testi-img2.png' ); ?>" alt=""></div>
									<div class="autor-number">+<?php echo esc_html( vbn_opt( 'stat_customers' ) ); ?>k</div>
								</div>
								<div class="autor-desc"><p>Khách hàng tin tưởng</p></div>
							<?php else : ?>
								<div class="autor-img-box"><div class="autor-number">VAT</div></div>
								<div class="autor-desc"><p>Có hợp đồng, hóa đơn VAT</p></div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
