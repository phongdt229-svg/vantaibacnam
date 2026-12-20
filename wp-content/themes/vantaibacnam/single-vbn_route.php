<?php
/**
 * Chi tiết tuyến vận chuyển.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();

$route_fields = vbn_meta_fields()['vbn_route'];
?>
<div class="project-details-area">
	<div class="container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<div class="project-details-thumb"><?php vbn_thumb( 'full', 'main-home/project-item-bg.png' ); ?></div>
			<div class="row">
				<div class="col-lg-8">
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'project-details-content' ); ?>>
						<div class="vbn-content"><?php the_content(); ?></div>
						<?php get_template_part( 'template-parts/page-links' ); ?>
						<?php vbn_home_link(); ?>
						<p class="vbn-updated">Cập nhật: <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'd/m/Y' ) ); ?></time></p>
						<p><a class="vbn-btn" href="<?php echo esc_url( home_url( '/#bang-gia' ) ); ?>">Xem bảng giá cước<i class="fa-solid fa-arrow-right"></i></a></p>
					</article>
				</div>
				<div class="col-lg-4">
					<div class="project-details-right">
						<?php
						foreach ( $route_fields as $key => $field ) :
							$value = get_post_meta( get_the_ID(), $key, true );
							if ( ! $value ) {
								continue;
							}
							?>
							<div class="project-details-info"><p><?php echo esc_html( $field[0] ); ?>:</p><h4><?php echo esc_html( $value ); ?></h4></div>
						<?php endforeach; ?>
					</div>
					<?php get_template_part( 'template-parts/service-sidebar' ); ?>
				</div>
			</div>
		<?php endwhile; ?>
	</div>
</div>
<?php
get_footer();
