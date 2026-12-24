<?php
/**
 * Template Name: Giới thiệu
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();
$about_items = array_slice( vbn_lines( 'why_items', 2 ), 0, 2 );
?>
<section class="about-section-home2 inner">
	<div class="auto-container">
		<div class="row">
			<div class="col-lg-6">
				<?php vbn_sec_title( 'Giới thiệu', vbn_opt( 'about_title' ), 'title-anim', '', false ); ?>
				<div class="about-thumb"><figure class="reveal"><img src="<?php echo vbn_img( 'van-tai/doi-ngu-van-tai-bac-nam.webp' ); ?>" alt="Đội ngũ nhân viên Vận Tải Bắc Nam"></figure></div>
			</div>
			<div class="col-lg-6">
				<div class="about-counter-wrapper">
					<?php if ( vbn_opt( 'stat_trips' ) ) : ?>
						<div class="about-counter"><div class="counter vbn-h2"><?php echo esc_html( vbn_opt( 'stat_trips' ) ); ?></div><span>k+</span><p>Chuyến hàng hoàn thành</p></div>
					<?php else : ?>
						<div class="about-counter"><div class="counter vbn-h2">3</div><p>Kho bãi: TP.HCM, Đà Nẵng, Hà Nội</p></div>
					<?php endif; ?>
					<?php if ( vbn_opt( 'stat_years' ) ) : ?>
						<div class="about-counter two"><div class="counter vbn-h2"><?php echo esc_html( vbn_opt( 'stat_years' ) ); ?></div><span>+</span><p>Năm kinh nghiệm</p></div>
					<?php else : ?>
						<div class="about-counter two"><div class="counter vbn-h2">30</div><span>tấn</span><p>Xe tải từ 1 đến 30 tấn</p></div>
					<?php endif; ?>
				</div>
				<div class="about-item-box">
					<?php foreach ( $about_items as $i => $item ) : ?>
						<div class="single-about-box<?php echo $i ? ' two' : ''; ?> fade-in">
							<div class="about-wrap">
								<div class="about-icon"><img src="<?php echo vbn_img( 'main-home/' . ( $i ? 'why-choose-item-icon2.png' : 'why-choose-item-icon.png' ) ); ?>" alt=""></div>
								<div class="title"><h2><?php echo esc_html( $item[0] ); ?></h2></div>
							</div>
							<div class="about-desc"><p><?php echo esc_html( $item[1] ); ?></p></div>
						</div>
					<?php endforeach; ?>
					<div class="about-info-box fade-in">
						<div class="about-btn"><a href="<?php echo esc_url( vbn_contact_url() ); ?>">Nhận báo giá<i class="fa-solid fa-arrow-right"></i></a></div>
						<div class="about-call-info">
							<div class="call-text vbn-h2">Hotline</div>
							<div class="call-number vbn-h3"><a href="<?php echo esc_url( vbn_tel() ); ?>"><?php echo esc_html( vbn_opt( 'phone' ) ); ?></a></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php
while ( have_posts() ) :
	the_post();
	if ( trim( get_the_content() ) ) :
		?>
		<div class="container vbn-page vbn-content"><?php the_content(); ?></div>
		<?php
	endif;
endwhile;

foreach ( array( 'process', 'marquee', 'team', 'testimonials', 'brands' ) as $about_part ) {
	get_template_part( 'template-parts/home/' . $about_part );
}
get_footer();
