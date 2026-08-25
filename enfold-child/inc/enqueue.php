<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function negareh_asset_version( $path ) {
	return file_exists( $path ) ? filemtime( $path ) : null;
}

/**
 * Contact routes across WPML (extend when new translations are published).
 */
function negareh_is_contact_page() {
	if ( ! is_page() ) {
		return false;
	}

	$slug = get_post_field( 'post_name', get_queried_object_id() );

	return in_array( $slug, array( 'contact-us', 'kontakt', 'contact' ), true );
}

function negareh_enqueue_tokens() {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	$path = $dir . '/assets/css/negareh-tokens.css';

	wp_enqueue_style(
		'negareh-tokens',
		$uri . '/assets/css/negareh-tokens.css',
		array(),
		negareh_asset_version( $path )
	);
}
add_action( 'wp_enqueue_scripts', 'negareh_enqueue_tokens', 20 );

function negareh_enqueue_home_assets() {
	if ( ! is_front_page() ) {
		return;
	}

	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	wp_enqueue_style(
		'negareh-home',
		$uri . '/assets/css/negareh-home.css',
		array( 'negareh-tokens', 'avia-style' ),
		negareh_asset_version( $dir . '/assets/css/negareh-home.css' )
	);
	wp_enqueue_script(
		'negareh-home',
		$uri . '/assets/js/negareh-home.js',
		array(),
		negareh_asset_version( $dir . '/assets/js/negareh-home.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'negareh_enqueue_home_assets', 30 );

function negareh_enqueue_navigation_assets() {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	wp_enqueue_style(
		'negareh-site-tweaks',
		$uri . '/assets/css/negareh-site-tweaks.css',
		array( 'negareh-tokens', 'avia-style' ),
		negareh_asset_version( $dir . '/assets/css/negareh-site-tweaks.css' )
	);
	wp_enqueue_style(
		'negareh-navigation',
		$uri . '/assets/css/negareh-navigation.css',
		array( 'negareh-tokens', 'avia-style', 'negareh-site-tweaks' ),
		negareh_asset_version( $dir . '/assets/css/negareh-navigation.css' )
	);

	if ( negareh_is_contact_page() ) {
		wp_enqueue_style(
			'negareh-contact',
			$uri . '/assets/css/negareh-contact.css',
			array( 'negareh-tokens', 'negareh-site-tweaks' ),
			negareh_asset_version( $dir . '/assets/css/negareh-contact.css' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'negareh_enqueue_navigation_assets', 31 );

/**
 * Keep child-theme JS out of LiteSpeed combine/delay so homepage interactions
 * and deploy cache-bust via filemtime stay reliable (same rationale as nav script).
 */
function negareh_litespeed_script_tag( $tag, $handle, $src ) {
	if ( 'negareh-home' !== $handle ) {
		return $tag;
	}

	if ( false !== strpos( $tag, 'data-no-optimize' ) ) {
		return $tag;
	}

	return str_replace( '<script ', '<script data-no-optimize="1" data-cfasync="false" ', $tag );
}
add_filter( 'script_loader_tag', 'negareh_litespeed_script_tag', 20, 3 );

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
