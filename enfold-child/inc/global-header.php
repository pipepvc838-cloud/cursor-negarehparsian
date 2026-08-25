<?php
/**
 * Keep the Enfold header transparency consistent across the site.
 *
 * The home pages use Enfold's Transparent & Glassy header. Applying the
 * equivalent runtime values here avoids maintaining the same setting on
 * every translated page while leaving title bars and breadcrumbs untouched.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'avf_header_setting_filter', 'np_apply_global_header_transparency', 9999, 1 );

/**
 * Apply the home-page header treatment to every public front-end view.
 *
 * @param array $header Enfold header settings.
 * @return array
 */
function np_apply_global_header_transparency( $header ) {
	if ( is_admin() || ! is_array( $header ) ) {
		return $header;
	}

	$header['header_transparency'] = 'header_transparency header_glassy';

	$classes = isset( $header['header_class'] ) ? $header['header_class'] : '';
	$classes = preg_replace( '/\s+/', ' ', $classes );

	if ( false === strpos( $classes, 'av_header_transparency' ) ) {
		$classes .= ' av_header_transparency';
	}

	if ( false === strpos( $classes, 'av_header_glassy' ) ) {
		$classes .= ' av_header_glassy';
	}

	$header['header_class'] = $classes;

	return $header;
}
