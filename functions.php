<?php
/**
 * Stateart theme functions.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STATEART_VERSION', '1.10.1' );

require get_template_directory() . '/inc/content.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/import.php';
require get_template_directory() . '/inc/cases.php';
require get_template_directory() . '/inc/email.php';
require get_template_directory() . '/inc/brief.php';
require get_template_directory() . '/inc/cf7.php';
require get_template_directory() . '/inc/ticker.php';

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
		wp_enqueue_style( 'stateart-fonts', 'https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500&family=Jost:wght@300;400&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_style( 'stateart', $uri . '/css/site.css', array( 'stateart-fonts' ), STATEART_VERSION );
		if ( is_front_page() ) {
			wp_enqueue_script( 'stateart', $uri . '/js/site.js', array(), STATEART_VERSION, true );
			wp_add_inline_script( 'stateart', 'window.STATEART=' . wp_json_encode( array( 'data' => stateart_script_data() ) ) . ';', 'before' );
		} else {
			wp_enqueue_script( 'stateart-inner', $uri . '/js/case.js', array(), STATEART_VERSION, true );
		}
	}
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
		if ( is_front_page() ) {
			echo '<meta name="description" content="' . esc_attr( get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : __( 'Stateart Pakistan is a strategy-first brand, creative and media studio in Lahore. From concept to concrete.', 'stateart' ) ) . '">' . "\n";
		}
	},
	2
);
