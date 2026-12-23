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
echo "PASS style controls\n";
