<?php
/**
 * 4 bài viết mới: 1 bài lớn, 3 bài nhỏ.
 *
 * @package vantaibacnam
 */

$news = new WP_Query(
	array(
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'post__not_in'        => is_singular( 'post' ) ? array( get_queried_object_id() ) : array(),
	)
);
if ( ! $news->have_posts() ) {
	return;
}
?>
<div class="latest-blog-section-one">
	<div class="auto-container">
		<div class="row"><div class="col-lg-12"><?php vbn_sec_title( 'Tin tức', "Cẩm nang gửi hàng\nBắc Nam" ); ?></div></div>
		<div class="row fade-wrapper">
			<?php
			while ( $news->have_posts() ) :
				$news->the_post();
				$number     = $news->current_post + 1;
				$categories = get_the_category();
				if ( $number < 3 ) {
					echo '<div class="col-xl-6 col-lg-12">';
				}
				?>
				<div class="<?php echo 1 === $number ? 'single-blog-box' : 'blog-single-box'; ?> fade-up">
					<div class="blog-thumb reveal"><?php vbn_thumb( 1 === $number ? 'large' : 'medium_large', 'main-home/blog-thumb' . ( $number > 1 ? $number : '' ) . '.png' ); ?></div>
					<div class="blog-content">
						<div class="blog-meta">
							<?php if ( $categories ) : ?>
								<a href="<?php echo esc_url( get_category_link( $categories[0] ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
							<?php endif; ?>
							<p><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></time></p>
						</div>
						<h3 class="blog-title"><a href="<?php the_permalink(); ?>" data-cursor-text="Xem"><?php the_title(); ?></a></h3>
						<div class="blog-btn"><a href="<?php the_permalink(); ?>">Đọc thêm<i class="fa-solid fa-arrow-right"></i></a></div>
					</div>
				</div>
				<?php
				if ( 1 === $number || $number === $news->post_count ) {
					echo '</div>';
				}
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</div>
