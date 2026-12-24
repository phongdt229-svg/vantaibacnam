<?php
/**
 * Giới thiệu trên trang chủ.
 *
 * @package vantaibacnam
 */

$icons = array( 'about.png', 'about2.png', 'about3.png' );
?>
<section class="about-section-one">
	<div class="auto-container">
		<div class="row about-sec">
			<div class="col-lg-6">
				<?php vbn_sec_title( 'Giới thiệu', vbn_opt( 'about_title' ), 'text-anime-3', vbn_opt( 'about_desc' ), false ); ?>
				<div class="logint-button"><a href="<?php echo esc_url( vbn_page_url( 'about' ) ); ?>">Tìm hiểu thêm<i class="fa-solid fa-arrow-right"></i><span></span></a></div>
			</div>
			<div class="col-lg-6">
				<div class="about-thumb fade-in"><figure class="reveal"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'van-tai/kiem-dem-hang-trong-kho.webp' ); ?>" alt="Nhân viên kiểm đếm hàng trong kho Vận Tải Bắc Nam"></figure></div>
				<div class="about-autor-box fade-in">
					<div class="autor-img-box">
						<div class="author-image"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/about-team-img.png' ); ?>" alt="<?php esc_attr_e( 'Khách hàng của Vận Tải Bắc Nam', 'vantaibacnam' ); ?>"></div>
						<div class="author-image"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/about-team-img2.png' ); ?>" alt="<?php esc_attr_e( 'Khách hàng của Vận Tải Bắc Nam', 'vantaibacnam' ); ?>"></div>
						<div class="autor-number">+<?php echo esc_html( vbn_opt( 'stat_staff' ) ); ?></div>
					</div>
					<div class="autor-desc"><p>Nhân sự chuyên nghiệp</p></div>
					<?php if ( vbn_opt( 'stat_years' ) ) : ?>
						<div class="about-counter">
							<div class="counter vbn-h2"><?php echo esc_html( vbn_opt( 'stat_years' ) ); ?></div>
							<span>+</span>
							<p>Năm kinh nghiệm</p>
						</div>
					<?php endif; ?>
					<div class="about-arrow"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/about-arrow-icon.png' ); ?>" alt=""></div>
				</div>
			</div>
		</div>
		<div class="row">
			<?php foreach ( array_slice( vbn_lines( 'about_boxes' ), 0, 3 ) as $i => $box ) : ?>
				<div class="col-lg-4 col-md-6">
					<div class="single-about-box fade-in">
						<div class="about-icon"><img loading="lazy" decoding="async" src="<?php echo vbn_img( 'main-home/' . $icons[ $i ] ); ?>" alt=""></div>
						<div class="about-title"><h3><?php echo esc_html( $box[0] ); ?></h3></div>
						<div class="about-arrow"><?php vbn_arrow_svg(); ?></div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
