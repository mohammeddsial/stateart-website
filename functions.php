<?php
/**
 * Stateart theme functions.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STATEART_VERSION', '1.29.1' );

require get_template_directory() . '/inc/calculator.php';
require_once get_template_directory() . '/inc/client-reviews.php';
require get_template_directory() . '/inc/content.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/style-controls.php';
require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/import.php';
require get_template_directory() . '/inc/cases.php';
require get_template_directory() . '/inc/email.php';
require get_template_directory() . '/inc/brief.php';
require get_template_directory() . '/inc/cf7.php';
require get_template_directory() . '/inc/ticker.php';
require get_template_directory() . '/inc/events.php';
require get_template_directory() . '/inc/structure.php';
require get_template_directory() . '/inc/services.php';
require get_template_directory() . '/inc/seo.php';
require get_template_directory() . '/inc/section-schema.php';
require get_template_directory() . '/inc/bilingual.php';
require get_template_directory() . '/inc/journal.php';
require get_template_directory() . '/inc/terms.php';
require get_template_directory() . '/inc/mcp.php';
require get_template_directory() . '/inc/markdown.php';
require get_template_directory() . '/inc/page-editor.php';
require get_template_directory() . '/inc/editor-sync.php';
require get_template_directory() . '/inc/dashboard.php';
require get_template_directory() . '/inc/printing-pilot/pilot.php';
require get_template_directory() . '/inc/visual-editor/editor.php';

// Install once. Respect existing pages and subsequent editorial changes.
add_action( 'init', function () {
	if ( get_option( 'stateart_faq_installed' ) ) {
		return;
	}
	$page = get_page_by_path( 'faq' );
	if ( ! $page ) {
		$id = wp_insert_post( array(
			'post_type' => 'page', 'post_status' => 'publish',
			'post_name' => 'faq', 'post_title' => 'Frequently asked questions',
			'post_excerpt' => 'Answers about printing, signage, outdoor advertising, events and other Stateart services in Lahore.',
		) );
		if ( ! $id ) {
			return;
		}
	}
	update_option( 'stateart_faq_installed', 1 );
}, 40 );

function stateart_faq_url() {
	$page = get_page_by_path( 'faq' );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : '';
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri() . '/assets';
		wp_enqueue_script( 'stateart-tracking', $uri . '/js/lead-tracking.js', array(), filemtime( get_template_directory() . '/assets/js/lead-tracking.js' ), true );
		wp_enqueue_script( 'stateart-glass', $uri . '/js/sa-glass.js', array(), filemtime( get_template_directory() . '/assets/js/sa-glass.js' ), true );
		wp_enqueue_style( 'stateart', $uri . '/css/site.css', array(), filemtime( get_template_directory() . '/assets/css/site.css' ) );
		if ( is_front_page() || is_page( 'about' ) || is_page_template( 'page-about.php' ) ) {
			$deps = array();
			if ( is_front_page() ) {
				wp_enqueue_style( 'stateart-motion', $uri . '/css/home-motion.css', array( 'stateart' ), filemtime( get_template_directory() . '/assets/css/home-motion.css' ) );
				wp_enqueue_script( 'stateart-motion', $uri . '/js/home-motion.js', array(), filemtime( get_template_directory() . '/assets/js/home-motion.js' ), true );
				$deps[] = 'stateart-motion';
			}
			wp_enqueue_script( 'stateart-logos', $uri . '/js/logos.js', $deps, filemtime( get_template_directory() . '/assets/js/logos.js' ), true );
		}
		if ( is_front_page() ) {
			wp_enqueue_script( 'stateart', $uri . '/js/site.js', array( 'stateart-glass' ), filemtime( get_template_directory() . '/assets/js/site.js' ), true );
			wp_add_inline_script( 'stateart-logos', 'window.STATEART=' . wp_json_encode( array( 'data' => stateart_script_data() ) ) . ';', 'before' );
		} else {
			wp_enqueue_script( 'stateart-inner', $uri . '/js/case.js', array( 'stateart-glass' ), filemtime( get_template_directory() . '/assets/js/case.js' ), true );
		}
	}
);

// Bind contact listeners before LiteSpeed replays delayed scripts after the first tap.
add_filter(
	'script_loader_tag',
	static function ( $tag, $handle ) {
		// wp-i18n runs an inline line straight away and Contact Form 7 needs it, so neither may be delayed.
		if ( ! in_array( $handle, array( 'stateart-tracking', 'wp-hooks', 'wp-i18n' ), true ) ) {
			return $tag;
		}
		foreach ( array( 'data-no-optimize', 'data-no-defer' ) as $attribute ) {
			if ( false === strpos( $tag, $attribute . '=' ) ) {
				$tag = str_replace( '<script ', '<script ' . $attribute . '="1" ', $tag );
			}
		}
		return $tag;
	},
	30,
	2
);

/* The text face is needed at once on English pages. Urdu pages ask for theirs in inc/journal.php. */
add_action(
	'wp_head',
	function () {
		if ( ! stateart_is_urdu() ) {
			echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url( get_template_directory_uri() . '/assets/fonts/inter-tight-latin-v1.woff2' ) . '">' . "\n";
		}
	},
	1
);

/* The hero poster is the largest thing on the home page: ask for the right one before the scripts arrive. */
add_action(
	'wp_head',
	function () {
		$dir = '/assets/video/Stateart-Hero21-r5-';
		if ( ! is_front_page() || stateart_mod( 'hero_video' ) || ! is_file( get_template_directory() . $dir . 'desktop.mp4' ) ) {
			return;
		}
		foreach ( array( 'portrait' => 'mobile', 'landscape' => 'desktop' ) as $side => $file ) {
			echo '<link rel="preload" as="image" fetchpriority="high" media="(orientation: ' . esc_attr( $side ) . ')" href="' . esc_url( get_template_directory_uri() . $dir . $file . '.webp' ) . '">' . "\n";
		}
	},
	1
);

add_action(
	'wp_head',
	function () {
		$img = get_template_directory_uri() . '/assets/img/';
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( $img . 'favicon.svg' ) . '" type="image/svg+xml">' . "\n";
			echo '<link rel="icon" href="' . esc_url( $img . 'favicon.ico' ) . '" sizes="any">' . "\n";
			echo '<link rel="apple-touch-icon" href="' . esc_url( $img . 'apple-touch-icon.png' ) . '">' . "\n";
		}
	},
	2
);

/*
 * After a theme update goes live, clear page caches once (LiteSpeed Cache and the Hostinger plugin),
 * so visitors don't keep seeing pages built by the old version.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'stateart_purged_ver' ) === STATEART_VERSION ) {
			return;
		}
		update_option( 'stateart_purged_ver', STATEART_VERSION, false );
		do_action( 'litespeed_purge_all' );
		if ( function_exists( 'wp_cache_flush' ) ) {
			wp_cache_flush();
		}
		do_action( 'hostinger_purge_cache' );
	},
	99
);

/* XML-RPC is not used (no Jetpack or mobile app publishing); turn it off and drop its pingback header. */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter(
	'wp_headers',
	function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);
add_filter(
	'xmlrpc_methods',
	function () {
		return array();
	}
);
