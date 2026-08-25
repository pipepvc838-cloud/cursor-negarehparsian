<?php
defined( 'ABSPATH' ) || exit;

add_filter(
	'avia_breadcrumbs_show',
	function ( $show ) {
		if ( pc_is_home_page() ) {
			return false;
		}

		return $show;
	}
);
