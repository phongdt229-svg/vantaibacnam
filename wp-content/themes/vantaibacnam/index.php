<?php
/**
 * Danh sách bài viết: trang tin tức, danh mục, thẻ, tác giả, ngày, tìm kiếm.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();
?>
<div class="blog-list-area vbn-blog">
	<div class="container">
		<div class="row">
			<div class="col-lg-8">
				<?php if ( is_archive() ) : ?>
					<?php the_archive_description( '<div class="vbn-archive-desc">', '</div>' ); ?>
				<?php endif; ?>

				<?php if ( have_posts() ) : ?>
					<div class="row">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/card-post' );
						endwhile;
						?>
					</div>
					<?php
					the_posts_pagination(
						array(
							'mid_size'           => 1,
							'prev_text'          => '<i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i><span class="screen-reader-text">Trang trước</span>',
							'next_text'          => '<i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i><span class="screen-reader-text">Trang sau</span>',
							'screen_reader_text' => 'Phân trang',
						)
					);
					?>
				<?php else : ?>
					<div class="vbn-empty">
						<h2>Chưa có nội dung phù hợp</h2>
						<p><?php echo is_search() ? 'Thử từ khóa ngắn hơn, ví dụ "hàng ghép" hoặc "bảng giá".' : 'Mục này chưa có bài viết.'; ?></p>
						<?php get_search_form(); ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="col-lg-4"><?php get_sidebar(); ?></div>
		</div>
	</div>
</div>
<?php
get_footer();
