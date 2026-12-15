<?php
/**
 * Light hardening and clean-up for the front end:
 * security headers, no version leaks, no unused emoji script.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Security headers for every front-end page.
 * HSTS has no includeSubDomains or preload, so subdomains without HTTPS are not affected.
 * X-Frame-Options SAMEORIGIN still lets the Customizer preview frame the site.
 */
add_action(
	'send_headers',
	function () {
		if ( headers_sent() ) {
			return;
		}
		if ( function_exists( 'header_remove' ) ) {
			header_remove( 'X-Powered-By' );
		}
		if ( is_ssl() ) {
			header( 'Strict-Transport-Security: max-age=31536000' );
		}
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
	}
);

// Don't print the WordPress version in the page head or feeds.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// The site uses no emoji images, so skip the emoji script and styles on every page.
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'emoji_svg_url', '__return_false' );
	}
);
