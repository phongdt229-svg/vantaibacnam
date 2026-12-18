<?php
/**
 * Banner trang chủ.
 *
 * @package vantaibacnam
 */

$hero_image = vbn_opt( 'hero_image' ) ? vbn_opt( 'hero_image' ) : VBN_URL . '/assets/images/main-home/banner-img.png';
?>
<div class="banner-section-one">
	<div class="container-fulid">
		<div class="row">
			<div class="col-lg-6">
				<div class="banner-content-wrap">
					<div class="banner-title"><h1 class="text-anime-3"><?php echo vbn_br( vbn_opt( 'hero_title' ) ); ?></h1></div>
					<div class="banner-info-box">
						<div class="banner-btn"><a href="#bang-gia">Xem bảng giá<i class="fa-solid fa-arrow-right"></i></a></div>
						<div class="banner-call-info">
							<div class="call-text vbn-h2"><?php echo esc_html( vbn_opt( 'hero_hotline' ) ); ?></div>
							<div class="call-number vbn-h3"><a href="<?php echo esc_url( vbn_tel() ); ?>"><?php echo esc_html( vbn_opt( 'phone' ) ); ?></a></div>
						</div>
					</div>
					<div class="banner-botton-since">
						<div class="since-title">
							<?php if ( vbn_opt( 'hero_since' ) ) : ?>
								<h4>Hoạt động từ <span><?php echo esc_html( vbn_opt( 'hero_since' ) ); ?></span></h4>
							<?php endif; ?>
							<h5><?php echo esc_html( vbn_opt( 'hero_warehouse' ) ); ?></h5>
						</div>
						<div class="banner-desc"><p><?php echo esc_html( vbn_opt( 'hero_desc' ) ); ?></p></div>
					</div>
					<div class="banner-shape5"><figure><img src="<?php echo vbn_img( 'main-home/banner-right-shape.png' ); ?>" alt=""></figure></div>
					<div class="banner-shape6"><figure><img src="<?php echo vbn_img( 'main-home/plane.png' ); ?>" alt=""></figure></div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="banner-wrapper">
					<div class="banner-thumb"><figure><img fetchpriority="high" src="<?php echo esc_url( $hero_image ); ?>" alt="Xe tải vận chuyển hàng hóa Bắc Nam"></figure></div>
					<div class="banner-shape1"><figure><img src="<?php echo vbn_img( 'main-home/banner-img2.png' ); ?>" alt=""></figure></div>
					<div class="banner-shape2"><figure><img src="<?php echo vbn_img( 'main-home/arrow.png' ); ?>" alt=""></figure></div>
					<?php if ( vbn_opt( 'hero_badge' ) ) : ?>
						<div class="safly-list"><h4><i class="fa-solid fa-circle-check"></i><?php echo esc_html( vbn_opt( 'hero_badge' ) ); ?></h4></div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>
