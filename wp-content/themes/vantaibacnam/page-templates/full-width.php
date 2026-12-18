<?php
/**
 * Template Name: Toàn chiều rộng (tự dựng bằng khối)
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'vbn-content vbn-full' ); ?>><?php the_content(); ?></article>
	<?php
endwhile;
get_footer();
