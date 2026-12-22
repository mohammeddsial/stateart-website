<?php
/** Missing WordPress pages, including unknown service and case study URLs. */
defined( 'ABSPATH' ) || exit;

status_header( 404 );
nocache_headers();
add_filter( 'wp_robots', 'wp_robots_no_robots' );

// Error pages start in Urdu even when the missing URL has no language prefix.
$sa_error_urdu = stateart_is_urdu() || 'en' !== ( $_GET['error_lang'] ?? '' );
// A resolved Urdu route has already loaded Urdu navigation and translation filters.
// Switch on the matching unprefixed URL so the whole document changes language.
$sa_error_switch = stateart_is_urdu() ? home_url( STATEART_URDU_PATH ) : '';
$sa_error_switch .= $sa_error_urdu ? '?error_lang=en' : '?error_lang=ur';
if ( $sa_error_urdu ) {
	require_once __DIR__ . '/inc/urdu.php';
	ob_start();
}
wp_enqueue_style( 'stateart-error', get_template_directory_uri() . '/assets/css/error.css', array( 'stateart' ), filemtime( __DIR__ . '/assets/css/error.css' ) );
get_header();
require_once __DIR__ . '/inc/error-page.php';
stateart_error_panel( 404, $sa_error_urdu, home_url( '/' ), stateart_services_url(), $sa_error_switch );
get_footer();
if ( $sa_error_urdu ) {
	// Translate the shared navigation, footer and quote form as on other Urdu pages.
	echo stateart_render_urdu( ob_get_clean(), '/404/', home_url(), get_template_directory_uri() . '/assets' );
}
