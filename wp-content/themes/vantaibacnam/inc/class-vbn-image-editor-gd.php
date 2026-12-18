<?php
/**
 * Trình xử lý ảnh GD hỗ trợ PNG dạng bảng màu khi xuất WebP.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class VBN_Image_Editor_GD extends WP_Image_Editor_GD {

	public function load() {
		$loaded = parent::load();
		if ( true === $loaded && ! imageistruecolor( $this->image ) ) {
			imagepalettetotruecolor( $this->image );
			imagealphablending( $this->image, false );
			imagesavealpha( $this->image, true );
		}
		return $loaded;
	}
}
