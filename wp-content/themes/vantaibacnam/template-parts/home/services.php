<?php
/**
 * 4 dịch vụ đầu tiên.
 *
 * @package vantaibacnam
 */

$services = vbn_query( 'vbn_service', 4 );
if ( ! $services->have_posts() ) {
	return;
}
?>
<section class="services-section-one">
	<div class="container-fulid">
		<div class="row box-row"><div class="col-lg-12"><?php vbn_sec_title( 'Dịch vụ', "Dịch vụ vận chuyển\nhàng hóa Bắc Nam" ); ?></div></div>
		<div class="row fade-wrapper">
			<?php
			while ( $services->have_posts() ) :
				$services->the_post();
				$number = $services->current_post + 1;
				?>
				<div class="col-xxl-3 col-xl-4 col-lg-4 col-md-6">
					<div class="single-service-box<?php echo $number > 2 ? ' two' : ''; ?>">
						<div class="service-icon"><?php vbn_arrow_svg(); ?></div>
						<div class="service-content"><h3 class="service-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></div>
						<div class="service-thumb"><figure class="reveal"><?php vbn_thumb( 'medium_large', 'main-home/service-img' . ( $number > 1 ? $number : '' ) . '.png' ); ?></figure></div>
					</div>
				</div>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
