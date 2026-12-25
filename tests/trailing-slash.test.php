<?php
/** Run from this theme's root with php tests/trailing-slash.test.php. */
define( 'ABSPATH', __DIR__ );
function add_filter( ...$args ) {}
function add_action( ...$args ) {}
require dirname( __DIR__ ) . '/inc/bilingual.php';
$cases = array(
	'/urdu'                        => '/urdu/',
	'/urdu/contact'                => '/urdu/contact/',
	'/urdu/services/signage'       => '/urdu/services/signage/',
	'/services/signage'            => '/services/signage/',
	'/case-studies/toppy'          => '/case-studies/toppy/',
	'/urdu/services/signage/'      => '',
	'/services/signage/'           => '',
	'/'                            => '',
	'/llms.txt'                    => '',
	'/services/signage.md'         => '',
	'/urdu/services/signage.md'    => '',
	'/wp-json/stateart/v1/x'       => '',
	'/urdu//example.com'           => '',
	"/services/signage\n"          => '',
);
foreach ( $cases as $path => $want ) {
	if ( stateart_slash_target( $path ) !== $want ) {
		throw new RuntimeException( 'Slash redirect: ' . $path );
	}
}
echo 'PASS ' . count( $cases ) . " trailing slash addresses.\n";
