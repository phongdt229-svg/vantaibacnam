<?php
/**
 * Cột bên của dịch vụ/tuyến: danh sách cùng loại + hộp liên hệ + widget.
 *
 * @package vantaibacnam
 */

$current = get_queried_object_id();
$type    = get_post_type( $current );
?>
<aside class="vbn-sidebar">
	<div class="widget-sidber">
		<div class="widget-sidber-content"><h2><?php echo esc_html( get_post_type_object( $type )->labels->name ); ?></h2></div>
		<div class="widget-category"><ul>
			<?php foreach ( vbn_query( $type, 20 )->posts as $item ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"<?php echo $item->ID === $current ? ' aria-current="page"' : ''; ?>><img src="<?php echo vbn_img( 'inner-image/category-icon.png' ); ?>" alt=""><?php echo esc_html( get_the_title( $item ) ); ?><i class="fa-solid fa-arrow-right-long"></i></a></li>
			<?php endforeach; ?>
		</ul></div>
	</div>
	<?php dynamic_sidebar( 'service' ); ?>
	<div class="widget-sidber-contact-box">
		<div class="widget-sidber-contact"><img src="<?php echo vbn_img( 'inner-image/sidber-cont-icon.png' ); ?>" alt=""></div>
		<p class="widget-sidber-contact-text">Gọi để nhận báo giá</p>
		<h3 class="widget-sidber-contact-number"><a href="<?php echo esc_url( vbn_tel() ); ?>"><?php echo esc_html( vbn_opt( 'phone' ) ); ?></a></h3>
		<span class="widget-sidber-contact-gmail"><i class="fa-solid fa-envelope"></i> <?php echo esc_html( vbn_opt( 'email' ) ); ?></span>
		<div class="widget-sidber-contact-btn"><a href="<?php echo esc_url( vbn_contact_url() ); ?>">Nhận báo giá<i class="fa-solid fa-arrow-right-long"></i></a></div>
	</div>
</aside>
