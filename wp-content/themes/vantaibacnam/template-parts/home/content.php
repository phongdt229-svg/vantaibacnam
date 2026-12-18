<?php
/**
 * Nội dung soạn trong trang được đặt làm trang chủ (Trang → Trang chủ).
 *
 * @package vantaibacnam
 */

if ( ! is_page() ) {
	return;
}
while ( have_posts() ) :
	the_post();
	if ( trim( get_the_content() ) ) :
		?>
		<section class="container vbn-home-content"><div class="vbn-content"><?php the_content(); ?></div></section>
		<?php
	endif;
endwhile;
