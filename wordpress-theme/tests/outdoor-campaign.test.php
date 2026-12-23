<?php
/** Standalone metadata and translation regression checks for Lahore outdoor campaigns. */
define( 'ABSPATH', __DIR__ );
function add_filter( ...$args ) {}
function add_action( ...$args ) {}
function stateart_asset( $name ) { return 'https://example.test/' . $name; }
require dirname( __DIR__ ) . '/inc/localize.php';
require dirname( __DIR__ ) . '/inc/topics.php';
require dirname( __DIR__ ) . '/inc/service-types.php';
require dirname( __DIR__ ) . '/inc/outdoor-advertising.php';

function outdoor_check( $valid, $message ) {
	if ( ! $valid ) {
		throw new RuntimeException( $message );
	}
}

$billboard = stateart_topics()['billboard-advertising'];
$outdoor   = stateart_outdoor_service( array() );
outdoor_check( $billboard['parent'] !== $billboard['related'][0], 'Duplicate outdoor link' );
outdoor_check( $outdoor['desc'] === stateart_service_types( 'outdoor-advertising' )['meta'], 'Outdoor description override' );
outdoor_check( file_exists( dirname( __DIR__ ) . '/assets/img/studies/' . $billboard['cover'] . '.webp' ), 'Missing billboard artwork' );
outdoor_check( stateart_ur_text( $billboard['units'] ) !== $billboard['units'], 'Calculator unit' );
$seen = array();
foreach ( array( 'billboard-advertising' => $billboard, 'outdoor-advertising' => $outdoor ) as $slug => $service ) {
	$title = $service['seo_title'] . ( isset( $service['parent'] ) ? ' | Stateart' : '' );
	$desc  = $service['seo_description'] ?? $service['desc'];
	$path  = '/services/' . $slug . '/';
	$html  = '<html lang="en"><head><title>' . stateart_ur_escape( $title ) . '</title><meta name="description" content="' . stateart_ur_escape( $desc ) . '"></head><body><h1>Heading</h1></body></html>';
	$ur    = stateart_render_urdu( $html, $path, 'https://example.test', '/assets' );
	foreach ( array( $title, $desc ) as $english ) {
		$translated = stateart_ur_text( $english );
		outdoor_check( $translated !== $english && str_contains( $ur, stateart_ur_escape( $translated ) ), $slug . ' missing localized snippet' );
	}
	outdoor_check( count( $service['faq'] ) >= 3, $slug . ' questions' );
	foreach ( $service['faq'] as list( $question, $answer ) ) {
		outdoor_check( ! isset( $seen[ $question ] ), 'Duplicate question ' . $question );
		$seen[ $question ] = true;
		foreach ( array( $question, $answer ) as $text ) {
			outdoor_check( preg_match( '/\p{Arabic}/u', stateart_ur_text( $text ) ), $text );
		}
	}
}
echo "Outdoor and billboard bilingual checks passed.\n";
