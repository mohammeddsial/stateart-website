<?php
/** Public details for the press, separate from the Gulberg office. */
defined( 'ABSPATH' ) || exit;

function stateart_press_details() {
	return array(
		'title'   => 'State Art Printing Press | Open 24 Hours in Royal Park, Lahore',
		'desc'    => 'State Art Printing Press is open 24 hours a day, seven days a week at Office F14, City Tower, Royal Park, Lahore. Call 0331 4214942 for printing and pickup.',
		'url'     => home_url( '/printing-press/' ),
		'address' => 'Office F14, 1st Floor, City Tower, Royal Park',
		'map'     => 'https://www.google.com/maps/search/?api=1&query=State+Art+Printing+Press+Royal+Park+Lahore&query_place_id=ChIJAWRykGEbGTkRLDCxBd65yMM',
		'phone'   => '+923314214942',
		'display' => '0331 4214942',
		'image'   => stateart_asset( 'img/studies/metco-1.webp' ),
		'faq'     => array(
			array( 'Is the printing press open on Sundays and at night?', 'Yes. State Art Printing Press in Royal Park is open 24 hours a day, seven days a week. For pickup, call 0331 4214942 to confirm your order is ready.' ),
			array( 'Where is State Art Printing Press in Lahore?', 'The press office is F14 on the first floor of City Tower in Royal Park, Lahore. Call 0331 4214942 before bringing artwork or collecting an order.' ),
			array( 'What should I bring for a repeat print order?', 'Bring a previous copy and the latest artwork. Mark any changes to the text, paper, colour or finish so the press can compare the two versions.' ),
			array( 'How do I prepare a file for printing?', 'Send a PDF at the finished size with fonts embedded. Keep a copy of the editable file. Ask the press to confirm bleed, folds and trim marks for your particular job.' ),
			array( 'How do I check the price and collection time?', 'Call with the item, finished size, quantity, paper preference and deadline. Confirm the proof and ask when the order will be ready before arranging collection.' ),
		),
	);
}

function stateart_press_link() {
	return '<a class="u" href="' . esc_url( home_url( '/printing-press/' ) ) . '">State Art Printing Press · Royal Park, Lahore ↗</a>';
}

add_filter( 'pre_get_document_title', function ( $title ) {
	return is_page( 'printing-press' ) ? stateart_press_details()['title'] : $title;
}, 30 );

function stateart_press_graph( $graph, $p ) {
	$url = $p['url'];
	$ref = array( '@id' => $url . '#press' );
	foreach ( $graph as &$node ) {
		if ( 'WebPage' === $node['@type'] ) {
			$node['about']      = $ref;
			$node['mainEntity'] = $ref;
			$node['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
			$node['hasPart']    = array( '@id' => $url . '#faq' );
		}
	}
	unset( $node );
	$graph[] = array(
		'@type' => 'LocalBusiness', '@id' => $ref['@id'], 'name' => 'State Art Printing Press',
		'hasMap' => $p['map'],
		'openingHours' => 'Mo-Su 00:00-23:59',
		'url' => $url, 'telephone' => $p['phone'], 'description' => $p['desc'],
		'address' => array(
			'@type' => 'PostalAddress', 'streetAddress' => $p['address'],
			'addressLocality' => 'Lahore', 'addressRegion' => 'Punjab', 'addressCountry' => 'PK', 'postalCode' => '54000',
		),
	);
	$graph[] = array(
		'@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb',
		'itemListElement' => array(
			array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
			array( '@type' => 'ListItem', 'position' => 2, 'name' => 'State Art Printing Press', 'item' => $url ),
		),
	);
	$questions = array();
	foreach ( $p['faq'] as $pair ) {
		$questions[] = array( '@type' => 'Question', 'name' => $pair[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $pair[1] ) );
	}
	$graph[] = array( '@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => $questions );
	return $graph;
}
