<?php
/** Run from this theme's root with php tests/section-schema.test.php. */
define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
require dirname( __DIR__ ) . '/inc/section-schema.php';

function check( $ok, $what ) {
	if ( ! $ok ) {
		throw new RuntimeException( $what );
	}
}
function page( $graph, $main ) {
	return '<html><head><script type="application/ld+json">' . json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ) ) . '</script></head><body><main id="main">' . $main . '</main></body></html>';
}
function parts( $html ) {
	preg_match( '~<script[^>]*>(.*?)</script>~s', $html, $m );
	$data = json_decode( $m[1], true, 512, JSON_THROW_ON_ERROR );
	return $data['@graph'][0]['hasPart'] ?? array();
}
$url   = 'https://stateart.pk/x/';
$graph = array(
	array( '@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url ),
	array( '@type' => 'FAQPage', '@id' => $url . '#faq' ),
);
$urdu = trim( str_repeat( 'سائن بورڈ، ', 60 ) );
$main = '<section><h1>Page</h1></section>'
	. '<section id="cards"><h2>Our <span>work</span></h2><article><h3>KFC</h3><a href="https://stateart.pk/case-studies/kfc/">View</a></article><article><h3>Toppy</h3><a href="https://stateart.pk/case-studies/toppy/">View</a></article></section>'
	. '<section class="dark"><h2>Steps</h2><ol><li><h4>Brief</h4><p>Audience</p></li><li><strong>Plan</strong><br>Dates</li></ol><ol><li>Other</li></ol></section>'
	. '<section class="events" id="events"><h2>Events</h2><ul><li data-start="2027-01-07" data-end="2027-01-09"><h3>Expo &amp; Show</h3><p>Expo Centre Lahore</p><a href="https://pakexcel.com/node/1">Source</a></li></ul></section>'
	. '<section id="ur"><h2>اردو</h2><p>' . $urdu . '</p></section>'
	. '<section id="pics"><h2>Photos</h2><a data-lb="0" href="https://stateart.pk/a.webp"><img alt="Lit sign" src="s.webp"></a><script>bad()</script></section>'
	. '<section class="faq" id="faq"><h2>Questions</h2></section><section class="cta" id="contact"><h2>Go</h2></section>';
$got = parts( stateart_section_schema( page( $graph, $main ) ) );
check( array( '@id' => $url . '#faq' ) === $got[0], 'Questions linked' );
check( array_column( $got, 'name' ) === array( 'Our work', 'Steps', 'Events', 'اردو', 'Photos' ), 'One node per content section, in order' );
check( $url . '#cards' === $got[1]['@id'] && 'https://stateart.pk/case-studies/toppy/' === $got[1]['mainEntity']['itemListElement'][1]['url'], 'Cards are a list of links' );
check( array( 'Brief', 'Plan' ) === array_column( $got[2]['mainEntity']['itemListElement'], 'name' ) && 'Dates' === $got[2]['mainEntity']['itemListElement'][1]['description'], 'Steps' );
$entry = $got[3]['mainEntity']['itemListElement'][0];
check( array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Expo & Show', 'url' => 'https://pakexcel.com/node/1' ) === $entry, 'Weekly listings use plain names and source links' );
foreach ( array( '/' => 'Events', '/urdu/' => 'تقریبات' ) as $path => $title ) {
	$home    = 'https://stateart.pk' . $path;
	$listing = '<section class="events" id="events"><h2>' . $title . '</h2><ul>'
		. '<li data-start="2027-01-07" data-end="2027-01-09"><h3>Expo</h3><a href="https://pakexcel.com/node/1">Source</a></li>'
		. '<li data-start="2027-01-10" data-end="2027-01-10"><h3>Show</h3></li></ul></section>';
	$html    = stateart_section_schema( page( array( array( '@type' => 'WebPage', '@id' => $home . '#webpage', 'url' => $home ) ), $listing ) );
	$section = parts( $html )[0];
	check( false === strpos( $html, '"Event"' ) && false !== strpos( $html, $listing ), $path . ' keeps the visible listing without Event schema' );
	check( $title === $section['name'] && $home . '#events' === $section['@id'] && 2 === $section['mainEntity']['numberOfItems'], $path . ' keeps the section and list' );
	check( array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Show' ) === $section['mainEntity']['itemListElement'][1], $path . ' keeps entries without a source URL' );
}
check( mb_check_encoding( $got[4]['description'], 'UTF-8' ) && '…' === mb_substr( $got[4]['description'], -1 ) && mb_strlen( $got[4]['description'] ) <= STATEART_SECTION_TEXT + 1, 'Long Urdu text cut cleanly' );
check( 'Lit sign' === $got[5]['image'][0]['caption'] && ! isset( $got[5]['description'] ), 'Photos, no script text' );
foreach ( array( '<html><main></main></html>', page( array( array( '@type' => 'WebApplication' ) ), $main ), page( $graph, '' ), '<script type="application/ld+json">{bad</script><main><section><h2>A</h2></section></main>' ) as $plain ) {
	check( array() === array_filter( array( stateart_section_schema( $plain ) !== $plain && false !== strpos( stateart_section_schema( $plain ), 'WebPageElement' ) ) ), 'Nothing to describe' );
}
echo "PASS section schema.\n";
