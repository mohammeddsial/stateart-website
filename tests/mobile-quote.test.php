<?php
/** Run with php tests/mobile-quote.test.php. No network or WordPress credentials. */
define( 'ABSPATH', __DIR__ );
function get_template_directory() { return dirname( __DIR__ ); }
function get_template_directory_uri() { return 'https://example.test/theme'; }
function home_url() { return 'https://example.test/'; }
function wp_parse_url( $url, $component ) { return parse_url( $url, $component ); }
function __( $s ) { return $s; }
function esc_attr( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return esc_attr( $s ); }
function esc_attr__( $s ) { return esc_attr( __( $s ) ); }
function esc_html__( $s ) { return esc_attr( __( $s ) ); }
function did_action() { return 0; }
function get_theme_mod( $name, $fallback ) { global $mods; return $mods[ $name ] ?? $fallback; }
function check_mobile( $ok, $message ) { if ( ! $ok ) throw new RuntimeException( $message ); }
require dirname( __DIR__ ) . '/inc/content.php';

$mods = array( 'sa_person_whatsapp' => '', 'sa_person_whatsapp_text' => 'A & B?' );
ob_start();
stateart_whatsapp_link( 'nav-whatsapp', 'WhatsApp Stateart' );
check_mobile( '' === ob_get_clean(), 'Empty number must hide the link' );

foreach ( array( '+92 328 6132802' => '923286132802', '+92 311 7778601' => '923117778601' ) as $setting => $digits ) {
$mods['sa_person_whatsapp'] = $setting;
check_mobile( $digits === stateart_wa_number(), 'Wrong WhatsApp number' );
foreach ( array( 'nav-whatsapp', 'cp-btn cp-wa' ) as $class ) {
	ob_start();
	stateart_whatsapp_link( $class, 'WhatsApp Stateart' );
	$link = ob_get_clean();
	check_mobile( str_contains( $link, 'href="https://wa.me/' . $digits . '?text=A%20%26%20B%3F%20%5BSA%3Awebsite%5D"' ), 'Unexpected WhatsApp number or message' );
	check_mobile( str_contains( $link, 'aria-label="WhatsApp Stateart"' ) && str_contains( $link, 'rel="noopener"' ), 'Unnamed or unsafe link' );
}
}
$mods['sa_person_whatsapp'] = '';
check_mobile( '923286132802' === stateart_wa_number(), 'Missing fallback WhatsApp number' );
ob_start();
stateart_brief_button();
$button = ob_get_clean();
check_mobile( str_contains( $button, 'aria-controls="brief-dialog"' ) && str_contains( $button, '>Get a quote<' ), 'Quote label or dialog target missing' );
echo "PASS: WhatsApp settings, link encoding, accessible names and quote target\n";
