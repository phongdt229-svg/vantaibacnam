<?php
/**
 * Danh sách đội ngũ.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
vbn_breadcrumb();
?>
<div class="team-section-one">
	<div class="auto-container">
		<?php vbn_sec_title( 'Đội ngũ', 'Đội ngũ Vận Tải Bắc Nam', 'text-anime-3', 'Đội ngũ điều phối, tài xế và chăm sóc khách hàng tận tâm, luôn sẵn sàng hỗ trợ 24/7.' ); ?>
		<div class="row">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card-team' );
			endwhile;
			?>
		</div>
	</div>
</div>
<?php
get_footer();
