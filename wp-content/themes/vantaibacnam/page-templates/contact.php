<?php
/**
 * Template Name: Liên hệ
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();
?>
<section class="contact-section-home2-classic inner">
	<div class="row g-0">
		<div class="col-xl-6">
			<div class="contact-thumb">
				<figure class="reveal"><img src="<?php echo vbn_img( 'van-tai/tu-van-bao-gia-van-chuyen.webp' ); ?>" alt="Nhân viên tư vấn báo giá vận chuyển hàng Bắc Nam"></figure>
				<div class="contact-autor-info">
					<?php if ( vbn_opt( 'stat_customers' ) ) : ?>
						<div class="autor-img-box">
							<div class="author-image"><img src="<?php echo vbn_img( 'home2/contact-autor1.png' ); ?>" alt="<?php esc_attr_e( 'Khách hàng của Vận Tải Bắc Nam', 'vantaibacnam' ); ?>"></div>
							<div class="author-image"><img src="<?php echo vbn_img( 'home2/contact-autor2.png' ); ?>" alt="<?php esc_attr_e( 'Khách hàng của Vận Tải Bắc Nam', 'vantaibacnam' ); ?>"></div>
							<div class="autor-number"><?php echo esc_html( vbn_opt( 'stat_customers' ) ); ?>k+</div>
						</div>
						<p class="autor-desc">Khách hàng tin tưởng</p>
					<?php else : ?>
						<div class="autor-img-box"><div class="autor-number">VAT</div></div>
						<p class="autor-desc">Có hợp đồng, hóa đơn VAT</p>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<div class="col-xl-6">
			<div class="contact-form-box">
				<?php vbn_sec_title( 'Tư vấn', 'Nhận báo giá vận chuyển', 'title-anim', '', false ); ?>
				<?php vbn_contact_form(); ?>
			</div>
		</div>
	</div>
</section>

<div class="container vbn-page">
	<div class="row vbn-contact-cards">
		<div class="col-lg-3 col-sm-6"><div class="vbn-card"><i class="fa-solid fa-phone-volume"></i><h2>Hotline</h2><p><a href="<?php echo esc_url( vbn_tel() ); ?>"><?php echo esc_html( vbn_opt( 'phone' ) ); ?></a></p></div></div>
		<div class="col-lg-3 col-sm-6"><div class="vbn-card"><i class="fa-solid fa-envelope"></i><h2>Email</h2><p><a href="mailto:<?php echo esc_attr( vbn_opt( 'email' ) ); ?>"><?php echo esc_html( vbn_opt( 'email' ) ); ?></a></p></div></div>
		<div class="col-lg-3 col-sm-6"><div class="vbn-card"><i class="fa-solid fa-location-dot"></i><h2>Địa chỉ</h2><p><?php echo esc_html( vbn_opt( 'address' ) ); ?></p></div></div>
		<div class="col-lg-3 col-sm-6"><div class="vbn-card"><i class="fa-solid fa-clock"></i><h2>Giờ làm việc</h2><p><?php echo esc_html( vbn_opt( 'hours' ) ); ?></p></div></div>
	</div>
	<?php
	// Dán bản đồ Google (khối HTML tùy chỉnh) hoặc nội dung khác vào trang Liên hệ.
	while ( have_posts() ) :
		the_post();
		if ( trim( get_the_content() ) ) :
			?>
			<div class="vbn-content"><?php the_content(); ?></div>
			<?php
		endif;
	endwhile;
	?>
</div>
<?php
get_footer();
