<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the shared localized homepage template for every WPML front page.
 */
function negareh_render_home_content( $content ) {
	if ( ! is_front_page() || ! is_main_query() || ! in_the_loop() ) {
		return $content;
	}

	ob_start();
	get_template_part( 'template-parts/home/negareh-home' );
	return ob_get_clean();
}
add_filter( 'the_content', 'negareh_render_home_content', 999 );
