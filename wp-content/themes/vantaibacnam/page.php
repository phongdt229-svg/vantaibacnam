<?php
/**
 * Trang thường.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();

while ( have_posts() ) :
	the_post();
	?>
	<div class="container vbn-page">
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="vbn-page-thumb"><?php the_post_thumbnail( 'full' ); ?></div>
			<?php endif; ?>
			<div class="vbn-content"><?php the_content(); ?></div>
			<?php get_template_part( 'template-parts/page-links' ); ?>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div>
	<?php
endwhile;

get_footer();
