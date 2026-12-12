<?php
/**
 * Theme Bootstrapper
 *
 * Loads configuration, structured demo content, i18n helpers, custom post
 * types, automatic demo seeder, and contact form handler.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_includes = array(
	'inc/config.php',
	'content/demo-content.php',
	'inc/i18n.php',
	'inc/helpers.php',
	'inc/setup.php',
	'inc/post-types.php',
	'inc/demo-seeder.php',
	'inc/contact-handler.php',
);

foreach ( $sad_includes as $sad_file ) {
	$sad_path = trailingslashit( get_template_directory() ) . $sad_file;
	if ( file_exists( $sad_path ) ) {
		require_once $sad_path;
	}
}
