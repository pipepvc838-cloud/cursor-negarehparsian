<?php
/**
 * Safe WPML integration helpers.
 */
defined( 'ABSPATH' ) || exit;

function pc_get_current_language() {
	static $language = null;

	if ( null !== $language ) {
		return $language;
	}

	$language = '';
	if ( has_filter( 'wpml_current_language' ) ) {
		$language = apply_filters( 'wpml_current_language', null );
	}

	if ( ! is_string( $language ) || '' === $language ) {
		$language = strtok( determine_locale(), '_' );
	}

	$language = sanitize_key( $language );
	$language = in_array( $language, array( 'en', 'fa', 'de' ), true ) ? $language : 'en';

	return $language;
}

function pc_is_rtl_language() {
	return is_rtl() || 'fa' === pc_get_current_language();
}

function pc_get_translated_object_id( $object_id, $object_type = null ) {
	$object_id = absint( $object_id );
	if ( ! $object_id ) {
		return $object_id;
	}

	$object_type = $object_type ? sanitize_key( $object_type ) : get_post_type( $object_id );
	if ( ! is_string( $object_type ) || '' === $object_type ) {
		return $object_id;
	}

	$translated = apply_filters( 'wpml_object_id', $object_id, $object_type, true, pc_get_current_language() );

	return $translated ? absint( $translated ) : $object_id;
}

function pc_is_home_page() {
	if ( is_front_page() ) {
		return true;
	}

	if ( ! is_singular( 'page' ) ) {
		return false;
	}

	$current = get_queried_object_id();
	$front   = (int) get_option( 'page_on_front' );
	if ( ! $current || ! $front ) {
		return false;
	}

	if ( $current === $front ) {
		return true;
	}

	$translated = pc_get_translated_object_id( $front, 'page' );

	return (int) $translated === $current;
}

function pc_remove_wpml_footer_language_switcher( $html, $model = null, $slot = null ) {
	$marker = '';

	if ( is_array( $model ) ) {
		$marker .= isset( $model['css_classes'] ) ? (string) $model['css_classes'] : '';
		$marker .= isset( $model['id'] ) ? (string) $model['id'] : '';
	}

	if ( is_object( $slot ) && isset( $slot->slug ) ) {
		$marker .= (string) $slot->slug;
	}

	if ( is_string( $html ) && ( false !== strpos( $html, 'wpml-ls-statics-footer' ) || false !== strpos( $html, 'id="lang_sel_footer"' ) ) ) {
		return '';
	}

	if ( false !== strpos( $marker, 'footer' ) ) {
		return '';
	}

	return $html;
}
add_filter( 'wpml_ls_html', 'pc_remove_wpml_footer_language_switcher', 10, 3 );
