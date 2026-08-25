<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ensure the document language and writing direction match the active WPML language.
 */
function negareh_language_attributes( $attributes ) {
	// The WordPress admin uses the current user's locale and direction.
	// Applying the front-end WPML language here causes mixed LTR/RTL admin CSS.
	if ( is_admin() ) {
		return $attributes;
	}

	$language = defined( 'ICL_LANGUAGE_CODE' ) ? ICL_LANGUAGE_CODE : 'en';
	$locales  = array(
		'en' => 'en-US',
		'fa' => 'fa-IR',
		'de' => 'de-DE',
	);

	if ( ! isset( $locales[ $language ] ) ) {
		return $attributes;
	}

	$attributes = preg_replace( '/\s(?:lang|dir)=("|\').*?\1/i', '', ' ' . $attributes );
	$direction  = 'fa' === $language ? 'rtl' : 'ltr';

	return trim( $attributes ) . ' lang="' . esc_attr( $locales[ $language ] ) . '" dir="' . esc_attr( $direction ) . '"';
}
add_filter( 'language_attributes', 'negareh_language_attributes', 20 );

/**
 * Keep Enfold's directional body classes aligned with WPML.
 */
function negareh_directional_body_classes( $classes ) {
	$language = defined( 'ICL_LANGUAGE_CODE' ) ? ICL_LANGUAGE_CODE : 'en';
	$classes  = array_values( array_diff( $classes, array( 'rtl', 'rtl_columns', 'ltr' ) ) );
	$classes[] = 'fa' === $language ? 'rtl' : 'ltr';

	if ( 'fa' === $language ) {
		$classes[] = 'rtl_columns';
	}

	return array_values( array_unique( $classes ) );
}
add_filter( 'body_class', 'negareh_directional_body_classes', 20 );
