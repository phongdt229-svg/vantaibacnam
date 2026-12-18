<?php
/**
 * Loại nội dung: dịch vụ, tuyến, đội ngũ, đánh giá, yêu cầu báo giá.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Trường phụ của từng loại: khóa meta => [ nhãn, kiểu ]. */
function vbn_meta_fields() {
	return array(
		'vbn_route'       => array(
			'vbn_from'      => array( 'Điểm đi', 'text' ),
			'vbn_to'        => array( 'Điểm đến', 'text' ),
			'vbn_duration'  => array( 'Thời gian dự kiến', 'text' ),
			'vbn_type'      => array( 'Hình thức vận chuyển', 'text' ),
			'vbn_frequency' => array( 'Lịch xuất bến', 'text' ),
		),
		'vbn_team'        => array(
			'vbn_role'      => array( 'Chức vụ', 'text' ),
			'vbn_facebook'  => array( 'Link Facebook', 'url' ),
			'vbn_instagram' => array( 'Link Instagram', 'url' ),
		),
		'vbn_testimonial' => array(
			'vbn_role'    => array( 'Chức vụ', 'text' ),
			'vbn_company' => array( 'Công ty', 'text' ),
			'vbn_stars'   => array( 'Số sao (1–5)', 'number' ),
		),
	);
}

add_action( 'init', 'vbn_register_types' );
function vbn_register_types() {
	$types = array(
		'vbn_service'     => array( 'Dịch vụ', 'dich-vu', 'dashicons-car', array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ) ),
		'vbn_route'       => array( 'Tuyến vận chuyển', 'tuyen-van-chuyen', 'dashicons-location-alt', array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ) ),
		'vbn_team'        => array( 'Đội ngũ', 'doi-ngu', 'dashicons-groups', array( 'title', 'editor', 'thumbnail', 'page-attributes' ) ),
		'vbn_testimonial' => array( 'Đánh giá', false, 'dashicons-star-filled', array( 'title', 'editor', 'thumbnail', 'page-attributes' ) ),
	);

	$position = 21;
	foreach ( $types as $type => $t ) {
		$public = (bool) $t[1];
		register_post_type(
			$type,
			array(
				'labels'              => array(
					'name'          => $t[0],
					'singular_name' => $t[0],
					'add_new'       => 'Thêm mới',
					'add_new_item'  => 'Thêm ' . $t[0],
					'edit_item'     => 'Sửa ' . $t[0],
					'all_items'     => 'Tất cả',
					'search_items'  => 'Tìm ' . $t[0],
					'not_found'     => 'Chưa có mục nào.',
				),
				'public'              => $public,
				'show_ui'             => true,
				'exclude_from_search' => ! $public,
				'has_archive'         => $t[1],
				'rewrite'             => $public ? array(
					'slug'       => $t[1],
					'with_front' => false,
				) : false,
				'menu_icon'           => $t[2],
				'menu_position'       => $position++,
				'supports'            => $t[3],
				'show_in_rest'        => $public,
			)
		);
	}

	// Yêu cầu báo giá chứa số điện thoại khách: chỉ quản trị viên xem được.
	$cap = 'manage_options';
	register_post_type(
		'vbn_lead',
		array(
			'labels'        => array(
				'name'          => 'Yêu cầu báo giá',
				'singular_name' => 'Yêu cầu báo giá',
				'edit_item'     => 'Chi tiết yêu cầu',
				'not_found'     => 'Chưa có yêu cầu nào.',
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_rest'  => false,
			'menu_icon'     => 'dashicons-email-alt',
			'menu_position' => 26,
			'supports'      => array( 'title', 'editor' ),
			'map_meta_cap'  => false,
			'capabilities'  => array(
				'edit_post'          => $cap,
				'read_post'          => $cap,
				'delete_post'        => $cap,
				'edit_posts'         => $cap,
				'edit_others_posts'  => $cap,
				'delete_posts'       => $cap,
				'publish_posts'      => $cap,
				'read_private_posts' => $cap,
				'create_posts'       => 'do_not_allow',
			),
		)
	);
}

add_action( 'after_switch_theme', 'vbn_flush_rules' );
function vbn_flush_rules() {
	vbn_register_types();
	flush_rewrite_rules();
}

add_action( 'add_meta_boxes', 'vbn_add_meta_boxes' );
function vbn_add_meta_boxes() {
	foreach ( array_keys( vbn_meta_fields() ) as $type ) {
		add_meta_box( 'vbn_info', 'Thông tin thêm', 'vbn_render_meta_box', $type, 'normal', 'high' );
	}
}

function vbn_render_meta_box( $post ) {
	$all = vbn_meta_fields();
	wp_nonce_field( 'vbn_meta_' . $post->ID, 'vbn_meta_nonce' );
	foreach ( $all[ $post->post_type ] as $key => $field ) {
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><input class="widefat" type="%3$s" id="%1$s" name="%1$s" value="%4$s"%5$s></p>',
			esc_attr( $key ),
			esc_html( $field[0] ),
			esc_attr( $field[1] ),
			esc_attr( get_post_meta( $post->ID, $key, true ) ),
			'number' === $field[1] ? ' min="1" max="5"' : ''
		);
	}
}

add_action( 'save_post', 'vbn_save_meta', 10, 2 );
function vbn_save_meta( $post_id, $post ) {
	$all = vbn_meta_fields();
	if ( ! isset( $all[ $post->post_type ], $_POST['vbn_meta_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( $_POST['vbn_meta_nonce'] ), 'vbn_meta_' . $post_id )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( $all[ $post->post_type ] as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- làm sạch ngay bên dưới.
		if ( 'url' === $field[1] ) {
			$value = esc_url_raw( $raw );
		} elseif ( 'number' === $field[1] ) {
			$value = min( 5, max( 1, absint( $raw ) ) );
		} else {
			$value = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, $key, $value );
	}
}
