<?php
defined( 'ABSPATH' ) || exit;

function pc_is_contact_page() {
	if ( ! is_singular( 'page' ) ) {
		return false;
	}

	$slug = get_post_field( 'post_name', get_queried_object_id() );
	if ( ! is_string( $slug ) || '' === $slug ) {
		return false;
	}

	return in_array( $slug, array( 'contact-us', 'contact', 'kontakt', 'تماس-با-ما' ), true );
}
