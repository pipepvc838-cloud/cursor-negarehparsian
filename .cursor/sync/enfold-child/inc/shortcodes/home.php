<?php
defined( 'ABSPATH' ) || exit;

add_shortcode(
	'pc_home',
	function () {
		if ( ! pc_is_home_page() ) {
			return '';
		}

		ob_start();
		get_template_part( 'template-parts/sections/home', 'page' );

		return (string) ob_get_clean();
	}
);

add_filter(
	'avf_template_builder_content',
	function ( $content ) {
		if ( is_admin() || ! pc_is_home_page() ) {
			return $content;
		}

		if ( str_contains( (string) $content, 'pc-home-page' ) ) {
			return $content;
		}

		return do_shortcode( '[pc_home]' ) . (string) $content;
	},
	20
);

add_filter(
	'the_content',
	function ( $content ) {
		if ( is_admin() || ! pc_is_home_page() ) {
			return $content;
		}

		if ( str_contains( (string) $content, 'pc-home-page' ) ) {
			return $content;
		}

		$trimmed = trim( wp_strip_all_tags( (string) $content ) );
		if ( '' !== $trimmed ) {
			return $content;
		}

		return do_shortcode( '[pc_home]' );
	},
	5
);
