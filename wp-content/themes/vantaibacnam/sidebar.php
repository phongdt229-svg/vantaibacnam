<?php
/**
 * Cột bên Tin tức: widget đã thêm, hoặc bộ mặc định theo mẫu.
 *
 * @package vantaibacnam
 */

if ( is_active_sidebar( 'blog' ) ) {
	echo '<aside class="vbn-sidebar">';
	dynamic_sidebar( 'blog' );
	echo '</aside>';
	return;
}

$side_categories = get_categories( array( 'number' => 8 ) );
$side_tags       = get_tags( array( 'number' => 12, 'orderby' => 'count', 'order' => 'DESC' ) );
$side_posts      = get_posts( array( 'numberposts' => 4, 'exclude' => is_single() ? array( get_queried_object_id() ) : array() ) );
?>
<aside class="vbn-sidebar">
	<div class="widget-sidber"><?php get_search_form(); ?></div>

	<?php if ( $side_categories ) : ?>
		<div class="widget-sidber">
			<div class="widget-sidber-content"><h2>Danh mục</h2></div>
			<div class="widget-category"><ul>
				<?php foreach ( $side_categories as $side_category ) : ?>
					<li><a href="<?php echo esc_url( get_category_link( $side_category ) ); ?>"><img src="<?php echo vbn_img( 'inner-image/category-icon.png' ); ?>" alt=""><?php echo esc_html( $side_category->name ); ?><i class="fa-solid fa-arrow-right-long"></i></a></li>
				<?php endforeach; ?>
			</ul></div>
		</div>
	<?php endif; ?>

	<?php if ( $side_posts ) : ?>
		<div class="widget-sidber">
			<div class="widget-sidber-content"><h2>Bài viết mới</h2></div>
			<?php foreach ( $side_posts as $side_post ) : ?>
				<div class="sidber-widget-recent-post">
					<?php if ( has_post_thumbnail( $side_post ) ) : ?>
						<div class="recent-widget-thumb"><?php echo get_the_post_thumbnail( $side_post, 'thumbnail', array( 'alt' => '' ) ); ?></div>
					<?php endif; ?>
					<div class="recent-widget-content">
						<a href="<?php echo esc_url( get_permalink( $side_post ) ); ?>"><?php echo esc_html( get_the_title( $side_post ) ); ?></a>
						<p><?php echo esc_html( get_the_date( 'd/m/Y', $side_post ) ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $side_tags ) : ?>
		<div class="widget-sidber">
			<div class="widget-sidber-content"><h2>Thẻ</h2></div>
			<div class="widget-catefories-tags">
				<?php foreach ( $side_tags as $side_tag ) : ?>
					<a href="<?php echo esc_url( get_tag_link( $side_tag ) ); ?>"><?php echo esc_html( $side_tag->name ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</aside>
