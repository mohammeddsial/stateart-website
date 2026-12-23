<?php
/** Run with php -d extension=mbstring tests/project-links.test.php from the theme root. */
define( 'ABSPATH', __DIR__ );
function add_filter( ...$args ) {}
function add_action( ...$args ) {}
function __( $value ) { return $value; }
function esc_html( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_html_e( $s ) { echo esc_html( $s ); }
function esc_url( $s ) { return esc_html( $s ); }
function esc_attr( $s ) { return esc_html( $s ); }
function get_option( $name ) { return 'permalink_structure' === $name ? '/%postname%/' : ''; }
function get_template_directory() { return dirname( __DIR__ ); }
function home_url( $path ) { return 'https://example.test' . $path; }
function stateart_asset( $path ) { return home_url( '/assets/' . $path ); }
function stateart_posts( $type ) { return array(); }
function stateart_defaults() { return json_decode( file_get_contents( get_template_directory() . '/assets/data/defaults.json' ), true ); }
function stateart_page( $slug ) {
	global $private;
	return $private ? null : (object) array( 'slug' => $slug, 'post_password' => '' );
}
function get_permalink( $page ) { return home_url( '/' . $page->slug . '/' ); }
function check_link( $ok, $info ) { if ( ! $ok ) throw new RuntimeException( $info ); }
require_once get_template_directory() . '/inc/services.php';
require_once get_template_directory() . '/inc/topics.php';
require_once get_template_directory() . '/inc/cases.php';

$services = stateart_services();
$translations = json_decode( file_get_contents( get_template_directory() . '/assets/data/urdu.json' ), true, 512, JSON_THROW_ON_ERROR );
foreach ( array( 'albums', 'custom-calligraphy', 'medals', 'sculptures-monuments' ) as $slug ) {
	$service = $services[ $slug ];
	$html = stateart_service_guide_html( $service );
	check_link( str_contains( $html, esc_html( $service['guide']['example'] ) ), 'Lost gallery guidance for ' . $slug );
	list( $target, $label, $summary ) = $service['guide']['projects'][0];
	$case = stateart_case( $target );
	check_link( $case && str_contains( $html, stateart_case_url( $target ) ), 'Missing study for ' . $slug );
	check_link( isset( $translations[ $label ], $translations[ $summary ] ), 'Missing Urdu copy for ' . $slug );
	check_link( isset( stateart_case_service_links( $case )[ $slug ] ), 'Missing return link for ' . $target );
}
$pylon = stateart_case_service_links( stateart_case( 'kfc' ) );
check_link( isset( $pylon['signage'], $pylon['project-execution'], $pylon['3d-sign-boards'] ), 'Missing KFC links' );
foreach ( stateart_topics() as $slug => $topic ) {
	$case = stateart_case( $topic['project'][0] );
	check_link( $case && isset( $translations[ $topic['title'] ] ), 'Missing topic project or translation for ' . $slug );
	$private = false;
	$links = stateart_case_service_links( $case );
	check_link( ( $links[ $slug ]['url'] ?? '' ) === home_url( '/services/' . $slug . '/' ), 'Missing return link for ' . $slug );
	$private = true;
	check_link( ! isset( stateart_case_service_links( $case )[ $slug ] ), 'Unpublished topic linked' );
}
foreach ( array( 'lahore-photo-album' => 'AI mockup', 'commemorative-medallions' => 'Product photograph' ) as $slug => $kind ) {
	$study = stateart_case( $slug );
	check_link( ! empty( $study['study']['items'] ) && stateart_case_filter_keys( $study ), 'Missing study or filter ' . $slug );
	foreach ( $study['study']['items'] as $item ) {
		check_link( $kind === $item[1] && is_file( get_template_directory() . '/assets/img/studies/' . $item[0] ), 'Image or credit mismatch' );
		for ( $i = 2; $i < 6; $i++ ) {
			check_link( $translations[ $item[ $i ] ] === $item[ $i + 4 ], 'Missing bilingual study detail' );
		}
	}
}
echo "PASS: project references, gallery guidance, return links, publication status, bilingual stories and image labels.\n";
