<?php
defined( 'ABSPATH' ) || exit;

add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'pc-child-theme';
		$classes[] = 'pc-lang-' . pc_get_current_language();

		if ( pc_is_rtl_language() ) {
			$classes[] = 'pc-dir-rtl';
		}

		if ( pc_is_home_page() ) {
			$classes[] = 'home';
			$classes[] = 'pc-home';
		}

		if ( function_exists( 'pc_is_contact_page' ) && pc_is_contact_page() ) {
			$classes[] = 'pc-page-contact';
		}

		return array_unique( $classes );
	}
);
