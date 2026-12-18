<?php
/**
 * 3 tuyến nổi bật (xếp chồng khi cuộn).
 *
 * @package vantaibacnam
 */

$routes = vbn_query( 'vbn_route', 3 );
if ( ! $routes->have_posts() ) {
	return;
}
?>
<section class="project-section-one">
	<div class="auto-container">
		<div class="row"><div class="col-lg-12"><?php vbn_sec_title( 'Tuyến vận chuyển', "Tuyến chành xe Bắc Nam\nnổi bật" ); ?></div></div>
		<div class="row"><div class="col-lg-12"><div class="project-box">
			<?php
			while ( $routes->have_posts() ) :
				$routes->the_post();
				$number = $routes->current_post + 1;
				?>
				<div class="project-box-item">
					<div class="project-thumb">
						<figure class="reveal"><?php vbn_thumb( 'full', 'main-home/project-item-bg' . ( $number > 1 ? $number : '' ) . '.png' ); ?></figure>
						<div class="project-box<?php echo 2 === $number ? ' two' : ''; ?>">
							<div class="project-icon"><span><i class="fa-solid fa-check"></i></span></div>
							<div class="project-content">
								<div class="route-label vbn-h2">TUYẾN</div>
								<h3 class="text-anime-3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							</div>
							<div class="project-btn"><a class="button" href="<?php the_permalink(); ?>">Xem chi tiết<i class="fa-solid fa-arrow-right"></i><span></span></a></div>
						</div>
					</div>
				</div>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div></div></div>
	</div>
</section>
