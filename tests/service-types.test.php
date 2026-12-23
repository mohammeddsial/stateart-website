<?php
/** Standalone checks for service sections, localized copy and the matching offer catalog. */
define( 'ABSPATH', __DIR__ );
function esc_html( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return esc_html( $s ); }
function esc_url( $s ) { return esc_html( $s ); }
function home_url( $path ) { return 'https://example.test' . $path; }
function get_permalink( $p ) { return home_url( '/' . $p->path . '/' ); }
function post_password_required() { return $GLOBALS['locked']; }
function stateart_page( $path ) { return (object) array( 'path' => $path, 'post_password' => '' ); }
function check_product( $ok, $where ) {
	if ( ! $ok ) {
		throw new RuntimeException( $where );
	}
}
require dirname( __DIR__ ) . '/inc/service-types.php';
require dirname( __DIR__ ) . '/inc/localize.php';
$locked = false;
foreach ( array( 'printing' => 28, 'packaging' => 16, 'corporate-gifts' => 13, 'signage' => 6, 'retail-branding' => 3,
	'outdoor-advertising' => 5, 'smd-screens' => 11, 'project-execution' => 2, 'interiors-fit-outs' => 1, 'flags' => 4,
	'brand-activations' => 8, 'digital-marketing' => 6, 'video-production' => 6, 'flex-printing' => 2, '3d-sign-boards' => 3,
	'billboard-advertising' => 2, 'transit-advertising' => 1, 'vehicle-branding' => 1, 'branding' => 2, 'events-stages' => 6,
	'exhibition-stands' => 1, 'exhibition-stall-fabrication' => 1, 'trade-marketing' => 1, 'media-planning' => 2, 'public-relations' => 2,
) as $slug => $count ) {
	$url   = home_url( '/services/' . $slug . '/' );
	$page  = array( 'type' => in_array( $slug, array( 'flex-printing', '3d-sign-boards', 'retail-branding', 'smd-screens', 'brand-activations', 'digital-marketing', 'video-production', 'billboard-advertising', 'vehicle-branding', 'exhibition-stall-fabrication', 'media-planning', 'public-relations' ), true ) ? 'page' : 'service', 'url' => $url );
	$group = stateart_page_types( $page );
	check_product( count( $group['items'] ) === $count, $slug );
	// Pages without a catalog description keep the one they already have.
	check_product( ! isset( $group['meta'] ) || ( strlen( $group['meta'] ) <= 160 && $group['meta'] !== stateart_ur_text( $group['meta'] ) ), 'Metadata ' . $slug );
	$page['service_types'] = $group;
	ob_start();
	stateart_service_type_sections( $slug );
	$html = ob_get_clean();
	$node = array( '@type' => 'Service', '@id' => $url . '#service', 'name' => $slug );
	$graph = stateart_service_type_graph( array( $node ), $page );
	$offers = $graph[0]['hasOfferCatalog']['itemListElement'];
	check_product( count( $offers ) === $count, 'Offer count ' . $slug );
	foreach ( $group['items'] as $id => $item ) {
		check_product( 1 === substr_count( $html, 'id="' . $id . '"' ), $id );
		$offer = array_shift( $offers )['itemOffered'];
		check_product( $offer['url'] === $url . '#' . $id && $offer['name'] === $item['name'] && $offer['description'] === $item['description'], 'Catalog ' . $id );
		foreach ( array( 'name', 'description', 'brief' ) as $field ) {
			check_product( str_contains( $html, esc_html( $item[ $field ] ) ) && preg_match( '/\p{Arabic}/u', stateart_ur_text( $item[ $field ] ) ), $id . ' ' . $field );
		}
		if ( isset( $item['related'] ) ) {
			list( $parent, $anchor ) = $item['related'];
			check_product( isset( stateart_service_types( $parent )['items'][ $anchor ] ), 'Target ' . $id );
			check_product( str_contains( $html, '/services/' . $parent . '/#' . $anchor ), 'Link ' . $id );
		}
	}
}
$locked = true;
check_product( ! stateart_page_types( $page ), 'Locked page' );
$locked = false;
$page['url'] = home_url( '/articles/printing/' );
check_product( ! stateart_page_types( $page ), 'Unrelated page' );
echo "All one hundred and thirty-three bilingual service types and offers passed.\n";
