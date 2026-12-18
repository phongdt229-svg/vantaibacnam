<?php
/**
 * Danh sách tuyến vận chuyển.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();
?>
<section class="project-section-classic vbn-routes">
	<div class="auto-container">
		<?php vbn_sec_title( 'Tuyến vận chuyển', "Các tuyến chành xe\nBắc Nam" ); ?>
		<div class="row">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<div class="col-lg-4 col-md-6"><div class="project-box-item"><div class="project-thumb">
					<figure class="reveal"><?php vbn_thumb( 'large', 'transport-classic/project-thumb' . ( $wp_query->current_post % 5 + 1 ) . '.png' ); ?></figure>
					<div class="project-content">
						<h2><?php echo esc_html( get_post_meta( get_the_ID(), 'vbn_duration', true ) ? get_post_meta( get_the_ID(), 'vbn_duration', true ) : 'TUYẾN' ); ?></h2>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					</div>
				</div></div></div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/price' );
get_footer();
