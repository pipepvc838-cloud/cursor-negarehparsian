<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the multilingual typography layer after Enfold and homepage styles.
 */
function negareh_enqueue_typography() {
	$path = get_stylesheet_directory() . '/assets/css/typography.css';

	wp_enqueue_style(
		'negareh-typography',
		get_stylesheet_directory_uri() . '/assets/css/typography.css',
		array( 'negareh-tokens', 'avia-style' ),
		file_exists( $path ) ? filemtime( $path ) : null
	);
}
add_action( 'wp_enqueue_scripts', 'negareh_enqueue_typography', 100 );

/**
 * Preload only the body font, plus the display font used above the fold on home.
 */
function negareh_preload_typography() {
	$language = defined( 'ICL_LANGUAGE_CODE' ) ? ICL_LANGUAGE_CODE : 'en';
	$base     = get_stylesheet_directory_uri() . '/assets/fonts/';
	$fonts    = array();

	if ( 'fa' === $language ) {
		$fonts[] = 'vazirmatn-arabic-variable.woff2';
		if ( is_front_page() ) {
			$fonts[] = 'noto-nastaliq-urdu-fa-home-subset.woff2';
		}
	} else {
		$fonts[] = 'inter-latin-variable.woff2';
		if ( is_front_page() ) {
			$fonts[] = 'cormorant-garamond-latin-italic-variable.woff2';
		}
	}

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( $base . $font )
		);
	}
}
add_action( 'wp_head', 'negareh_preload_typography', 1 );
