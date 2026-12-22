<?php
/** Missing WordPress pages, including unknown service and case study URLs. */
defined( 'ABSPATH' ) || exit;

status_header( 404 );
nocache_headers();
add_filter( 'wp_robots', 'wp_robots_no_robots' );

// Unknown Urdu slugs don't resolve to a post, so the normal language filter skips them.
$sa_error_urdu = (bool) preg_match( '~^/urdu(?:/|$)~', stateart_public_path() );
if ( $sa_error_urdu ) {
	require_once __DIR__ . '/inc/urdu.php';
	ob_start();
}
wp_enqueue_style( 'stateart-error', get_template_directory_uri() . '/assets/css/error.css', array( 'stateart' ), filemtime( __DIR__ . '/assets/css/error.css' ) );
get_header();
require_once __DIR__ . '/inc/error-page.php';
stateart_error_panel( 404, $sa_error_urdu, home_url( '/' ), stateart_services_url() );
get_footer();
if ( $sa_error_urdu ) {
	// Translate the shared navigation, footer and quote form as on other Urdu pages.
	echo stateart_render_urdu( ob_get_clean(), '/404/', home_url(), get_template_directory_uri() . '/assets' );
}
