<?php
/**
 * Phân trang trong bài (khối Ngắt trang).
 *
 * @package vantaibacnam
 */

wp_link_pages(
	array(
		'before' => '<nav class="vbn-page-links" aria-label="Các phần của bài"><span>Phần:</span>',
		'after'  => '</nav>',
	)
);
