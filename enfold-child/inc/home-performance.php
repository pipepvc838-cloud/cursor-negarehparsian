<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove Avia builder modules that are left queued by legacy English-home metadata.
 *
 * The shared child-theme template does not render any of these components. The
 * same header, footer, and homepage DOM already render without them in FA/DE.
 */
function negareh_dequeue_unused_home_assets() {
	if ( ! is_front_page() ) {
		return;
	}

	$styles = array(
		'avia-module-audioplayer',
		'avia-module-button-fullwidth',
		'avia-module-catalogue',
		'avia-module-contact',
		'avia-module-slideshow-contentpartner',
		'avia-module-countdown',
		'avia-module-dynamic-field',
		'avia-module-gallery-hor',
		'avia-module-maps',
		'avia-module-rotator',
		'avia-module-icon',
		'avia-module-icon-circles',
		'avia-module-iconbox',
		'avia-module-icongrid',
		'avia-module-iconlist',
		'avia-module-image-diff',
		'avia-module-hotspot',
		'avia-module-sc-lottie-animation',
		'avia-module-magazine',
		'avia-module-menu',
		'avia-module-notification',
		'avia-module-numbers',
		'avia-module-portfolio',
		'avia-module-post-metadata',
		'avia-module-progress-bar',
		'avia-module-promobox',
		'avia-sc-search',
		'avia-module-slideshow-accordion',
		'avia-module-slideshow-feature-image',
		'avia-module-slideshow-fullsize',
		'avia-module-slideshow-fullscreen',
		'avia-module-slideshow-ls',
		'avia-module-tabsection',
		'avia-module-table',
		'avia-module-team',
		'avia-module-testimonials',
		'avia-module-timeline',
		'avia-module-toggles',
	);

	$scripts = array(
		'avia-module-audioplayer',
		'avia-module-chart-js',
		'avia-module-chart',
		'avia-module-contact',
		'avia-module-slideshow',
		'avia-module-countdown',
		'avia-module-gallery-hor',
		'avia-module-rotator',
		'avia-module-icon-circles',
		'avia-module-icongrid',
		'avia-module-iconlist',
		'underscore',
		'avia-module-image-diff',
		'avia-module-hotspot',
		'avia-module-sc-lottie-animation',
		'avia-module-magazine',
		'avia-module-menu',
		'avia-module-notification',
		'avia-module-numbers',
		'avia-module-portfolio',
		'avia-module-progress-bar',
		'avia-module-slideshow-accordion',
		'avia-module-slideshow-fullscreen',
		'avia-module-slideshow-ls',
		'avia-module-tabsection',
		'avia-module-testimonials',
		'avia-module-timeline',
		'avia-module-toggles',
		'avia-dotlottie-script',
	);

	foreach ( $styles as $handle ) {
		wp_dequeue_style( $handle );
	}

	foreach ( $scripts as $handle ) {
		wp_dequeue_script( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'negareh_dequeue_unused_home_assets', 999 );
add_action( 'wp_print_footer_scripts', 'negareh_dequeue_unused_home_assets', 0 );

/**
 * Preload exactly one responsive hero image per viewport.
 */
function negareh_preload_home_hero() {
	if ( ! is_front_page() ) {
		return;
	}

	$asset_uri = get_stylesheet_directory_uri() . '/assets/images/';
	?>
	<link rel="preload" as="image" href="<?php echo esc_url( $asset_uri . 'hero-mobile.avif' ); ?>" type="image/avif" media="(max-width: 767px)" fetchpriority="high">
	<link rel="preload" as="image" href="<?php echo esc_url( $asset_uri . 'hero-desktop.avif' ); ?>" type="image/avif" media="(min-width: 768px)" fetchpriority="high">
	<?php
}
add_action( 'wp_head', 'negareh_preload_home_hero', 2 );

