<?php
/**
 * Mạng xã hội của một thành viên, chỉ hiện khi có link.
 *
 * @package vantaibacnam
 */

$links = array_filter(
	array(
		'fa-facebook-f' => get_post_meta( get_the_ID(), 'vbn_facebook', true ),
		'fa-instagram'  => get_post_meta( get_the_ID(), 'vbn_instagram', true ),
	)
);
if ( ! $links ) {
	return;
}
?>
<ul class="team-social">
	<?php foreach ( $links as $icon => $url ) : ?>
		<li><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo 'fa-instagram' === $icon ? 'Instagram' : 'Facebook'; ?>"><i class="fa-brands <?php echo esc_attr( $icon ); ?>"></i></a></li>
	<?php endforeach; ?>
</ul>
