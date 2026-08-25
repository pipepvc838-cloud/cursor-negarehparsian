<?php
defined( 'ABSPATH' ) || exit;

/**
 * Break out of Enfold's default content padding on the homepage shell.
 */
add_action(
	'wp_head',
	function () {
		if ( ! pc_is_home_page() ) {
			return;
		}
		?>
<style id="pc-home-shell-critical">
body.pc-home #main .container_wrap:first-child,
body.pc-home .avia-section .container,
body.pc-home .template-page.content {
	max-width: none;
	padding-left: 0;
	padding-right: 0;
}
body.pc-home .entry-content-wrapper {
	padding: 0;
}
body.pc-home .entry-content-header .page-thumb {
	display: none !important;
}
body.pc-home .entry-content-header:empty {
	display: none;
}
</style>
		<?php
	},
	2
);

add_filter(
	'post_thumbnail_html',
	function ( $html, $post_id ) {
		if ( ! pc_is_home_page() ) {
			return $html;
		}

		$current = get_queried_object_id();
		if ( $current && (int) $post_id === (int) $current ) {
			return '';
		}

		return $html;
	},
	10,
	2
);
