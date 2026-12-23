<?php
/** Run with php tests/media-planning.test.php. */
define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
require dirname( __DIR__ ) . '/inc/localize.php';
require dirname( __DIR__ ) . '/inc/topics.php';

function media_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
}

$topic = stateart_topics()['media-planning'];
$title = $topic['seo_title'] . ' | Stateart';
$desc  = $topic['seo_description'];
$html  = '<html lang="en"><head><title>' . stateart_ur_escape( $title ) . '</title><meta name="description" content="' . stateart_ur_escape( $desc ) . '"></head><body><h1>Media planning</h1><p class="cs-lead">' . stateart_ur_escape( $topic['lead'] ) . '</p></body></html>';
$urdu  = stateart_render_urdu( $html, '/services/media-planning/', 'https://example.test', '/assets' );
foreach ( array( $title, $desc ) as $english ) {
	$translation = stateart_ur_text( $english );
	media_check( $translation !== $english && str_contains( $urdu, stateart_ur_escape( $translation ) ), 'Localized metadata missing' );
}
media_check( in_array( 'billboard-advertising', array_column( $topic['buying'][1], 2 ), true ), 'Billboard booking link missing' );
media_check( count( $topic['faq'] ) >= 4, 'Booking questions missing' );
foreach ( array_merge( $topic['faq'], $topic['steps'], $topic['buying'][1] ) as $row ) {
	foreach ( array_slice( $row, 0, 2 ) as $label ) {
		media_check( preg_match( '/\p{Arabic}/u', stateart_ur_text( $label ) ), $label );
	}
}
foreach ( array( 'title', 'breadcrumb_label', 'lead', 'faq_title', 'steps_title', 'brief' ) as $field ) {
	media_check( preg_match( '/\p{Arabic}/u', stateart_ur_text( $topic[ $field ] ) ), $field );
}
echo "Bilingual media planning metadata, bookings and FAQs passed.\n";
