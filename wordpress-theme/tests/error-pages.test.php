<?php
/** Run with php tests/error-pages.test.php. No server or WordPress required. */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
require_once dirname( __DIR__ ) . '/inc/error-page.php';

foreach ( stateart_error_messages() as $code => $copy ) {
	foreach ( array( false, true ) as $urdu ) {
		ob_start();
		stateart_error_panel( $code, $urdu, '/?a=1&b=2', '/services/', $urdu ? '/case-studies/example/?error_lang=en' : '?error_lang=ur' );
		$html = ob_get_clean();
		$target = $code >= 500 || 429 === $code ? 'mailto:info@stateart.pk' : '/services/';
		foreach ( array( $copy[ $urdu ? 2 : 0 ], $urdu ? '/case-studies/example/?error_lang=en' : '?error_lang=ur', ">$code</text>", 'href="/?a=1&amp;b=2"', 'href="' . $target . '"' ) as $expected ) {
			if ( false === strpos( $html, $expected ) ) {
				throw new RuntimeException( "Error $code missing $expected" );
			}
		}
	}
}
echo "Error codes, titles and recovery actions passed in English and Urdu.\n";
