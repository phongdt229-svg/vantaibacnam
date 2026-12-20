<?php
/**
 * Vận Tải Bắc Nam – khởi tạo theme.
 *
 * @package vantaibacnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VBN_VERSION', '1.0.0' );
define( 'VBN_PATH', get_template_directory() );
define( 'VBN_URL', get_template_directory_uri() );

require VBN_PATH . '/inc/options.php';
require VBN_PATH . '/inc/setup.php';
require VBN_PATH . '/inc/post-types.php';
require VBN_PATH . '/inc/template-tags.php';
require VBN_PATH . '/inc/contact.php';
require VBN_PATH . '/inc/seo.php';
require VBN_PATH . '/inc/geo.php';
require VBN_PATH . '/inc/lockdown.php';
require VBN_PATH . '/inc/login-url.php';
require VBN_PATH . '/inc/security.php';

if ( is_admin() ) {
	require VBN_PATH . '/inc/demo.php';
}
