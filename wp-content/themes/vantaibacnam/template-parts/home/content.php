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
		<section class="container vbn-home-content"><div class="vbn-content">
			<?php
			// Dàn mục danh sách "Tên: mô tả" thành thẻ (CSS ở wp.css). Nội dung soạn trong trang không đổi.
			$vbn_html = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
			$vbn_html = preg_replace(
				array(
					'#<li>\s*(<a [^>]*>[^<]*</a>)\s*:\s*(.*?)</li>#su',
					'#<li>\s*([^<:]{2,60}):\s+(.*?)</li>#su',
				),
				array(
					'<li class="vbn-item is-link">$1<span>$2</span></li>',
					'<li class="vbn-item"><strong>$1</strong><span>$2</span></li>',
				),
				$vbn_html
			);
			echo $vbn_html; // phpcs:ignore WordPress.Security.EscapeOutput -- nội dung trang đã qua the_content.
			?>
		</div></section>
		<?php
	endif;
endwhile;
