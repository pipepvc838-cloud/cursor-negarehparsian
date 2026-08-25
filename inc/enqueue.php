<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function negareh_enqueue_home_assets() {
	if ( ! is_front_page() ) { return; }
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	$css = $dir . '/assets/css/negareh-home.css';
	$js = $dir . '/assets/js/negareh-home.js';
	wp_enqueue_style( 'negareh-home', $uri . '/assets/css/negareh-home.css', array( 'avia-style' ), file_exists( $css ) ? filemtime( $css ) : null );
	wp_enqueue_script( 'negareh-home', $uri . '/assets/js/negareh-home.js', array(), file_exists( $js ) ? filemtime( $js ) : null, true );
}
add_action( 'wp_enqueue_scripts', 'negareh_enqueue_home_assets', 30 );

function negareh_enqueue_navigation_assets() {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	$tweaks = $dir . '/assets/css/negareh-site-tweaks.css';
	$css = $dir . '/assets/css/negareh-navigation.css';
	$js  = $dir . '/assets/js/negareh-navigation.js';

	wp_enqueue_style( 'negareh-site-tweaks', $uri . '/assets/css/negareh-site-tweaks.css', array( 'avia-style' ), file_exists( $tweaks ) ? filemtime( $tweaks ) : null );
	wp_enqueue_style( 'negareh-navigation', $uri . '/assets/css/negareh-navigation.css', array( 'avia-style', 'negareh-site-tweaks' ), file_exists( $css ) ? filemtime( $css ) : null );
	wp_enqueue_script( 'negareh-navigation', $uri . '/assets/js/negareh-navigation.js', array(), file_exists( $js ) ? filemtime( $js ) : null, true );
}
add_action( 'wp_enqueue_scripts', 'negareh_enqueue_navigation_assets', 31 );

