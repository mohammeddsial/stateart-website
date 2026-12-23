<?php
/** Run with php tests/pinterest.test.php. */
define( 'ABSPATH', __DIR__ );
function get_template_directory() { return dirname( __DIR__ ); }
function get_template_directory_uri() { return 'https://example.test/theme'; }
function home_url() { return 'https://example.test/'; }
function wp_parse_url( $url, $component ) { return parse_url( $url, $component ); }
function __( $s ) { return $s; }
function esc_attr( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return esc_attr( $s ); }
function did_action() { return 0; }
function get_theme_mod( $name, $fallback ) { global $mods; return $mods[ $name ] ?? $fallback; }
function check_pin( $ok, $message ) { if ( ! $ok ) throw new RuntimeException( $message ); }
require dirname( __DIR__ ) . '/inc/content.php';

$pin = 'https://www.pinterest.com/stateartpakistan/';
foreach ( array( 'social foot-social', 'social' ) as $class ) {
	$list = stateart_social_links( $class );
	check_pin( 1 === substr_count( $list, 'href="' . $pin . '"' ), 'Missing or repeated Pinterest link' );
	check_pin( str_contains( $list, 'rel="noopener me" aria-label="Stateart on Pinterest"><svg' ), 'Named Pinterest icon' );
	foreach ( array( 'Facebook', 'X', 'LinkedIn', 'YouTube', 'Instagram', 'TikTok' ) as $network ) {
		check_pin( str_contains( $list, 'Stateart on ' . $network . '"' ), $network );
	}
}
$mods['sa_seo_social'] = 'https://pinterest.com.example.test/pretend/';
check_pin( '' === stateart_social_links(), 'Respect Customizer and match exact hosts' );
$mods['sa_seo_social'] = 'https://pinterest.com/stateartpakistan/';
check_pin( str_contains( stateart_social_links(), 'Stateart on Pinterest' ), 'Bare host' );
$head = file_get_contents( dirname( __DIR__ ) . '/header.php' );
check_pin( 1 === preg_match( '~<head>.*?is_front_page\(\).*?<meta name="p:domain_verify" content="[0-9a-f]{32}">.*?</head>~s', $head ), 'Homepage verification tag' );
echo "PASS Pinterest profile, accessible icon, original social networks, Customizer and claim tag\n";
