<?php
/**
 * Chi tiết dịch vụ.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();
?>
<div class="services-details-area">
	<div class="container">
		<div class="row">
			<div class="col-lg-8">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<div class="services-details-thumb"><?php vbn_thumb( 'full', 'main-home/blog-thumb.png' ); ?></div>
						<div class="services-details-content">
							<div class="vbn-content"><?php the_content(); ?></div>
							<?php get_template_part( 'template-parts/page-links' ); ?>
							<?php vbn_home_link(); ?>
						<p class="vbn-updated">Cập nhật: <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'd/m/Y' ) ); ?></time></p>
						</div>
						<div class="row">
							<?php foreach ( array_slice( vbn_lines( 'why_items', 2 ), 1, 2 ) as $i => $item ) : ?>
								<div class="col-md-6">
									<div class="service-details-icon-box">
										<div class="service-details-icon-thumb"><img src="<?php echo vbn_img( 'main-home/' . array( 'why-choose-item-icon2.png', 'why-choose-item-icon3.png' )[ $i ] ); ?>" alt=""></div>
										<div class="service-details-box-content"><h3><?php echo esc_html( $item[0] ); ?></h3><p><?php echo esc_html( $item[1] ); ?></p></div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="col-lg-4"><?php get_template_part( 'template-parts/service-sidebar' ); ?></div>
		</div>
	</div>
</div>
<?php
get_footer();
