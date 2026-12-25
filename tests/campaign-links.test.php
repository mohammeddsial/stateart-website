<?php
/** Run with php tests/campaign-links.test.php. */
define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function home_url( $path = '' ) { return 'https://example.test' . $path; }
function esc_url( $url ) { return htmlspecialchars( $url ); }
function esc_html( $value ) { return htmlspecialchars( $value ); }
function stateart_page( $path ) {
    if ( in_array( $path, $GLOBALS['missing'] ?? array(), true ) ) {
        return null;
    }
    return (object) array( 'path' => $path, 'post_password' => $path === ( $GLOBALS['locked'] ?? '' ) ? 'private' : '' );
}
function get_permalink( $page ) { return home_url( '/' . $page->path . '/' ); }
require dirname( __DIR__ ) . '/inc/topics.php';
require dirname( __DIR__ ) . '/inc/localize.php';

function campaign_check( $ok, $message ) {
    if ( ! $ok ) {
        throw new RuntimeException( $message );
    }
}

$topics = stateart_topics();
$hub = 'media-planning';
$destinations = array( $hub );
foreach ( $topics as $slug => $topic ) {
    if ( $hub === $topic['parent'] ) {
        $destinations[] = $slug;
        campaign_check( in_array( $slug, array_column( $topics[ $hub ]['buying'][1], 2 ), true ), 'Missing from media planning: ' . $slug );
    }
}
$sources = array_merge( array( 'about', 'branding', 'events-stages', 'exhibition-stands', 'billboard-advertising', 'smd-screens', 'retail-branding' ), array_diff( $destinations, array( $hub ) ) );
$sources[] = $hub;
// The agency page is a service of its own, outside the media planning group.
$incoming = array_fill_keys( array_merge( $destinations, array( 'advertising-agency' ) ), 0 );
foreach ( $sources as $source ) {
    ob_start();
    stateart_campaign_links( $source );
    $html = ob_get_clean();
    preg_match_all( '~<a class="u" href="https://example.test/services/([a-z-]+)/">([^<]+)</a>~u', $html, $links );
    campaign_check( $links[1] && count( $links[1] ) === count( array_unique( $links[1] ) ), 'Missing or duplicate link on ' . $source );
    foreach ( $links[1] as $index => $slug ) {
        campaign_check( isset( $incoming[ $slug ] ) && ! in_array( $slug, array( $source, $topics[ $source ]['parent'] ?? '', $topics[ $source ]['related'][0] ?? '' ), true ), 'Invalid destination on ' . $source );
        $incoming[ $slug ]++;
        $text = stateart_ur_text( html_entity_decode( $links[2][ $index ] ) );
        campaign_check( preg_match( '/\p{Arabic}/u', $text ) && ! preg_match( '/[A-Za-z]/', $text ), 'Missing Urdu label on ' . $source );
    }
}
campaign_check( min( $incoming ) >= 2, 'Every campaign service needs multiple incoming links.' );
$missing = array( 'services/media-planning', 'services/advertising-agency' );
$locked = 'services/digital-marketing';
ob_start();
stateart_campaign_links( 'about' );
campaign_check( '' === ob_get_clean(), 'Private or unpublished page was linked.' );
echo "Campaign link tests passed.\n";
