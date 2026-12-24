<?php
/**
 * Giao diện → Nhập nội dung mẫu. Chạy lại không tạo trùng, không ghi đè nội dung đã có.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'vbn_demo_menu' );
function vbn_demo_menu() {
	add_theme_page( 'Nhập nội dung mẫu', 'Nhập nội dung mẫu', 'manage_options', 'vbn-demo', 'vbn_demo_page' );
}

function vbn_demo_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Nhập nội dung mẫu</h1>';
	if ( isset( $_POST['vbn_demo'] ) ) {
		check_admin_referer( 'vbn_demo' );
		printf( '<div class="notice notice-success"><p>Đã tạo %d mục mới. Mục đã có được giữ nguyên.</p></div>', absint( vbn_demo_import() ) );
	}
	echo '<p>Tạo trang, dịch vụ, tuyến, đội ngũ, đánh giá, bài viết và menu theo mẫu thiết kế. Đội ngũ và đánh giá là dữ liệu mẫu nên được lưu ở dạng nháp, hãy thay bằng thông tin thật rồi bấm Đăng.</p>';
	echo '<form method="post">';
	wp_nonce_field( 'vbn_demo' );
	submit_button( 'Nhập nội dung mẫu', 'primary', 'vbn_demo' );
	echo '</form></div>';
}

/** Đoạn văn, tiêu đề (##) và danh sách (-) → khối Gutenberg. */
function vbn_demo_inline( $text ) {
	return preg_replace_callback(
		'/\[([^\]]+)\]\((\/[^)\s]*)\)/',
		function ( $m ) {
			return '<a href="' . esc_url( home_url( $m[2] ) ) . '">' . $m[1] . '</a>';
		},
		esc_html( $text )
	);
}

function vbn_demo_blocks( $text ) {
	$out  = '';
	$list = '';
	$rows = array();
	foreach ( array_merge( explode( "\n", $text ), array( '' ) ) as $line ) {
		$line = trim( $line );
		// Bảng: "| a | b |", dòng đầu là tiêu đề, dòng "|---|" bị bỏ qua.
		if ( 0 === strpos( $line, '|' ) ) {
			if ( ! preg_match( '/^\|[\s:|-]+\|$/', $line ) ) {
				$rows[] = array_map( 'trim', explode( '|', trim( $line, '|' ) ) );
			}
			continue;
		}
		if ( $rows ) {
			$out .= vbn_demo_table( $rows );
			$rows = array();
		}
		if ( 0 === strpos( $line, '- ' ) ) {
			$list .= '<!-- wp:list-item --><li>' . vbn_demo_inline( substr( $line, 2 ) ) . '</li><!-- /wp:list-item -->';
			continue;
		}
		if ( $list ) {
			$out .= '<!-- wp:list --><ul class="wp-block-list">' . $list . "</ul><!-- /wp:list -->\n\n";
			$list = '';
		}
		if ( preg_match( '/^!\[([^\]]*)\]\(([^)\s]+)\)$/', $line, $m ) ) {
			// Ảnh của theme: "![mô tả](van-tai/ten-anh.webp)".
			$out .= '<!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="' . esc_url( VBN_URL . '/assets/images/' . $m[2] ) . '" alt="' . esc_attr( $m[1] ) . "\" /></figure><!-- /wp:image -->\n\n";
		} elseif ( 0 === strpos( $line, '### ' ) ) {
			$out .= '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html( substr( $line, 4 ) ) . "</h3><!-- /wp:heading -->\n\n";
		} elseif ( 0 === strpos( $line, '## ' ) ) {
			$out .= '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( substr( $line, 3 ) ) . "</h2><!-- /wp:heading -->\n\n";
		} elseif ( '' !== $line ) {
			$out .= '<!-- wp:paragraph --><p>' . vbn_demo_inline( $line ) . "</p><!-- /wp:paragraph -->\n\n";
		}
	}
	return trim( $out );
}

/** Khối bảng Gutenberg từ các dòng đã tách ô; dòng đầu là tiêu đề. */
function vbn_demo_table( $rows ) {
	$cell = function ( $row, $tag ) {
		$html = '';
		foreach ( $row as $c ) {
			$html .= '<' . $tag . '>' . vbn_demo_inline( $c ) . '</' . $tag . '>';
		}
		return '<tr>' . $html . '</tr>';
	};
	$head = $cell( array_shift( $rows ), 'th' );
	$body = '';
	foreach ( $rows as $row ) {
		$body .= $cell( $row, 'td' );
	}
	return '<!-- wp:table --><figure class="wp-block-table"><table class="has-fixed-layout"><thead>' . $head . '</thead><tbody>' . $body . "</tbody></table></figure><!-- /wp:table -->\n\n";
}

/** Chép ảnh của theme vào Thư viện (mỗi ảnh một lần). */
function vbn_demo_image( $path, $title ) {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_vbn_demo_image', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $path, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $found ) {
		return $found[0];
	}
	$source = VBN_PATH . '/assets/images/' . $path;
	if ( ! is_readable( $source ) ) {
		return 0;
	}
	$upload = wp_upload_bits( sanitize_title( $title ) . '.' . pathinfo( $source, PATHINFO_EXTENSION ), null, file_get_contents( $source ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_title'     => $title,
			'post_mime_type' => $type['type'],
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_vbn_demo_image', $path );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	return $id;
}

/**
 * Tạo một mục nếu chưa có mục cùng slug.
 *
 * @return array [ ID, 1 nếu vừa tạo ].
 */
function vbn_demo_item( $type, $slug, $title, $args = array() ) {
	$existing = get_page_by_path( $slug, OBJECT, $type );
	if ( $existing ) {
		// Trang nháp "Chính sách bảo mật" WordPress tự tạo và chưa ai sửa: thay bằng nội dung của theme.
		if ( 'draft' === $existing->post_status && (int) get_option( 'wp_page_for_privacy_policy' ) === $existing->ID && $existing->post_date === $existing->post_modified && ! empty( $args['content'] ) ) {
			wp_update_post(
				wp_slash(
					array(
						'ID'           => $existing->ID,
						'post_status'  => 'publish',
						'post_title'   => $title,
						'post_content' => vbn_demo_blocks( $args['content'] ),
					)
				)
			);
			return array( $existing->ID, 1 );
		}
		return array( $existing->ID, 0 );
	}
	$id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => $type,
				// Người và lời đánh giá mẫu không có thật: để nháp, chờ thay bằng thông tin thật.
				'post_status'  => in_array( $type, array( 'vbn_team', 'vbn_testimonial' ), true ) ? 'draft' : 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_date'    => isset( $args['date'] ) ? $args['date'] : current_time( 'mysql' ),
				'post_excerpt' => isset( $args['excerpt'] ) ? $args['excerpt'] : '',
				'post_content' => isset( $args['content'] ) ? vbn_demo_blocks( $args['content'] ) : '',
				'menu_order'   => isset( $args['order'] ) ? $args['order'] : 0,
				'meta_input'   => isset( $args['meta'] ) ? $args['meta'] : array(),
			)
		)
	);
	if ( ! $id ) {
		return array( 0, 0 );
	}
	if ( ! empty( $args['image'] ) ) {
		$image = vbn_demo_image( $args['image'], $title );
		if ( $image ) {
			set_post_thumbnail( $id, $image );
		}
	}
	return array( $id, 1 );
}

function vbn_demo_import() {
	$created = 0;
	$ids     = array();
	foreach ( require VBN_PATH . '/inc/demo-content.php' as $type => $items ) {
		foreach ( $items as $order => $item ) {
			$item['order'] = 'post' === $type ? 0 : $order + 1;
			if ( 'post' === $type ) {
				// Cách nhau một phút để giữ đúng thứ tự mới → cũ.
				$item['date'] = wp_date( 'Y-m-d H:i:s', time() - ( count( $items ) - $order ) * MINUTE_IN_SECONDS );
			}
			list( $id, $new ) = vbn_demo_item( $type, $item['slug'], $item['title'], $item );
			$ids[ $item['slug'] ] = $id;
			$created             += $new;

			if ( $new && 'post' === $type ) {
				$term = term_exists( 'Cẩm nang', 'category' );
				$term = $term ? $term : wp_insert_term( 'Cẩm nang', 'category', array( 'slug' => 'cam-nang' ) );
				if ( ! is_wp_error( $term ) ) {
					wp_set_post_terms( $id, array( (int) $term['term_id'] ), 'category' );
				}
				wp_set_post_terms( $id, $item['tags'], 'post_tag' );
			}
		}
	}

	// Chỉ đặt trang chủ khi site đang để mặc định.
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['trang-chu'] );
		update_option( 'page_for_posts', $ids['tin-tuc'] );
	}

	// Thay trang nháp "Privacy Policy" của WordPress, không đổi nếu đã chọn một trang đang đăng.
	if ( ! get_privacy_policy_url() ) {
		update_option( 'wp_page_for_privacy_policy', $ids['chinh-sach-bao-mat'] );
	}

	vbn_demo_menus( $ids );
	flush_rewrite_rules();
	return $created;
}

/** Tạo menu chính, chỉ khi vị trí này còn trống. */
function vbn_demo_menus( $ids ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! empty( $locations['primary'] ) || wp_get_nav_menu_object( 'Menu chính' ) ) {
		return;
	}
	$menu = wp_create_nav_menu( 'Menu chính' );
	if ( is_wp_error( $menu ) ) {
		return;
	}

	$add = static function ( $title, $type, $object, $object_id, $parent = 0 ) use ( $menu ) {
		return wp_update_nav_menu_item(
			$menu,
			0,
			array(
				'menu-item-title'     => $title,
				'menu-item-type'      => $type,
				'menu-item-object'    => $object,
				'menu-item-object-id' => $object_id,
				'menu-item-parent-id' => $parent,
				'menu-item-status'    => 'publish',
			)
		);
	};

	$add( 'Trang chủ', 'post_type', 'page', $ids['trang-chu'] );
	$add( 'Giới thiệu', 'post_type', 'page', $ids['gioi-thieu'] );
	foreach ( array( 'vbn_service' => 'Dịch vụ', 'vbn_route' => 'Tuyến vận chuyển' ) as $type => $label ) {
		$parent = $add( $label, 'post_type_archive', $type, 0 );
		foreach ( vbn_query( $type )->posts as $item ) {
			$add( $item->post_title, 'post_type', $type, $item->ID, $parent );
		}
	}
	$add( 'Tin tức', 'post_type', 'page', $ids['tin-tuc'] );
	$add( 'Liên hệ', 'post_type', 'page', $ids['lien-he'] );

	$locations['primary'] = $menu;
	set_theme_mod( 'nav_menu_locations', $locations );
}
