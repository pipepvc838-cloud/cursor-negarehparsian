<?php
defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri  = get_stylesheet_directory_uri();
		$path = get_stylesheet_directory();

		$tokens = $path . '/assets/css/00-tokens.css';
		if ( is_readable( $tokens ) ) {
			wp_enqueue_style( 'pc-tokens', $uri . '/assets/css/00-tokens.css', array( 'avia-style' ), (string) filemtime( $tokens ) );
		}

		$fonts = $path . '/assets/css/05-fonts.css';
		if ( is_readable( $fonts ) ) {
			wp_enqueue_style( 'pc-fonts', $uri . '/assets/css/05-fonts.css', array( 'pc-tokens' ), (string) filemtime( $fonts ) );
		}

		$header_css = $path . '/assets/css/30-components.css';
		if ( is_readable( $header_css ) ) {
			wp_enqueue_style( 'pc-header', $uri . '/assets/css/30-components.css', array( 'pc-fonts' ), (string) filemtime( $header_css ) );
		}

		$navigation_js = $path . '/assets/js/navigation.js';
		if ( is_readable( $navigation_js ) ) {
			wp_enqueue_script( 'pc-navigation', $uri . '/assets/js/navigation.js', array(), (string) filemtime( $navigation_js ), true );
			wp_script_add_data( 'pc-navigation', 'strategy', 'defer' );
		}

		if ( pc_is_home_page() ) {
			$home_css = $path . '/assets/css/home.css';
			if ( is_readable( $home_css ) ) {
				wp_enqueue_style( 'pc-home', $uri . '/assets/css/home.css', array( 'pc-header' ), (string) filemtime( $home_css ) );
			}
		}

		if ( function_exists( 'pc_is_contact_page' ) && pc_is_contact_page() ) {
			$contact_css = $path . '/assets/css/contact.css';
			if ( is_readable( $contact_css ) ) {
				wp_enqueue_style( 'pc-contact', $uri . '/assets/css/contact.css', array( 'pc-header' ), (string) filemtime( $contact_css ) );
			}

			$contact_js = $path . '/assets/js/contact.js';
			if ( is_readable( $contact_js ) ) {
				wp_enqueue_script( 'pc-contact', $uri . '/assets/js/contact.js', array(), (string) filemtime( $contact_js ), true );
				wp_script_add_data( 'pc-contact', 'strategy', 'defer' );
			}
		}
	},
	20
);
