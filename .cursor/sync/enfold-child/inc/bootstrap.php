<?php
defined( 'ABSPATH' ) || exit;

$pc_modules = array(
	'/setup.php',
	'/integrations/wpml.php',
	'/shortcodes/home.php',
	'/enqueue.php',
	'/hooks/home-content.php',
	'/hooks/navigation.php',
	'/hooks/contact.php',
	'/filters/body-classes.php',
	'/filters/breadcrumb.php',
	'/filters/header-stability.php',
);

foreach ( $pc_modules as $pc_module ) {
	$pc_path = __DIR__ . $pc_module;
	if ( is_readable( $pc_path ) ) {
		require_once $pc_path;
	}
}
