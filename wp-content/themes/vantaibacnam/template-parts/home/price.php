<?php
/**
 * Bảng giá cước.
 *
 * @package vantaibacnam
 */

$rows = vbn_lines( 'price_rows', 4 );
if ( ! $rows ) {
	return;
}
?>
<section class="seo-price-section" id="bang-gia">
	<div class="auto-container">
		<?php vbn_sec_title( 'Bảng giá', vbn_opt( 'price_title' ), '' ); ?>
		<p class="seo-lead"><?php echo esc_html( vbn_opt( 'price_lead' ) ); ?> Gọi <a href="<?php echo esc_url( vbn_tel() ); ?>"><?php echo esc_html( vbn_opt( 'phone' ) ); ?></a> để nhận báo giá chính xác theo loại hàng.</p>
		<div class="seo-table-wrap" tabindex="0" role="region" aria-label="Bảng giá cước">
			<table class="seo-price-table">
				<caption>Bảng giá cước và thời gian vận chuyển hàng hóa tuyến Bắc Nam (tham khảo)</caption>
				<thead><tr><th scope="col">Tuyến đường</th><th scope="col">Hàng nặng (đ/kg)</th><th scope="col">Hàng nhẹ (đ/khối)</th><th scope="col">Thời gian dự kiến</th></tr></thead>
				<tbody>
					<?php foreach ( $rows as $row ) : ?>
						<tr><th scope="row"><?php echo esc_html( $row[0] ); ?></th><td><?php echo esc_html( $row[1] ); ?></td><td><?php echo esc_html( $row[2] ); ?></td><td><?php echo esc_html( $row[3] ); ?></td></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<p class="seo-note"><?php echo esc_html( vbn_opt( 'price_note' ) ); ?></p>
	</div>
</section>
