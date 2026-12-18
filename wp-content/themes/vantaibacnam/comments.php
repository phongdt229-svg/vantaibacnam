<?php
/**
 * Bình luận.
 *
 * @package vantaibacnam
 */

if ( post_password_required() ) {
	return;
}

$commenter = wp_get_current_commenter();
$required  = get_option( 'require_name_email' );
$star      = $required ? ' *' : '';
$attr      = $required ? ' required' : '';
?>
<div class="single-comment-area" id="comments">
	<?php if ( have_comments() ) : ?>
		<div class="blog-details-comment-title"><h2><?php echo esc_html( number_format_i18n( get_comments_number() ) . ' bình luận' ); ?></h2></div>
		<ol class="vbn-comments">
			<?php
			wp_list_comments(
				array(
					'style'    => 'ol',
					'callback' => 'vbn_comment',
				)
			);
			?>
		</ol>
		<?php the_comments_pagination( array( 'screen_reader_text' => 'Phân trang bình luận' ) ); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() ) : ?>
		<p>Đã đóng bình luận.</p>
	<?php endif; ?>

	<div class="blog-details-contact">
		<?php
		comment_form(
			array(
				'title_reply'          => 'Gửi bình luận',
				'title_reply_before'   => '<div class="blog-details-contact-title"><h2 id="reply-title">',
				'title_reply_after'    => '</h2></div>',
				'label_submit'         => 'Gửi bình luận',
				'comment_notes_before' => '<p class="vbn-note">Email của bạn không được hiển thị công khai.</p>',
				'submit_field'         => '<div class="blog-details-submi-button">%1$s %2$s</div>',
				'submit_button'        => '<button name="%1$s" type="submit" id="%2$s" class="%3$s">%4$s</button>',
				'comment_field'        => '<div class="contact-input-box"><textarea name="comment" id="comment" placeholder="Nội dung bình luận *" aria-label="Nội dung bình luận" maxlength="65525" required></textarea></div>',
				'fields'               => array(
					'author' => '<div class="contact-input-box"><input type="text" name="author" value="' . esc_attr( $commenter['comment_author'] ) . '" placeholder="' . esc_attr( 'Họ tên' . $star ) . '" aria-label="Họ tên" maxlength="245" autocomplete="name"' . $attr . '></div>',
					'email'  => '<div class="contact-input-box"><input type="email" name="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" placeholder="' . esc_attr( 'Email' . $star ) . '" aria-label="Email" maxlength="100" autocomplete="email"' . $attr . '></div>',
				),
			)
		);
		?>
	</div>
</div>
