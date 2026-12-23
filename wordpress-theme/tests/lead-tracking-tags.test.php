<?php
/** Verify only the lead listener opts out of LiteSpeed's combination and delay. */
define( 'ABSPATH', __DIR__ );
$theme_root = $argv[1] ?? dirname( __DIR__ );
$file = realpath( ( $argv[2] ?? $theme_root ) . '/functions.php' );
function get_template_directory() {
	global $theme_root;
	return $theme_root;
}
function add_action( ...$args ) {}
function add_filter( $hook, $callback, $priority = 10, $arguments = 1 ) {
	global $file, $tracker;
	if ( 'script_loader_tag' === $hook && $callback instanceof Closure &&
		$file === ( new ReflectionFunction( $callback ) )->getFileName() ) {
		if ( 2 !== $arguments || $priority <= 20 ) {
			throw new RuntimeException( 'Run after existing homepage exclusions and inspect the handle.' );
		}
		$tracker = $callback;
	}
}
require $file;
$original = '<script id="stateart-tracking-js" src="/assets/js/lead-tracking.js?ver=1"></script>';
$expected = '<script data-no-defer="1" data-no-optimize="1" id="stateart-tracking-js" src="/assets/js/lead-tracking.js?ver=1"></script>';
foreach ( array( $original, $expected ) as $tag ) {
	if ( $expected !== $tracker( $tag, 'stateart-tracking' ) ) {
		throw new RuntimeException( 'Tracking must bypass delay and optimization exactly once.' );
	}
}
foreach ( array( 'stateart', 'stateart-glass', 'stateart-inner', 'stateart-logos', 'google_gtagjs' ) as $handle ) {
	$tag = str_replace( 'stateart-tracking', $handle, $original );
	if ( $tag !== $tracker( $tag, $handle ) ) {
		throw new RuntimeException( 'Unexpected script change for ' . $handle );
	}
}
echo "PASS: only the lead listener opts out of delay and combination. Existing exclusions, animation and Site Kit tags preserved.\n";
