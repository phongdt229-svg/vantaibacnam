<?php
/**
 * 4 thành viên đầu tiên.
 *
 * @package vantaibacnam
 */

$team = vbn_query( 'vbn_team', 4 );
if ( ! $team->have_posts() ) {
	return;
}
?>
<div class="team-section-one">
	<div class="container-fluid">
		<div class="row"><div class="col-lg-12">
			<?php vbn_sec_title( 'Đội ngũ', 'Đội ngũ Vận Tải Bắc Nam', 'text-anime-3', 'Đội ngũ điều phối, tài xế và chăm sóc khách hàng tận tâm, luôn sẵn sàng hỗ trợ 24/7.' ); ?>
			<div class="sec-title text-center vbn-team-btn"><div class="team-btn"><a href="<?php echo esc_url( get_post_type_archive_link( 'vbn_team' ) ); ?>" data-cursor-text="Xem">Tất cả thành viên<i class="fa-solid fa-arrow-right"></i><span></span></a></div></div>
		</div></div>
		<div class="row fade-wrapper">
			<?php
			while ( $team->have_posts() ) :
				$team->the_post();
				get_template_part( 'template-parts/card-team', null, array( 'up' => in_array( $team->current_post, array( 0, 3 ), true ) ) );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</div>
