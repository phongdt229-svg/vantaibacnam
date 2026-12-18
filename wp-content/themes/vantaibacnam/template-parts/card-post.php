<?php
/**
 * Thẻ bài viết trong danh sách.
 *
 * @package vantaibacnam
 */

?>
<div class="col-md-6">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-blog-box' ); ?>>
		<div class="blog-thumb reveal"><?php vbn_thumb( 'large', 'home2-classic/blog-thumb1.png' ); ?></div>
		<div class="blog-content">
			<div class="blog-meta">
				<a href="<?php the_permalink(); ?>"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></time></a>
				<?php if ( is_sticky() && is_home() ) : ?>
					<span class="vbn-sticky">Nổi bật</span>
				<?php endif; ?>
			</div>
			<h2 class="blog-title"><a href="<?php the_permalink(); ?>" data-cursor-text="Xem"><?php echo get_the_title() ? wp_kses_post( get_the_title() ) : 'Bài viết không tiêu đề'; ?></a></h2>
			<p class="vbn-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		</div>
	</article>
</div>
