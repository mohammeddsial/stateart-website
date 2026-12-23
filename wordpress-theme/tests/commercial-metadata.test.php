<?php
/** Run with php tests/commercial-metadata.test.php. No database or network required. */
define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
function add_filter( $name, $callback, ...$args ) { $GLOBALS['commercial_filters'][ $name ] = $callback; }
function stateart_asset( $path ) { return 'https://example.test/' . $path; }
function get_queried_object() { return $GLOBALS['commercial_page']; }
function is_page( $id = null ) { return null === $id || $id === get_queried_object()->ID; }
function post_password_required( $post ) { return ! empty( $post->post_password ); }
function commercial_check( $ok, $message ) {
	if ( ! $ok ) {
		throw new RuntimeException( $message );
	}
}

$root = dirname( __DIR__ );
require $root . '/inc/topics.php';
require $root . '/inc/trophies.php';
require $root . '/inc/outdoor-advertising.php';
$guides = json_decode( file_get_contents( $root . '/assets/data/service-guides.json' ), true, 512, JSON_THROW_ON_ERROR );
$urdu   = json_decode( file_get_contents( $root . '/assets/data/urdu.json' ), true, 512, JSON_THROW_ON_ERROR );
$topics = stateart_topics();
$guides['outdoor-advertising'] = stateart_outdoor_service( array() );
$guides['trophies'] = stateart_trophy_service( array() );
$excerpt = $commercial_filters['get_the_excerpt'];
$document_title = $commercial_filters['pre_get_document_title'];

$pages = array(
	'printing', 'signage', 'packaging', 'outdoor-advertising', 'exhibition-stands',
	'sculptures-monuments', 'medals', 'trophies', 'flags', 'flex-printing',
	'3d-sign-boards', 'billboard-advertising', 'exhibition-stall-fabrication', 'smd-screens',
	'vehicle-branding', 'media-planning', 'tvc-production', 'digital-marketing', 'video-production', 'brand-activations', 'public-relations',
);
commercial_check( ! isset( $topics['tv-advertising'] ), 'Retired TV buying service' );
commercial_check( in_array( 'tvc-production', array_column( $topics['media-planning']['buying'][1], 2 ), true ), 'Missing TVC production link' );
commercial_check( str_contains( $topics['billboard-advertising']['lead'], 'books billboards' ), 'Billboard booking missing' );
commercial_check( str_contains( $topics['media-planning']['seo_description'], 'digital screen airtime' ), 'Screen airtime missing' );
$titles = $descriptions = array();
foreach ( $pages as $slug ) {
	if ( isset( $topics[ $slug ] ) ) {
		$commercial_page = (object) array( 'ID' => 7, 'post_type' => 'page', 'post_name' => $slug );
		$title = $document_title( 'Fallback' );
		$desc = $excerpt( 'Fallback', $commercial_page );
		commercial_check( $desc === $topics[ $slug ]['seo_description'], "$slug missing topic snippet" );
		commercial_check( $desc !== $topics[ $slug ]['lead'], "$slug snippet was used as visible copy" );
	} else {
		$title = $guides[ $slug ]['seo_title'];
		$desc = $guides[ $slug ]['desc'];
	}
	commercial_check( str_ends_with( $title, ' | Stateart' ) && substr_count( $title, 'Stateart' ) === 1, "$slug brand" );
	commercial_check( str_contains( $title, 'Lahore' ) || str_contains( $title, 'Pakistan' ), "$slug title location" );
	commercial_check( str_contains( $desc, 'Lahore' ) && strlen( $desc ) <= 158, "$slug local snippet or truncation" );
	commercial_check( ! isset( $titles[ $title ] ) && ! isset( $descriptions[ $desc ] ), "$slug duplicate metadata" );
	foreach ( array( $title, $desc ) as $text ) {
		commercial_check( strip_tags( $text ) === $text, "$slug markup in snippet" );
		commercial_check( preg_match( '/\p{Arabic}/u', $urdu[ $text ] ?? '' ), "$slug missing Urdu metadata" );
	}
	$titles[ $title ] = $descriptions[ $desc ] = true;
}

$commercial_page->post_password = 'protected';
commercial_check( $excerpt( 'Protected', $commercial_page ) === 'Protected', 'Password protection' );
$commercial_page->post_password = '';
$other = clone $commercial_page;
$other->ID = 8;
commercial_check( $excerpt( 'Different page', $other ) === 'Different page', 'Unrelated page excerpt' );
$commercial_page->post_name = 'vehicle-branding';
commercial_check( $excerpt( 'Fallback', $commercial_page ) === $topics['vehicle-branding']['seo_description'], 'Vehicle branding excerpt' );
$commercial_page->post_name = 'contact';
commercial_check( $excerpt( 'Contact', $commercial_page ) === 'Contact', 'Ordinary excerpt' );
echo 'PASS: ' . count( $pages ) . " unique local service snippets, Urdu metadata and scoped topic fallbacks\n";
