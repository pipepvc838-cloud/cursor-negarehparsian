<?php
defined( 'ABSPATH' ) || exit;

/**
 * Replace Enfold logo markup with dual brand marks.
 *
 * @param string $html Existing final logo HTML.
 * @return string
 */
function pc_logo_final_output( $html ) {
	$home    = esc_url( home_url( '/' ) );
	$parseh  = esc_url( home_url( '/h/assets/images/logo-parseh-512x512.webp' ) );
	$negareh = esc_url( home_url( '/h/assets/images/negarehparsian-header-logo-600.webp' ) );
	$label   = esc_attr__( 'Negareh Parsian home', 'enfold-child' );

	return sprintf(
		'<span class="logo pc-brand-logo"><a class="pc-nav-logo" href="%1$s" aria-label="%2$s"><span class="pc-nav-logo-pair" aria-hidden="true"><img class="pc-nav-logo-pair__img" src="%3$s" alt="" width="52" height="52" decoding="async" /><img class="pc-nav-logo-pair__img" src="%4$s" alt="" width="52" height="52" decoding="async" /></span><span class="screen-reader-text">%2$s</span></a></span>',
		$home,
		$label,
		$parseh,
		$negareh
	);
}
add_filter( 'avf_logo_final_output', 'pc_logo_final_output', 20 );

/**
 * Mark Contact as CTA.
 *
 * @param array   $classes Classes.
 * @param WP_Post $item    Item.
 * @return array
 */
function pc_nav_menu_css_class( $classes, $item ) {
	if ( ! is_object( $item ) ) {
		return $classes;
	}

	$url = isset( $item->url ) ? (string) $item->url : '';
	if ( $url && false !== strpos( $url, 'contact' ) ) {
		$classes[] = 'pc-nav-cta';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'pc_nav_menu_css_class', 20, 2 );

/**
 * Prefer fixed non-shrinking sticky header.
 *
 * @param array $header Settings.
 * @return array
 */
function pc_header_brand_settings( $header ) {
	if ( ! is_array( $header ) ) {
		return $header;
	}

	$header['header_scroll_type'] = 'fixed_header';
	$header['header_shrinking']   = 'disabled';

	return $header;
}
add_filter( 'avf_header_setting_filter', 'pc_header_brand_settings', 30 );
