<?php
/**
 * Chi tiết bài viết.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();
?>
<div class="blog-details-area">
	<div class="container">
		<div class="row">
			<div class="col-lg-8">
				<?php
				while ( have_posts() ) :
					the_post();
					$share_url   = rawurlencode( get_permalink() );
					$share_title = rawurlencode( html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ) );
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
							<div class="blog-details-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
						<?php endif; ?>
						<div class="blog-details-content">
							<div class="meta-blog">
								<span class="mate-text"><?php echo esc_html( vbn_author() ); ?></span>
								<span><i class="fa-regular fa-calendar-days"></i><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></time></span>
								<?php if ( has_category() ) : ?>
									<span><img src="<?php echo vbn_img( 'inner-image/category-icon.png' ); ?>" alt=""><?php the_category( ', ' ); ?></span>
								<?php endif; ?>
							</div>
							<div class="vbn-content"><?php the_content(); ?></div>
							<?php get_template_part( 'template-parts/page-links' ); ?>
							<?php vbn_home_link(); ?>
						</div>
						<div class="blog-details-socila-box">
							<div class="row align-items-center">
								<div class="col-md-6"><div class="blog-details-category"><?php the_tags( '<span>', '</span><span>', '</span>' ); ?></div></div>
								<div class="col-md-6">
									<div class="blog-details-social-icon"><ul>
										<li><a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url ); ?>" target="_blank" rel="noopener" aria-label="Chia sẻ Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
										<li><a href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $share_url . '&text=' . $share_title ); ?>" target="_blank" rel="noopener" aria-label="Chia sẻ X"><i class="fa-brands fa-x-twitter"></i></a></li>
										<li><a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $share_url ); ?>" target="_blank" rel="noopener" aria-label="Chia sẻ LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a></li>
									</ul></div>
								</div>
							</div>
						</div>
					</article>
					<?php
					the_post_navigation(
						array(
							'prev_text'          => '<small>Bài trước</small>%title',
							'next_text'          => '<small>Bài sau</small>%title',
							'screen_reader_text' => 'Bài liền kề',
						)
					);
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
				endwhile;
				?>
			</div>
			<div class="col-lg-4"><?php get_sidebar(); ?></div>
		</div>
	</div>
</div>
<?php
get_footer();
