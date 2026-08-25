<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function negareh_asset_version( $path ) {
	return file_exists( $path ) ? filemtime( $path ) : null;
}

function negareh_enqueue_home_assets() {
	if ( ! is_front_page() ) { return; }
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	wp_enqueue_style( 'negareh-home', $uri . '/assets/css/negareh-home.css', array( 'avia-style' ), negareh_asset_version( $dir . '/assets/css/negareh-home.css' ) );
	wp_enqueue_script( 'negareh-home', $uri . '/assets/js/negareh-home.js', array(), negareh_asset_version( $dir . '/assets/js/negareh-home.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'negareh_enqueue_home_assets', 30 );

function negareh_enqueue_navigation_assets() {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	wp_enqueue_style( 'negareh-site-tweaks', $uri . '/assets/css/negareh-site-tweaks.css', array( 'avia-style' ), negareh_asset_version( $dir . '/assets/css/negareh-site-tweaks.css' ) );
	wp_enqueue_style( 'negareh-navigation', $uri . '/assets/css/negareh-navigation.css', array( 'avia-style', 'negareh-site-tweaks' ), negareh_asset_version( $dir . '/assets/css/negareh-navigation.css' ) );
}
add_action( 'wp_enqueue_scripts', 'negareh_enqueue_navigation_assets', 31 );

/**
 * Print the mobile navigation script inline.
 *
 * Two LiteSpeed behaviours rule out a normal enqueue here: combined JS is
 * delayed until the first interaction, which swallowed the first tap on the
 * menu button, and query strings are stripped from static assets that are then
 * served with a one-year max-age, so a deployed change would not reach anyone
 * who already loaded the old file. The script is small, so it travels with the
 * markup it controls.
 */
function negareh_print_navigation_script() {
	$path = get_stylesheet_directory() . '/assets/js/negareh-navigation.js';

	if ( ! file_exists( $path ) ) {
		return;
	}

	$script = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme asset.

	if ( false === $script ) {
		return;
	}

	echo '<script data-no-optimize="1" data-no-defer="1" data-cfasync="false">' . $script . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme asset, not user input.
}
add_action( 'wp_footer', 'negareh_print_navigation_script', 20 );
