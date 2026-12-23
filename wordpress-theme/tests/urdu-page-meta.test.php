<?php
/** Run with php -d extension=mbstring tests/urdu-page-meta.test.php. No database or network required. */
require dirname( __DIR__ ) . '/inc/localize.php';
function page_meta_check( $ok, $message ) {
	if ( ! $ok ) {
		throw new RuntimeException( $message );
	}
}
function page_meta_sample( $title, $desc, $heading, $lead ) {
	$graph = json_encode( array( '@graph' => array(
		array( '@type' => 'WebPage', 'name' => $title, 'description' => $desc ),
		array( '@type' => 'CreativeWork', 'name' => 'Acme: English headline', 'description' => $desc ),
		array( '@type' => 'WebSite', 'name' => 'اسٹیٹ آرٹ' ),
	) ) );
	return "<title>$title</title><meta name=\"description\" content=\"$desc\"><meta property=\"og:title\" content=\"$title\">"
		. "<script type=\"application/ld+json\">$graph</script><main><h1>$heading</h1><p class=\"cs-lead rv\">$lead</p></main>";
}
function page_meta_read( $html ) {
	preg_match( '~<title>(.*?)</title>.*?name="description" content="([^"]*)".*?<script[^>]*>(.*?)</script>~s', $html, $m );
	page_meta_check( mb_check_encoding( $html, 'UTF-8' ), 'Broken Urdu letters' );
	return array( html_entity_decode( $m[1] ), html_entity_decode( $m[2] ), json_decode( $m[3], true )['@graph'] );
}

// A case study names the client, the work and Lahore in Urdu, in the head and in structured data.
$html = page_meta_sample( 'Acme: Shop sign | Stateart', 'Acme: events &amp; stages by Stateart, Lahore. English lead کا.', '<span class="k">ایکمی،</span> دکان کا بورڈ۔', 'پہلا جملہ۔' );
list( $title, $desc, $graph ) = page_meta_read( stateart_ur_head( $html, '/case-studies/acme/' ) );
page_meta_check( 'ایکمی: دکان کا بورڈ | اسٹیٹ آرٹ' === $title, 'Case title' );
page_meta_check( 'ایکمی: تقریبات اور اسٹیج، اسٹیٹ آرٹ لاہور۔ پہلا جملہ۔' === $desc, 'Case description' );
page_meta_check( $title === $graph[0]['name'] && 'ایکمی: دکان کا بورڈ' === $graph[1]['name'], 'Case structured data names' );
page_meta_check( 'اسٹیٹ آرٹ' === $graph[2]['name'], 'Other structured data changed' );

// Long headings give way to the client and the type of work.
$html = page_meta_sample( 'Acme | Stateart', 'Acme: branding by Stateart, Lahore. Lead.', '<span class="k">Acme</span> ' . str_repeat( 'لمبی سرخی ', 8 ), str_repeat( 'یہ ایک پورا جملہ ہے۔ ', 20 ) );
list( $title, $desc ) = page_meta_read( stateart_ur_head( $html, '/case-studies/acme/' ) );
page_meta_check( 'Acme: برانڈنگ | اسٹیٹ آرٹ' === $title, 'Long case title' );
page_meta_check( mb_strlen( $desc ) <= 160 && str_ends_with( $desc, 'ہے۔' ), 'Long case description should end with a sentence' );

// Without a recognised description the Urdu heading and lead still appear.
$html = page_meta_sample( 'Acme | Stateart', 'Custom text.', 'ایکمی کا بورڈ', 'اردو تعارف۔' );
list( $title, $desc ) = page_meta_read( stateart_ur_head( $html, '/case-studies/acme/' ) );
page_meta_check( 'ایکمی کا بورڈ | اسٹیٹ آرٹ' === $title && 'اردو تعارف۔' === $desc, 'Case fallback' );

// Article titles use a dash that WordPress writes as an HTML code.
$plain = stateart_plain_title( 'Shop &amp; Sign Guide &#8211; Stateart' );
page_meta_check( 'Shop & Sign Guide – Stateart' === $plain, 'HTML code in page name' );
$html = str_replace( '<title>' . $plain, '<title>Shop &amp; Sign Guide &#8211; Stateart', page_meta_sample( $plain, 'اردو تفصیل۔', 'دکان کے بورڈ کی رہنمائی', 'تعارف' ) );
list( $title, , $graph ) = page_meta_read( stateart_ur_head( $html, '/shop-guide/' ) );
page_meta_check( 'دکان کے بورڈ کی رہنمائی | اسٹیٹ آرٹ' === $title && $title === $graph[0]['name'], 'Urdu article page name' );

page_meta_check( 'One short line.' === stateart_snippet_cut( 'One short line.' ), 'Short text changed' );
$words = stateart_snippet_cut( str_repeat( 'word ', 60 ) );
page_meta_check( str_ends_with( $words, 'word…' ) && mb_strlen( $words ) <= 158, 'Word boundary' );
page_meta_check( mb_check_encoding( stateart_snippet_cut( str_repeat( 'لفظ، ', 60 ) ), 'UTF-8' ), 'Urdu comma cut' );

$areas = json_decode( file_get_contents( dirname( __DIR__ ) . '/assets/data/areas.json' ), true, 512, JSON_THROW_ON_ERROR );
$seen  = array();
foreach ( $areas as $slug => $area ) {
	foreach ( array( 65 => $area['seo_title'], 166 => $area['desc'] ) as $limit => $english ) {
		$urdu = stateart_ur_text( $english );
		page_meta_check( stateart_mostly_urdu( $urdu ) && str_contains( $urdu, 'لاہور' ), "$slug needs Urdu search text" );
		page_meta_check( mb_strlen( $urdu ) <= $limit && ! isset( $seen[ $urdu ] ), "$slug Urdu search text is long or repeated" );
		$seen[ $urdu ] = true;
	}
}
echo 'PASS: Urdu case studies, ' . count( $areas ) . " areas, structured data, sentence cuts and fallbacks\n";
