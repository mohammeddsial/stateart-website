<?php
/** Serve the standalone calculator with its own offline scope, without permalink changes. */
defined( 'ABSPATH' ) || exit;
add_action(
	'parse_request',
	static function ( $wp ) {
		if ( ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
			return;
		}
		$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
		$root = wp_parse_url( home_url( '/calculator/' ), PHP_URL_PATH );
		if ( $path === rtrim( $root, '/' ) ) {
			wp_safe_redirect( add_query_arg( wp_unslash( $_GET ), home_url( '/calculator/' ) ), 301 );
			exit;
		}
		if ( 0 !== strpos( (string) $path, $root ) ) {
			return;
		}
		$name = substr( $path, strlen( $root ) ) ?: 'index.html';
		$types = array(
			'index.html'                 => 'text/html; charset=UTF-8',
			'manifest.webmanifest'       => 'application/manifest+json',
			'sw.js'                      => 'application/javascript',
			'stateart-wordmark-white.svg' => 'image/svg+xml',
			'icons/favicon.svg'          => 'image/svg+xml',
			'icons/apple-touch-icon.png' => 'image/png',
			'icons/icon-192.png'         => 'image/png',
			'icons/icon-512.png'         => 'image/png',
			'icons/maskable-512.png'     => 'image/png',
		);
		if ( ! isset( $types[ $name ] ) ) {
			return;
		}
		$file = get_template_directory() . '/assets/calculator/' . $name;
		if ( ! is_readable( $file ) ) {
			return;
		}
		status_header( 200 );
		header( 'Content-Type: ' . $types[ $name ] );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Cache-Control: no-cache' );
		if ( 'HEAD' !== $_SERVER['REQUEST_METHOD'] ) {
			readfile( $file );
		}
		exit;
	},
	-100
);
