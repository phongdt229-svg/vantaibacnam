<?php
/**
 * Chân trang.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Khối tin tức trên chân trang. Trang chủ đã có sẵn; trang tin, chuyên mục, tìm kiếm thì không lặp lại.
if ( ! is_front_page() && ! is_home() && ! is_search() && ! is_404() && ( ! is_archive() || is_post_type_archive() ) ) {
	get_template_part( 'template-parts/home/blog' );
}
?>
	</main>

	<footer class="main-footer-one">
		<div class="auto-container">
			<div class="footer-top-section">
				<div class="row">
					<div class="col-lg-6"><?php vbn_sec_title( 'Liên hệ', vbn_opt( 'footer_cta' ), 'text-white text-anime-3', '', false ); ?></div>
					<div class="col-lg-6">
						<div class="footer-circle">
							<div class="circle-icon">
								<a href="<?php echo esc_url( vbn_contact_url() ); ?>" aria-label="Nhận báo giá"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/cta-icon.png' ); ?>" alt=""></a>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="main-footer-section">
				<div class="auto-container">
					<div class="row">
						<div class="col-xl-3 col-lg-12 col-md-6">
							<div class="footer-widget-content social">
								<div class="logo"><?php vbn_logo( true ); ?></div>
								<div class="footer-desc"><?php echo esc_html( vbn_opt( 'footer_desc' ) ); ?></div>
								<?php vbn_socials( 'footer-social' ); ?>
							</div>
						</div>
						<div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
							<div class="footer-widget-content">
								<h2 class="footer-title">Công ty</h2>
								<?php
								vbn_footer_menu(
									'footer-1',
									array_filter(
										array(
											'Trang chủ'  => home_url( '/' ),
											'Giới thiệu' => vbn_page_url( 'about' ),
											'Đội ngũ'    => vbn_query( 'vbn_team', 1 )->have_posts() ? get_post_type_archive_link( 'vbn_team' ) : '',
											'Liên hệ'    => vbn_contact_url(),
										)
									)
								);
								?>
							</div>
						</div>
						<div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
							<div class="footer-widget-content">
								<h2 class="footer-title">Liên kết</h2>
								<?php
								vbn_footer_menu(
									'footer-2',
									array(
										'Bảng giá cước' => home_url( '/#bang-gia' ),
										'Dịch vụ'       => get_post_type_archive_link( 'vbn_service' ),
										'Tuyến vận chuyển' => get_post_type_archive_link( 'vbn_route' ),
										'Tin tức'       => vbn_blog_url(),
									)
								);
								?>
							</div>
						</div>
						<div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
							<div class="footer-widget-content">
								<h2 class="footer-title">Liên hệ</h2>
								<div class="footer-content">
									<div class="location"><span>Địa chỉ</span><?php echo esc_html( vbn_opt( 'address' ) ); ?></div>
									<ul class="contact-info">
										<li class="email-address"><a href="<?php echo esc_url( vbn_tel() ); ?>"><?php echo esc_html( vbn_opt( 'phone' ) ); ?></a></li>
										<li class="email-address"><a href="mailto:<?php echo esc_attr( vbn_opt( 'email' ) ); ?>"><?php echo esc_html( vbn_opt( 'email' ) ); ?></a></li>
									</ul>
								</div>
							</div>
						</div>
						<?php dynamic_sidebar( 'footer' ); ?>
					</div>
				</div>
				<div class="footer-shape"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/footer-shape.png' ); ?>" alt=""></div>
			</div>

			<div class="footer-bottom">
				<div class="auto-container">
					<div class="row">
						<div class="col-lg-6">
							<div class="copyright-text">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>. Bảo lưu mọi quyền.</div>
						</div>
						<div class="col-lg-6">
							<div class="footer-bottom-menu">
								<?php if ( has_nav_menu( 'legal' ) ) : ?>
									<?php
									wp_nav_menu(
										array(
											'theme_location' => 'legal',
											'container'      => false,
											'depth'          => 1,
										)
									);
									?>
								<?php else : ?>
									<ul>
										<?php if ( get_privacy_policy_url() ) : ?>
											<li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Chính sách bảo mật</a></li>
										<?php endif; ?>
										<?php $terms = get_page_by_path( 'dieu-khoan-dich-vu' ); ?>
										<?php if ( $terms && 'publish' === $terms->post_status ) : ?>
											<li><a href="<?php echo esc_url( get_permalink( $terms ) ); ?>">Điều khoản dịch vụ</a></li>
										<?php endif; ?>
										<li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">Câu hỏi thường gặp</a></li>
									</ul>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>

	<div class="scroll-to-top scroll-to-target" data-target="html" role="button" aria-label="Lên đầu trang"><span class="fa fa-angle-up"></span></div>
</div>
<?php get_template_part( 'template-parts/float-contact' ); ?>
<?php wp_footer(); ?>
</body>
</html>
