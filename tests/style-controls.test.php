<?php
function add_action() {}
function sanitize_hex_color( $c ) { return preg_match( '/^#([0-9a-f]{3}){1,2}$/i', (string) $c ) ? $c : null; }
require __DIR__ . '/../inc/style-controls.php';
function check( $ok, $why ) { if ( ! $ok ) { fwrite( STDERR, "FAIL $why\n" ); exit( 1 ); } }

check( '' === stateart_style_css( array() ), 'nothing set prints nothing' );
check( '' === stateart_style_css( array( 'navy' => '#451638', 'yellow' => '#FFE600' ) ), 'current colours print nothing' );
$css = stateart_style_css( array( 'navy' => '#112233' ) );
check( ':root{--navy:#112233}' === $css, 'palette override' );
$css = stateart_style_css( array( 'h1_color' => '#ff0000', 'h1_bg' => '#000000', 'h1_size' => 64, 'h1_size_mobile' => 36 ) );
check( str_contains( $css, 'body :is(h1,#sa-x){color:#ff0000!important;background-color:#000000!important' ), 'heading colours' );
check( str_contains( $css, 'body :is(h1,#sa-x) span{color:inherit!important}' ), 'two-tone words follow' );
check( str_contains( $css, '@media(max-width:781px){body :is(h1,#sa-x){font-size:36px!important}}' ), 'mobile size' );
check( str_contains( $css, '@media(min-width:782px){body :is(h1,#sa-x){font-size:64px!important}}' ), 'desktop size' );
check( ! str_contains( $css, 'h2' ), 'other headings untouched' );
check( '' === stateart_style_css( array( 'h2_color' => 'red;}</style><script>', 'h2_size' => '9999', 'h3_size' => 'abc', 'navy' => 'x' ) ), 'bad input ignored' );
$html = stateart_style_inject( '<head><link></head><body>', ':root{--navy:#000}' );
check( '<head><link><style id="stateart-style">:root{--navy:#000}</style></head><body>' === $html, 'injected last in head' );
check( '<head></head>' === stateart_style_inject( '<head></head>', '' ), 'no empty style tag' );
function lum( $h ) { $v = array(); foreach ( str_split( substr( $h, 1 ), 2 ) as $x ) { $c = hexdec( $x ) / 255; $v[] = $c <= .03928 ? $c / 12.92 : pow( ( $c + .055 ) / 1.055, 2.4 ); } return .2126 * $v[0] + .7152 * $v[1] + .0722 * $v[2]; }
function ratio( $a, $b ) { $x = lum( $a ); $y = lum( $b ); return ( max( $x, $y ) + .05 ) / ( min( $x, $y ) + .05 ); }
$palettes = stateart_style_palettes();
check( array( 'current', 'original', 'emerald', 'charcoal', 'terracotta', 'butter', 'butter-ink', 'butter-sky', 'butter-magenta', 'butter-olive' ) === array_keys( $palettes ), 'ten palettes' );
foreach ( $palettes as $slug => $palette ) {
	$c = $palette['colors'];
	check( ratio( $c['navy'], $c['paper'] ) >= 7, "$slug headings readable" );
	check( ratio( $c['mute'], $c['paper'] ) >= 4.5, "$slug muted text readable" );
	check( ratio( 'butter-magenta' === $slug ? '#ffffff' : $c['navy'], $c['yellow'] ) >= 4.5, "$slug button text readable" );
	check( ratio( $c['mute'], $c['soft'] ) >= 4.5 || ! str_starts_with( $slug, 'butter' ), "$slug muted text readable on soft" );
	check( in_array( $slug, array( 'current', 'charcoal' ), true ) === ( '' === stateart_style_sections( $slug ) ), "$slug sections" );
}
check( '' === stateart_style_css( array( 'palette' => 'current' ) ), 'current palette prints nothing' );
check( '' === stateart_style_css( array( 'palette' => 'nope' ) ), 'unknown palette ignored' );
$css = stateart_style_css( array( 'palette' => 'original' ) );
check( str_contains( $css, '--navy:#1a2a5e' ) && str_contains( $css, '--paper:#ffffff' ) && str_contains( $css, '--ink-3:#26335e' ), 'original palette applies' );
$css = stateart_style_css( array( 'palette' => 'emerald', 'yellow' => '#ff0000' ) );
check( str_contains( $css, '--navy:#0f3d33' ) && str_contains( $css, '--yellow:#ff0000' ), 'single picker overrides palette' );
$bar = stateart_style_switcher_html( $palettes, 'https://x.test/wp-admin/customize.php?a=1&b=2' );
foreach ( array_keys( $palettes ) as $slug ) { check( str_contains( $bar, 'data-palette="' . $slug . '"' ), "switcher has $slug" ); }
check( str_contains( $bar, '"--navy":"#0f3d33"' ) && str_contains( $bar, 'data-palette=""' ), 'colours and reset' );
check( str_contains( $bar, 'a=1&amp;b=2' ), 'link escaped' );
check( str_contains( stateart_style_css( array( 'palette' => 'emerald' ) ), '--panel:#e8f1ec;--tint:#e8f1ec' ), 'estimator panels follow' );
$css = stateart_style_css( array( 'palette' => 'butter-sky' ) );
check( str_contains( $css, '--paper:#fffceb' ) && str_contains( $css, '--strong:#bde6f6' ), 'butter palette colours its sections' );
check( ! str_contains( stateart_style_css( array( 'palette' => 'charcoal' ) ), '--strong' ), 'the live palette keeps its section colours' );
echo "PASS style controls\n";


