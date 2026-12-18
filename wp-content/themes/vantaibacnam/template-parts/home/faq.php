<?php
/**
 * Câu hỏi thường gặp.
 *
 * @package vantaibacnam
 */

$faqs = vbn_lines( 'faq_items', 2 );
if ( ! $faqs ) {
	return;
}
?>
<section class="seo-faq-section" id="faq">
	<div class="auto-container">
		<?php vbn_sec_title( 'Hỏi đáp', vbn_opt( 'faq_title' ), '' ); ?>
		<div class="seo-faq-list">
			<?php foreach ( $faqs as $i => $faq ) : ?>
				<details class="seo-faq-item"<?php echo 0 === $i ? ' open' : ''; ?>>
					<summary><h3><?php echo esc_html( $faq[0] ); ?></h3></summary>
					<p><?php echo esc_html( $faq[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
