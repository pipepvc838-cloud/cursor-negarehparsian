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
	wp_enqueue_script( 'negareh-navigation', $uri . '/assets/js/negareh-navigation.js', array(), negareh_asset_version( $dir . '/assets/js/negareh-navigation.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'negareh_enqueue_navigation_assets', 31 );
