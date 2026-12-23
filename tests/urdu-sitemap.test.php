<?php
/** Run with php tests/urdu-sitemap.test.php. */
define( 'ABSPATH', __DIR__ );
class WP_Sitemaps_Provider {
	public $name, $object_type;
}
function add_action( $hook, $callback, ...$args ) {
	if ( 'init' === $hook ) {
		$GLOBALS['sitemap_init'][] = $callback;
	}
}
function add_filter( ...$args ) {}
function home_url( $path = '' ) { return 'https://example.test' . $path; }
function get_option( $key ) { return 'permalink_structure' === $key ? '/%postname%/' : false; }
function wp_sitemaps_get_max_urls( $type ) { return 2; }
function wp_get_sitemap_providers() { return $GLOBALS['providers']; }
function wp_register_sitemap_provider( $name, $provider ) { $GLOBALS['providers'][ $name ] = $provider; }
require dirname( __DIR__ ) . '/inc/localize.php';
require dirname( __DIR__ ) . '/inc/seo.php';
foreach ( $sitemap_init as $callback ) {
	$callback();
	if ( isset( $providers['urdu'] ) ) {
		break;
	}
}
class Stateart_Test_Source {
	private $pages;
	public function __construct( $pages ) { $this->pages = $pages; }
	public function get_max_num_pages( $type ) { return count( $this->pages[ $type ] ); }
	public function get_url_list( $page, $type ) {
		return array_map( static function ( $path ) {
			return array( 'loc' => $path[0] === '/' ? home_url( $path ) : $path );
		}, $this->pages[ $type ][ $page - 1 ] );
	}
}
$providers['posts'] = new Stateart_Test_Source( array(
	'page' => array(
		array( '/', '/urdu/', '/services/', '/services/tvc-production/' ),
		array( '/services/new-service/', '/services/', '/urdu/services/', '/too/deep/path/', '/foo/?test', 'https://other.test/' ),
	),
	'post' => array( array( '/journal-entry/' ) ),
) );
$providers['stateart'] = new Stateart_Test_Source( array( '' => array( array( '/calculator/', '/case-studies/', '/case-studies/example/' ) ) ) );
$provider = $providers['urdu'];
$expected = array( '/services/', '/services/tvc-production/', '/services/new-service/', '/journal-entry/', '/calculator/', '/case-studies/', '/case-studies/example/' );
$actual = array();
for ( $i = 1; $i <= $provider->get_max_num_pages(); $i++ ) {
	$actual = array_merge( $actual, array_column( $provider->get_url_list( $i ), 'loc' ) );
}
if ( 4 !== $provider->get_max_num_pages() || $provider->get_url_list( 5 ) ||
	array_map( static function ( $path ) { return home_url( '/urdu' . $path ); }, $expected ) !== $actual ) {
	throw new RuntimeException( 'Unexpected Urdu sitemap URLs or pagination.' );
}
echo "Urdu sitemap checks passed.\n";
