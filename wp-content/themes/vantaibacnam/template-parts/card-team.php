<?php
/**
 * Thẻ thành viên.
 *
 * @package vantaibacnam
 */

$up       = ! empty( $args['up'] );
$fallback = 'main-home/team-thumb.png';
?>
<div class="col-xl-3 col-lg-4 col-md-6">
	<div class="single-team-box<?php echo $up ? ' upp' : ''; ?>">
		<div class="team-thumb">
			<figure class="reveal"><?php vbn_thumb( 'large', $fallback ); ?></figure>
			<div class="team-icon"><a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( 'Xem ' . get_the_title() ); ?>"><i class="fa-solid fa-arrow-right"></i></a></div>
			<div class="team-content">
				<h3 class="title" data-cursor-text="Xem"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
				<p class="designation"><?php echo esc_html( get_post_meta( get_the_ID(), 'vbn_role', true ) ); ?></p>
				<?php get_template_part( 'template-parts/team-social' ); ?>
			</div>
		</div>
	</div>
</div>
