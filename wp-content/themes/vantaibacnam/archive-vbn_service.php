<?php
/**
 * Danh sách dịch vụ.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();
?>
<section class="service-section-home2-classic vbn-services">
	<div class="auto-container">
		<?php vbn_sec_title( 'Dịch vụ', "Dịch vụ vận chuyển\nhàng hóa Bắc Nam", 'title-anim' ); ?>
		<div class="row">
			<?php
			while ( have_posts() ) :
				the_post();
				$number = $wp_query->current_post % 4 + 1;
				$alt    = 0 === $number % 2 ? ' two' : '';
				?>
				<div class="col-xl-4 col-md-6">
					<div class="single-service-box">
						<div class="service-thumb">
							<figure class="reveal"><?php vbn_thumb( 'medium_large', 'home2-classic/service-thumb' . $number . '.png' ); ?></figure>
						</div>
						<div class="service-content">
							<h3 class="service-title<?php echo esc_attr( $alt ); ?>"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<a class="service-btn<?php echo esc_attr( $alt ); ?>" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( 'Xem ' . get_the_title() ); ?>">Xem chi tiết<i class="fa-solid fa-arrow-right-long"></i></a>
						</div>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/why' );
get_template_part( 'template-parts/home/price' );
get_template_part( 'template-parts/home/process' );
get_footer();
