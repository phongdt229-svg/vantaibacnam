<?php
/**
 * Form tìm kiếm.
 *
 * @package vantaibacnam
 */

?>
<div class="widget_search">
	<form role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
		<input type="search" name="s" value="<?php echo get_search_query(); ?>" placeholder="Tìm kiếm…" aria-label="Tìm kiếm">
		<button type="submit" class="icons" aria-label="Tìm"><i class="fa fa-search"></i></button>
	</form>
</div>
