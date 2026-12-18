<?php
/**
 * Thẻ đánh giá.
 *
 * @package vantaibacnam
 */

$review_role    = get_post_meta( get_the_ID(), 'vbn_role', true );
$review_company = get_post_meta( get_the_ID(), 'vbn_company', true );
?>
<div class="single-testi-box box">
	<div class="testi-ratting box"><?php vbn_stars( get_post_meta( get_the_ID(), 'vbn_stars', true ) ); ?></div>
	<div class="testi-desc"><p class="desc">"<?php echo esc_html( trim( wp_strip_all_tags( get_the_content() ) ) ); ?>"</p></div>
	<div class="testi-autor-box">
		<div class="testi-autor"><?php vbn_thumb( 'thumbnail', 'main-home/testi-autor1.png', '' ); ?></div>
		<div class="testi-autor-content">
			<h3 class="autor-title"><?php the_title(); ?></h3>
			<p class="autor-desi"><?php echo esc_html( $review_role ); ?><?php if ( $review_company ) : ?> — <span><?php echo esc_html( $review_company ); ?></span><?php endif; ?></p>
		</div>
	</div>
</div>
