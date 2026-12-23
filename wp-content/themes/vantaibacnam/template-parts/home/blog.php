<?php
/**
 * Bài viết mới dạng cuộn ngang: vuốt, lăn hoặc bấm mũi tên.
 *
 * @package vantaibacnam
 */

$news = new WP_Query(
	array(
		'posts_per_page'      => 10,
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
		<div class="vbn-scroller">
			<div class="vbn-scroller-track" tabindex="0" role="region" aria-label="Bài viết cẩm nang, cuộn ngang">
				<?php
				while ( $news->have_posts() ) :
					$news->the_post();
					$categories = get_the_category();
					?>
					<div class="vbn-news-card"><?php // Thẻ giới thiệu, không dùng <article> để công cụ đọc nội dung chính không lấy nhầm. ?>
						<a class="vbn-news-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php vbn_thumb( 'medium_large', 'main-home/blog-thumb.png' ); ?></a>
						<div class="vbn-news-body">
							<div class="vbn-news-meta">
								<?php if ( $categories ) : ?>
									<a href="<?php echo esc_url( get_category_link( $categories[0] ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
								<?php endif; ?>
								<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></time>
							</div>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<a class="vbn-news-more" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( 'Đọc thêm: ' . get_the_title() ); ?>">Đọc thêm<i class="fa-solid fa-arrow-right"></i></a>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<div class="vbn-scroller-nav">
				<button type="button" data-dir="-1" aria-label="Bài trước"><i class="fa-solid fa-arrow-left-long"></i></button>
				<button type="button" data-dir="1" aria-label="Bài sau"><i class="fa-solid fa-arrow-right-long"></i></button>
				<a href="<?php echo esc_url( vbn_blog_url() ); ?>">Xem tất cả bài viết</a>
			</div>
		</div>
	</div>
</div>
