<?php
/** Run from the theme root with php -d extension=mbstring tests/ai-search.test.php. */
define( 'ABSPATH', __DIR__ );
$theme = $argv[1] ?? dirname( __DIR__ );
$meta = $pages = array();
function check_search( $ok, $message ) { if ( ! $ok ) throw new RuntimeException( $message ); }
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function __( $s ) { return $s; }
function stateart_defaults() { return array( 'services' => array() ); }
function get_bloginfo( $key ) { return $key === 'name' ? 'Stateart' : 'en'; }
function stateart_mod( $key ) { global $location; return $location[ $key ] ?? ''; }
function stateart_lines( $s ) { return array_filter( explode( "\n", $s ) ); }
function stateart_pairs( $s ) { return array(); }
function stateart_terms_url() { return ''; }
function stateart_cases() { return array(); }
function stateart_faq_url() { return home_url( '/faq/' ); }
function home_url( $path ) { return 'https://example.test' . $path; }
function rest_url( $path ) { return home_url( '/wp-json/' . $path ); }
function stateart_asset( $path ) { return home_url( '/assets/' . $path ); }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
function esc_url_raw( $url ) { return $url; }
function esc_html( $s ) { return htmlspecialchars( $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ); }
function wp_json_encode( $s, $flags = 0 ) { return json_encode( $s, $flags | JSON_THROW_ON_ERROR ); }
function get_option( $key ) { return $key === 'permalink_structure' ? '/%postname%/' : ''; }
function get_template_directory() { global $theme; return $theme; }
function get_post_meta( $id, $key ) { global $meta; return $meta[ $id ][ $key ] ?? ''; }
function update_post_meta( $id, $key, $value ) { global $meta; $meta[ $id ][ $key ] = $value; }
function get_post_field( $field, $id ) { global $pages; return $pages[ $id ]->$field; }
function get_post_status( $id ) { return get_post_field( 'post_status', $id ); }
function stateart_page( $path ) { global $pages; foreach ( $pages as $p ) if ( $p->path === $path && 'publish' === $p->post_status ) return $p; return null; }
function stateart_page_url( $path, $fallback ) { return stateart_page( $path ) ? home_url( "/$path/" ) : $fallback; }
function stateart_services_page() { return stateart_page( 'services' ); }
function get_permalink( $p ) { return home_url( '/' . $p->path . '/' ); }
function get_posts( $args ) {
	global $pages;
	if ( empty( $args['post_parent'] ) ) return array();
	check_search( 'publish' === $args['post_status'] && false === $args['has_password'], 'Published, public pages only' );
	return array_filter( $pages, static fn( $p ) => $p->post_parent === $args['post_parent'] && ! $p->post_password && 'publish' === $p->post_status );
}
function add_page( $path, $parent = 0 ) {
	global $pages;
	$id = count( $pages ) + 1;
	return $pages[ $id ] = (object) array(
		'ID' => $id, 'post_name' => basename( $path ), 'path' => $path,
		'post_parent' => $parent, 'post_status' => 'publish', 'post_password' => '',
	);
}
require $theme . '/inc/services.php';
require $theme . '/inc/journal.php';
require __DIR__ . '/../inc/seo.php';
require __DIR__ . '/../inc/mcp.php';
require __DIR__ . '/../inc/page-editor.php';

function search_nodes( $data ) {
	$nodes = array();
	foreach ( $data['@graph'] as $node ) {
		$type = $node['@type'];
		if ( is_array( $type ) ) continue;
		check_search( ! isset( $nodes[ $type ] ), "Duplicate $type" );
		$nodes[ $type ] = $node;
	}
	return $nodes;
}
function edited_nodes( $id, $data, $main, $edits ) {
	global $meta;
	$html = '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>' . $main;
	check_search( stateart_editor_output( $html, $id ) === $html, 'Unedited page changed' );
	foreach ( stateart_editor_fields( $main ) as $field ) {
		if ( isset( $edits[ $field['default'] ] ) ) $meta[ $id ]['_stateart_editor_values'][ $field['id'] ] = $edits[ $field['default'] ];
	}
	$new = stateart_editor_output( $html, $id );
	preg_match( '~<script[^>]+>(.*?)</script>~s', $new, $match );
	return search_nodes( json_decode( $match[1], true, 512, JSON_THROW_ON_ERROR ) );
}


$defaults = json_decode( file_get_contents( $theme . '/assets/data/defaults.json' ), true, 512, JSON_THROW_ON_ERROR );
$location = array( 'office' => $defaults['contact']['office'], 'seo_city' => 'Lahore', 'seo_phone' => '+92 328 6132802' );
$press = array( 'type' => 'press' ) + stateart_press_details();
$graph = array_column( stateart_schema( $press )['@graph'], null, '@id' );
$office = $graph[ home_url( '/#organization' ) ];
$unit = $graph[ $press['url'] . '#press' ];
check_search( in_array( 'LocalBusiness', $office['@type'], true ) && '54660' === $office['address']['postalCode'], 'Gulberg office address' );
check_search( '923286132802' === preg_replace( '/[^0-9]/', '', $office['telephone'] ), 'Gulberg office phone' );
check_search( '54000' === $unit['address']['postalCode'] && '+923314214942' === $unit['telephone'] && $press['map'] === $unit['hasMap'], 'Royal Park details' );
$location['office'] = "پلاٹ نمبر ۹۰، سویٹ بی ۷، پہلی منزل\nمین کینال روڈ، گلبرگ ۲، لاہور";
$graph = array_column( stateart_schema( $press )['@graph'], null, '@id' );
$address = $graph[ home_url( '/#organization' ) ]['address'];
check_search( '54660' === $address['postalCode'] && false === strpos( $address['streetAddress'], 'لاہور' ), 'Urdu office postcode and locality' );
$location['office'] = 'Different address, Lahore';
$graph = array_column( stateart_schema( $press )['@graph'], null, '@id' );
check_search( ! isset( $graph[ home_url( '/#organization' ) ]['address']['postalCode'] ), 'Stale postcode after office change' );
$location = array();

$parent = add_page( 'services' );
add_page( 'areas' );
add_page( 'faq' );
foreach ( stateart_services() as $slug => $sv ) {
	$page = add_page( "services/$slug", $parent->ID );
	$data = stateart_schema( array( 'type' => 'service', 'service' => $sv, 'url' => $sv['url'], 'title' => $sv['name'], 'desc' => $sv['desc'], 'image' => '' ) );
	$nodes = search_nodes( $data );
	$main = '<main><section class="svc-hero"><h1>' . esc_html( $sv['name'] ) . '</h1></section><p class="cs-lead">' . esc_html( $sv['lead'] ) . '</p></main>';
	$edited = edited_nodes( $page->ID, $data, $main, array( $sv['lead'] => 'New service lead ' . $slug ) );
	check_search( $edited['Service']['description'] === 'New service lead ' . $slug, 'Stale service lead ' . $slug );
	check_search( $edited['Service']['serviceType'] === $nodes['Service']['serviceType'], 'Unexpected catalog change' );
}
foreach ( stateart_topics() as $slug => $topic ) {
	$page = add_page( "services/$slug", $parent->ID );
	$p = array( 'type' => 'page', 'topic' => $topic, 'title' => $topic['title'], 'desc' => 'Page summary', 'image' => '', 'url' => get_permalink( $page ) );
	$data = stateart_schema( $p );
	$nodes = search_nodes( $data );
	$sv = $nodes['Service'];
	check_search( $sv['name'] === $topic['title'] && $sv['description'] === $topic['lead'], "$slug service does not match the page" );
	check_search( $nodes['WebPage']['mainEntity']['@id'] === $sv['@id'] && $sv['provider']['@id'] === home_url( '/#organization' ), 'Broken entity links' );
	if ( 'flex-printing' === $slug ) {
		$main = '<main><div class="service-intro"><h1><span>Flex &amp; panaflex printing</span> in Lahore</h1><p class="cs-lead">' . esc_html( $topic['lead'] ) . '</p></div></main>';
		$edited = edited_nodes( $page->ID, $data, $main, array( $topic['lead'] => 'Updated print details', 'Flex & panaflex printing' => 'Updated printing' ) );
		check_search( $edited['Service']['name'] === 'Updated printing in Lahore' && $edited['Service']['description'] === 'Updated print details', 'Service edits missing' );
	}
}
$count = 0;
foreach ( stateart_areas() as $slug => $area ) {
	$page = add_page( "areas/$slug" );
	$data = stateart_schema( array( 'type' => 'area', 'area' => $area, 'title' => $area['seo_title'], 'desc' => $area['desc'], 'url' => get_permalink( $page ), 'image' => '' ) );
	$nodes = search_nodes( $data );
	check_search( $nodes['WebPage']['hasPart']['@id'] === $nodes['FAQPage']['@id'], 'Disconnected area FAQ' );
	foreach ( $area['faq'] as $i => $qa ) {
		$entry = $nodes['FAQPage']['mainEntity'][ $i ];
		check_search( $qa[0] === $entry['name'] && $qa[1] === $entry['acceptedAnswer']['text'], 'Area answer mismatch' );
		$count++;
	}
	$main = '<main><section class="faq">' . stateart_faq_html( $area['faq'] ) . '<details class="jr-urdu"><summary>اردو</summary><p>Translation</p></details></section></main>';
	$edited = edited_nodes( $page->ID, $data, $main, array( $area['faq'][0][1] => 'Updated answer ' . $slug ) );
	$faq = $edited['FAQPage']['mainEntity'];
	check_search( count( $faq ) === count( $area['faq'] ) && $faq[0]['name'] === $area['faq'][0][0], 'Translation or icon in FAQ' );
	check_search( $faq[0]['acceptedAnswer']['text'] === 'Updated answer ' . $slug, 'Stale area FAQ' );
}
$tools = stateart_agent_tools();
$slugs = $tools[1]['inputSchema']['properties']->service['enum'];
$text = stateart_llms_txt();
check_search( count( $slugs ) === count( stateart_topics() ) + count( stateart_services() ), 'Service list length' );
foreach ( $slugs as $slug ) {
	list( $answer, $error ) = stateart_agent_call( 'get_service', array( 'service' => $slug ) );
	check_search( ! $error && str_contains( $answer, "/services/$slug/" ) && str_contains( $text, "/services/$slug/" ), "Missing $slug link" );
}
check_search( str_contains( $text, 'Updated print details' ) && str_contains( $text, '/areas/' ), 'LLM index missing changes' );
$answers = stateart_agent_faqs( 'Gulberg' );
check_search( str_contains( $answers, 'Updated answer gulberg' ) && str_contains( $answers, 'Source: https://example.test/areas/gulberg/' ), 'Unattributed FAQ or stale answer' );
stateart_page( 'services/flex-printing' )->post_password = 'protected';
stateart_page( 'services/printing' )->post_status = 'draft';
check_search( stateart_agent_call( 'get_service', array( 'service' => 'flex-printing' ) )[1], 'Protected page accessible' );
check_search( ! str_contains( stateart_llms_txt(), '/services/printing/' ), 'Unpublished service listed' );
echo 'PASS ' . count( $slugs ) . " service links, $count area FAQs, schema, edited sources and publication guards.\n";
