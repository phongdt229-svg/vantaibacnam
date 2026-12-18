<?php
/**
 * Chi tiết thành viên.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();
?>
<div class="container vbn-page vbn-member">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<div class="row align-items-center">
			<div class="col-lg-5"><?php vbn_thumb( 'large', 'main-home/team-thumb.png' ); ?></div>
			<div class="col-lg-7">
				<h2><?php the_title(); ?></h2>
				<p class="vbn-role"><?php echo esc_html( get_post_meta( get_the_ID(), 'vbn_role', true ) ); ?></p>
				<div class="vbn-content"><?php the_content(); ?></div>
				<?php get_template_part( 'template-parts/team-social' ); ?>
				<p><a class="vbn-btn" href="<?php echo esc_url( vbn_tel() ); ?>">Gọi <?php echo esc_html( vbn_opt( 'phone' ) ); ?><i class="fa-solid fa-phone"></i></a></p>
			</div>
		</div>
	<?php endwhile; ?>
</div>
<?php
get_footer();
