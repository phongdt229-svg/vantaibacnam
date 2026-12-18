<?php
/**
 * Form nhận báo giá: lưu vào admin và gửi email. Shortcode: [bao_gia].
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_post_vbn_contact', 'vbn_handle_contact' );
add_action( 'admin_post_nopriv_vbn_contact', 'vbn_handle_contact' );
function vbn_handle_contact() {
	$back = wp_get_referer() ? remove_query_arg( 'bao-gia', wp_get_referer() ) : home_url( '/' );

	$nonce = isset( $_POST['vbn_nonce'] ) ? sanitize_key( $_POST['vbn_nonce'] ) : '';
	if ( ! wp_verify_nonce( $nonce, 'vbn_contact' ) ) {
		vbn_contact_redirect( $back, 'het-han' );
	}
	// Ô ẩn: người thật không thấy, chỉ bot điền.
	if ( ! empty( $_POST['vbn_website'] ) ) {
		vbn_contact_redirect( $back, 'ok' );
	}

	$data = array();
	foreach ( array( 'name', 'phone', 'service' ) as $key ) {
		$data[ $key ] = isset( $_POST[ 'vbn_' . $key ] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST[ 'vbn_' . $key ] ) ), 0, 120 ) : '';
	}
	$data['email']   = isset( $_POST['vbn_email'] ) ? sanitize_email( wp_unslash( $_POST['vbn_email'] ) ) : '';
	$data['message'] = isset( $_POST['vbn_message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['vbn_message'] ) ), 0, 3000 ) : '';

	$digits = preg_replace( '/\D/', '', $data['phone'] );
	if ( '' === $data['name'] || strlen( $digits ) < 9 || strlen( $digits ) > 15 ) {
		vbn_contact_redirect( $back, 'thieu' );
	}

	// Tối đa 5 lần gửi mỗi 10 phút từ một địa chỉ.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'vbn_rate_' . md5( wp_salt() . $ip );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		vbn_contact_redirect( $back, 'nhieu' );
	}
	set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );

	$body = sprintf(
		"Họ tên: %s\nĐiện thoại: %s\nEmail: %s\nDịch vụ: %s\n\n%s",
		$data['name'],
		$data['phone'],
		$data['email'],
		$data['service'],
		$data['message']
	);

	$id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'vbn_lead',
				'post_status'  => 'private',
				'post_title'   => $data['name'] . ' – ' . $data['phone'],
				'post_content' => esc_html( $body ),
			)
		)
	);

	$headers = $data['email'] ? array( 'Reply-To: ' . $data['email'] ) : array();
	$mailed  = wp_mail( get_option( 'admin_email' ), '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] Yêu cầu báo giá: ' . $data['name'], $body, $headers );

	vbn_contact_redirect( $back, ( $id || $mailed ) ? 'ok' : 'loi' );
}

function vbn_contact_redirect( $url, $status ) {
	wp_safe_redirect( add_query_arg( 'bao-gia', $status, $url ) . '#form-bao-gia' );
	exit;
}

function vbn_contact_notice() {
	$status   = isset( $_GET['bao-gia'] ) ? sanitize_key( $_GET['bao-gia'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- chỉ để hiển thị.
	$messages = array(
		'ok'      => 'Đã nhận yêu cầu. Chúng tôi sẽ gọi lại cho bạn để báo giá.',
		'thieu'   => 'Vui lòng nhập họ tên và số điện thoại hợp lệ.',
		'het-han' => 'Phiên gửi đã hết hạn. Vui lòng tải lại trang rồi gửi lại.',
		'nhieu'   => 'Bạn đã gửi nhiều lần liên tiếp. Vui lòng thử lại sau 10 phút hoặc gọi hotline.',
		'loi'     => 'Chưa gửi được yêu cầu. Vui lòng gọi hotline ' . vbn_opt( 'phone' ) . '.',
	);
	if ( isset( $messages[ $status ] ) ) {
		printf( '<p class="vbn-notice %s" role="status">%s</p>', 'ok' === $status ? 'is-ok' : 'is-error', esc_html( $messages[ $status ] ) );
	}
}

function vbn_contact_form() {
	$services = vbn_query( 'vbn_service' )->posts;
	?>
	<div id="form-bao-gia">
		<?php vbn_contact_notice(); ?>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="vbn_contact">
			<?php wp_nonce_field( 'vbn_contact', 'vbn_nonce' ); ?>
			<div class="vbn-hp" aria-hidden="true"><label>Website <input type="text" name="vbn_website" tabindex="-1" autocomplete="off"></label></div>
			<div class="row">
				<div class="col-md-6"><div class="form-box">
					<input type="text" name="vbn_name" placeholder="Họ và tên *" aria-label="Họ và tên" maxlength="120" autocomplete="name" required>
					<i class="fa-regular fa-circle-user"></i>
				</div></div>
				<div class="col-md-6"><div class="form-box">
					<input type="tel" name="vbn_phone" placeholder="Số điện thoại *" aria-label="Số điện thoại" maxlength="20" autocomplete="tel" required>
					<i class="fa-solid fa-circle-phone"></i>
				</div></div>
				<div class="col-md-6"><div class="form-box">
					<input type="email" name="vbn_email" placeholder="Email" aria-label="Email" maxlength="120" autocomplete="email">
					<i class="fa-solid fa-envelope"></i>
				</div></div>
				<div class="col-md-6"><div class="form-box"><div class="option-box">
					<select class="wide" name="vbn_service" aria-label="Dịch vụ cần báo giá">
						<option value="">Chọn dịch vụ</option>
						<?php foreach ( $services as $service ) : ?>
							<option value="<?php echo esc_attr( $service->post_title ); ?>"><?php echo esc_html( $service->post_title ); ?></option>
						<?php endforeach; ?>
					</select>
				</div></div></div>
				<div class="col-12"><div class="form-box message">
					<textarea name="vbn_message" cols="30" rows="10" maxlength="3000" placeholder="Loại hàng, khối lượng, điểm đi – điểm đến…" aria-label="Nội dung"></textarea>
				</div></div>
				<div class="contact-form">
					<button type="submit">Gửi yêu cầu báo giá<i class="fa-solid fa-arrow-right"></i></button>
				</div>
			</div>
		</form>
	</div>
	<?php
}

/** Chèn form vào bất kỳ bài/trang nào: [bao_gia]. */
add_shortcode( 'bao_gia', 'vbn_contact_shortcode' );
function vbn_contact_shortcode() {
	ob_start();
	echo '<div class="contact-section-home2-classic vbn-form-embed"><div class="contact-form-box">';
	vbn_contact_form();
	echo '</div></div>';
	return ob_get_clean();
}
