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
foreach ( array( 'printing' => 24, 'flex-printing' => 2, 'packaging' => 12, 'corporate-gifts' => 13, 'signage' => 6, '3d-sign-boards' => 3, 'retail-branding' => 2,
	'outdoor-advertising' => 1, 'smd-screens' => 3, 'project-execution' => 1, 'interiors-fit-outs' => 1,
	'flags' => 1, 'brand-activations' => 1, 'digital-marketing' => 1, 'video-production' => 1,
) as $slug => $count ) {
	$url   = home_url( '/services/' . $slug . '/' );
	$page  = array( 'type' => in_array( $slug, array( 'flex-printing', '3d-sign-boards', 'retail-branding', 'smd-screens', 'brand-activations', 'digital-marketing', 'video-production' ), true ) ? 'page' : 'service', 'url' => $url );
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
echo "All seventy-two bilingual service types and offers passed.\n";
