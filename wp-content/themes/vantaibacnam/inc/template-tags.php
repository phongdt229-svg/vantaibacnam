<?php
/**
 * Hàm dựng HTML dùng lại trong template.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** URL ảnh đi kèm theme (đã escape). */
function vbn_img( $path ) {
	$webp = preg_replace( '/\.(png|jpe?g)$/', '.webp', $path );
	if ( $webp !== $path && 0 !== strpos( $path, 'favicon' ) && file_exists( VBN_PATH . '/assets/images/' . $webp ) ) {
		$path = $webp; // Bản nhẹ hơn của cùng ảnh.
	}
	return esc_url( VBN_URL . '/assets/images/' . $path );
}

/** Tiêu đề khu vực: nhãn nhỏ + tiêu đề lớn. $desc để trống nếu không cần. */
function vbn_sec_title( $label, $title, $class = 'text-anime-3', $desc = '', $center = true ) {
	?>
	<div class="sec-title<?php echo $center ? ' text-center' : ''; ?>">
		<div class="section-sub-title">
			<p class="sub-title"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/sub-title-icon.png' ); ?>" alt=""><?php echo esc_html( $label ); ?></p>
		</div>
		<div class="section-title">
			<h2 class="title <?php echo esc_attr( $class ); ?>"><?php echo vbn_br( $title ); ?></h2>
		</div>
		<?php if ( $desc ) : ?>
			<div class="section-desc"><p><?php echo esc_html( $desc ); ?></p></div>
		<?php endif; ?>
	</div>
	<?php
}

/** Ảnh đại diện, có ảnh dự phòng của theme. */
function vbn_thumb( $size, $fallback, $alt = null ) {
	$alt = null === $alt ? get_the_title() : $alt;
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( $size, array( 'alt' => $alt ) );
		return;
	}
	printf( '<img loading="lazy" decoding="async" src="%s" alt="%s">', vbn_img( $fallback ), esc_attr( $alt ) );
}

/** Logo: ưu tiên logo tải lên trong Tùy biến. */
function vbn_logo( $plate = false ) {
	$image = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo' ), 'full' );
	if ( ! $image ) {
		$image = array( VBN_URL . '/assets/images/logo-vantaibacnam-440.webp', 440, 101 );
	}
	printf(
		'<a class="vbn-logo%s" href="%s"><img src="%s" width="%d" height="%d" alt="%s"></a>',
		$plate ? ' vbn-logo-plate' : '', // Thẻ nền trắng cho chỗ nền tối.
		esc_url( home_url( '/' ) ),
		esc_url( $image[0] ),
		(int) $image[1],
		(int) $image[2],
		esc_attr( get_bloginfo( 'name' ) )
	);
}

/** Mạng xã hội: chỉ hiện mục đã điền link. */
function vbn_socials( $class ) {
	$icons = array(
		'facebook'  => array( 'fa-facebook-f', 'Facebook' ),
		'x'         => array( 'fa-x-twitter', 'X' ),
		'pinterest' => array( 'fa-pinterest-p', 'Pinterest' ),
		'instagram' => array( 'fa-instagram', 'Instagram' ),
	);
	$html  = '';
	foreach ( $icons as $key => $icon ) {
		if ( vbn_opt( $key ) ) {
			$html .= sprintf( '<li><a href="%s" target="_blank" rel="noopener" aria-label="%s"><i class="fa-brands %s"></i></a></li>', esc_url( vbn_opt( $key ) ), esc_attr( $icon[1] ), esc_attr( $icon[0] ) );
		}
	}
	if ( $html ) {
		echo '<ul class="' . esc_attr( $class ) . '">' . $html . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput -- đã escape ở trên.
	}
}

/** URL trang đầu tiên dùng một page template; không có thì dùng $fallback. */
function vbn_page_url( $template, $fallback = '' ) {
	static $cache = array();
	if ( ! isset( $cache[ $template ] ) ) {
		$ids = get_posts(
			array(
				'post_type'   => 'page',
				'numberposts' => 1,
				'fields'      => 'ids',
				'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => 'page-templates/' . $template . '.php', // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$cache[ $template ] = $ids ? get_permalink( $ids[0] ) : '';
	}
	if ( $cache[ $template ] ) {
		return $cache[ $template ];
	}
	return $fallback ? $fallback : home_url( '/' );
}

function vbn_contact_url() {
	return vbn_page_url( 'contact', vbn_tel() );
}

function vbn_blog_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/' );
}

/** Menu mặc định khi chưa gán menu chính. */
function vbn_default_menu() {
	$items = array(
		'Trang chủ'  => home_url( '/' ),
		'Giới thiệu' => vbn_page_url( 'about' ),
		'Dịch vụ'    => get_post_type_archive_link( 'vbn_service' ),
		'Tuyến'      => get_post_type_archive_link( 'vbn_route' ),
		'Tin tức'    => vbn_blog_url(),
		'Liên hệ'    => vbn_contact_url(),
	);
	echo '<ul class="navigation">';
	foreach ( $items as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/** Menu chân trang: menu đã gán, hoặc danh sách mặc định [ nhãn => URL ]. */
function vbn_footer_menu( $location, $defaults ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'footer-menu',
				'depth'          => 1,
				'link_after'     => '<i class="fa-solid fa-arrow-right-long"></i>',
			)
		);
		return;
	}
	echo '<ul class="footer-menu">';
	foreach ( $defaults as $label => $url ) {
		printf( '<li><a href="%s">%s<i class="fa-solid fa-arrow-right-long"></i></a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/** Tiêu đề trang theo ngữ cảnh (chữ thuần, cần escape khi in). */
function vbn_page_title() {
	if ( is_home() ) {
		$id    = (int) get_option( 'page_for_posts' );
		$title = $id ? get_the_title( $id ) : 'Tin tức';
	} elseif ( is_search() ) {
		$title = 'Tìm kiếm: ' . get_search_query( false );
	} elseif ( is_404() ) {
		$title = 'Không tìm thấy trang';
	} elseif ( is_post_type_archive() ) {
		$title = post_type_archive_title( '', false );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$title = single_term_title( '', false );
	} elseif ( is_archive() ) {
		$title = wp_strip_all_tags( get_the_archive_title() );
	} else {
		$title = single_post_title( '', false );
	}
	return html_entity_decode( (string) $title, ENT_QUOTES, 'UTF-8' );
}

/** Các mục trung gian của đường dẫn: nhãn => URL. */
function vbn_breadcrumb_items() {
	$items = array( 'Trang chủ' => home_url( '/' ) );
	if ( is_singular( array( 'vbn_service', 'vbn_route', 'vbn_team' ) ) ) {
		$type                         = get_post_type_object( get_post_type() );
		$items[ $type->labels->name ] = get_post_type_archive_link( $type->name );
	} elseif ( is_singular( 'post' ) || is_category() || is_tag() || is_date() || is_author() ) {
		$items['Tin tức'] = vbn_blog_url();
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_queried_object_id() ) ) as $id ) {
			$items[ get_the_title( $id ) ] = get_permalink( $id );
		}
	}
	return $items;
}

function vbn_breadcrumb() {
	?>
	<div class="breadcumb-area">
		<div class="container">
			<div class="breadcumb-content text-center">
				<div class="breadcumb-title"><h1><?php echo esc_html( vbn_page_seo( 'h1' ) ? vbn_page_seo( 'h1' ) : vbn_page_title() ); ?></h1></div>
				<ul>
					<?php foreach ( vbn_breadcrumb_items() as $label => $url ) : ?>
						<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
					<li aria-current="page"><?php echo esc_html( vbn_page_title() ); ?></li>
				</ul>
			</div>
		</div>
	</div>
	<?php
}

/** Truy vấn nội dung theo thứ tự đã sắp. */
function vbn_query( $type, $count = -1 ) {
	return new WP_Query(
		array(
			'post_type'      => $type,
			'post_status'    => 'publish',
			'posts_per_page' => $count,
			'no_found_rows'  => true,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);
}

function vbn_stars( $count ) {
	$count = $count ? min( 5, max( 1, (int) $count ) ) : 5;
	echo '<ul aria-label="' . esc_attr( $count . '/5 sao' ) . '">' . str_repeat( '<li><i class="fa-solid fa-star"></i></li>', $count ) . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

function vbn_arrow_svg() {
	echo '<svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M11 23C10.1 23 9.10003 22.9 8.20003 22.6C7.70003 22.5 7.30003 21.9 7.50003 21.4C7.60003 20.9 8.20003 20.5 8.70003 20.7C11.8 21.5 15.1 20.6 17.4 18.4C20.9 14.9 20.9 9.19997 17.4 5.69998C13.9 2.19998 8.20003 2.19998 4.70003 5.69998C2.40003 7.99997 1.50003 11.3 2.40003 14.4C2.50003 14.9 2.20003 15.5 1.70003 15.6C1.20003 15.7 0.600027 15.4 0.500027 14.9C-0.599973 11.1 0.500026 6.99997 3.20003 4.19998C7.50003 -0.100024 14.5 -0.100024 18.8 4.19998C23.1 8.49997 23.1 15.5 18.8 19.8C16.7 21.9 13.9 23 11 23ZM4.00003 20C3.70003 20 3.50003 19.9 3.30003 19.7C2.90003 19.3 2.90003 18.7 3.30003 18.3L11.6 9.99997H8.00003C7.40003 9.99997 7.00003 9.59997 7.00003 8.99997C7.00003 8.39997 7.40003 7.99997 8.00003 7.99997H14C14.1 7.99997 14.3 7.99998 14.4 8.09998C14.5 8.09998 14.6 8.19998 14.7 8.29997C14.8 8.39997 14.8 8.49998 14.9 8.59998C15 8.69998 15 8.89997 15 8.99997V15C15 15.6 14.6 16 14 16C13.4 16 13 15.6 13 15V11.4L4.70003 19.7C4.50003 19.9 4.30003 20 4.00003 20Z" fill="#0B4654"/></svg>';
}

/** Tên tác giả; không để lộ khi tên hiển thị là một địa chỉ email. */
function vbn_author() {
	$name = get_the_author();
	return is_email( $name ) ? get_bloginfo( 'name' ) : $name;
}

/** Một bình luận (wp_list_comments tự đóng thẻ li). */
function vbn_comment( $comment, $args, $depth ) {
	?>
	<li id="comment-<?php comment_ID(); ?>" <?php comment_class(); ?>>
		<div class="blog-details-comment">
			<div class="blog-details-comment-reply">
				<?php
				comment_reply_link(
					array_merge(
						$args,
						array(
							'depth'     => $depth,
							'max_depth' => $args['max_depth'],
							'add_below' => 'comment',
						)
					)
				);
				?>
			</div>
			<div class="blog-details-comment-thumb"><?php echo get_avatar( $comment, 66 ); ?></div>
			<div class="blog-details-comment-content">
				<h3><?php comment_author_link(); ?></h3>
				<span><?php comment_date(); ?></span>
				<?php if ( '0' === $comment->comment_approved ) : ?>
					<p><em>Bình luận đang chờ duyệt.</em></p>
				<?php endif; ?>
				<?php comment_text(); ?>
			</div>
		</div>
	<?php
}

/** Liên kết nội bộ từ bài, dịch vụ, tuyến về trang chủ. */
function vbn_home_link() {
	printf(
		'<p class="vbn-home-link">Xem thêm dịch vụ <a href="%s">vận tải Bắc Nam</a>: bảng giá cước, các tuyến và câu hỏi thường gặp.</p>',
		esc_url( home_url( '/' ) )
	);
}

/** Ảnh của theme chèn trong nội dung (cú pháp "![mô tả](...)" ở demo-content): thêm kích thước và tải trễ để không xô lệch bố cục. */
add_filter( 'render_block_core/image', 'vbn_theme_image_size' );
function vbn_theme_image_size( $html ) {
	$base = VBN_URL . '/assets/images/';
	if ( false === strpos( $html, $base ) || false !== strpos( $html, ' width=' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'/<img src="([^"]+)"/',
		function ( $m ) use ( $base ) {
			$rel = 0 === strpos( $m[1], $base ) ? substr( $m[1], strlen( $base ) ) : '';
			$file = VBN_PATH . '/assets/images/' . $rel;
			$size = $rel && false === strpos( $rel, '..' ) && is_readable( $file ) ? wp_getimagesize( $file ) : false;
			return $size ? sprintf( '<img loading="lazy" decoding="async" width="%d" height="%d" src="%s"', $size[0], $size[1], $m[1] ) : $m[0];
		},
		$html
	);
}
