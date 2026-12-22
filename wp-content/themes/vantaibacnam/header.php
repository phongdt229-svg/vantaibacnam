<?php
/**
 * Đầu trang.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta name="google-site-verification" content="GriEYcrUmX27G1RfkTP1cfvQo6dae-BxorU6kyJ0LiE" />
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
	<noscript><style>.preloader{display:none!important}.reveal{visibility:visible!important}</style></noscript>
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-QW0GG35NQK"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'G-QW0GG35NQK');
	</script>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text skip-link" href="#noi-dung">Đến nội dung chính</a>
<div class="page-wrapper">
	<div class="preloader"><div class="loader"></div></div>

	<header class="main-header <?php echo is_front_page() ? 'header-style-one' : 'inner_page__header'; ?>">
		<div class="header-lower">
			<div class="main-box">
				<div class="logo-box"><div class="logo"><?php vbn_logo(); ?></div></div>
				<div class="nav-outer">
					<nav class="nav main-menu" aria-label="Menu chính">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'menu_class'     => 'navigation',
								'menu_id'        => 'menu-chinh',
								'depth'          => 3,
								'fallback_cb'    => 'vbn_default_menu',
							)
						);
						?>
					</nav>
					<div class="outer-box">
						<div class="menu-btn">
							<a href="<?php echo esc_url( vbn_contact_url() ); ?>" class="theme-btn btn-style-one"><span class="btn-title">Nhận báo giá <i class="fa-solid fa-arrow-right"></i></span></a>
						</div>
						<div class="menubars-text"><a href="#menubar" data-bs-toggle="offcanvas" role="button">Danh mục</a></div>
						<button class="menubars" type="button" data-bs-toggle="offcanvas" data-bs-target="#menubar" aria-controls="menubar" aria-label="Mở thông tin liên hệ">
							<span></span><span></span><span></span>
						</button>
						<div class="mobile-nav-toggler" role="button" tabindex="0" aria-label="Mở menu"><span class="icon lnr-icon-bars"></span></div>
					</div>
				</div>
			</div>
		</div>

		<div class="mobile-menu">
			<div class="menu-backdrop"></div>
			<nav class="menu-box" aria-label="Menu di động">
				<div class="upper-box">
					<div class="nav-logo"><?php vbn_logo( true ); ?></div>
					<div class="close-btn" role="button" tabindex="0" aria-label="Đóng menu"><i class="icon fa fa-times"></i></div>
				</div>
				<ul class="navigation clearfix"><?php // script.js chép menu chính vào đây. ?></ul>
				<ul class="contact-list-one">
					<li><div class="contact-info-box">
						<i class="icon lnr-icon-phone-handset"></i>
						<span class="title">Gọi ngay</span>
						<a href="<?php echo esc_url( vbn_tel() ); ?>"><?php echo esc_html( vbn_opt( 'phone' ) ); ?></a>
					</div></li>
					<li><div class="contact-info-box">
						<span class="icon lnr-icon-envelope1"></span>
						<span class="title">Gửi email</span>
						<a href="mailto:<?php echo esc_attr( vbn_opt( 'email' ) ); ?>"><?php echo esc_html( vbn_opt( 'email' ) ); ?></a>
					</div></li>
					<li><div class="contact-info-box">
						<span class="icon lnr-icon-clock"></span>
						<span class="title">Giờ làm việc</span>
						<?php echo esc_html( vbn_opt( 'hours' ) ); ?>
					</div></li>
				</ul>
				<?php vbn_socials( 'social-links' ); ?>
			</nav>
		</div>

		<div class="sticky-header">
			<div class="auto-container">
				<div class="inner-container">
					<div class="logo"><?php vbn_logo(); ?></div>
					<div class="nav-outer">
						<nav class="main-menu" aria-label="Menu cố định">
							<div class="navbar-collapse show collapse clearfix">
								<ul class="navigation clearfix"><?php // script.js chép menu chính vào đây. ?></ul>
							</div>
						</nav>
						<div class="mobile-nav-toggler" role="button" tabindex="0" aria-label="Mở menu"><span class="icon lnr-icon-bars"></span></div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<div class="sidebar-area offcanvas offcanvas-end" id="menubar" tabindex="-1" aria-label="Thông tin liên hệ">
		<div class="offcanvas-header">
			<div class="logo"><?php vbn_logo( true ); ?></div>
			<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Đóng"><i class="fa-solid fa-xmark"></i></button>
		</div>
		<div class="offcanvas-body sidebar__body">
			<h5 class="text-white mb-20">Giới thiệu</h5>
			<p class="sidebar__text"><?php echo esc_html( vbn_opt( 'footer_desc' ) ); ?></p>
			<div class="sidebar__contact-info mt-30">
				<h5 class="text-white mb-20">Thông tin liên hệ</h5>
				<ul>
					<li><i class="fa-solid fa-location-dot"></i> <span><?php echo esc_html( vbn_opt( 'areas' ) ); ?></span></li>
					<li class="py-2"><i class="fa-solid fa-phone-volume"></i> <a href="<?php echo esc_url( vbn_tel() ); ?>"><?php echo esc_html( vbn_opt( 'phone' ) ); ?></a></li>
					<li><i class="fa-solid fa-paper-plane"></i> <a href="mailto:<?php echo esc_attr( vbn_opt( 'email' ) ); ?>"><?php echo esc_html( vbn_opt( 'email' ) ); ?></a></li>
				</ul>
			</div>
			<div class="sidebar__btns my-4">
				<a href="<?php echo esc_url( vbn_contact_url() ); ?>">Nhận báo giá</a>
				<a class="sign-in" href="<?php echo esc_url( vbn_tel() ); ?>">Gọi ngay</a>
			</div>
			<div class="sidebar__socials"><?php vbn_socials( 'vbn-socials' ); ?></div>
		</div>
	</div>

	<main id="noi-dung">
