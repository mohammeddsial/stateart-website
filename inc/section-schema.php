<?php
/**
 * schema.org data for the sections of every page, read from the finished HTML.
 *
 * The sections shown to visitors are the source, so a new section, an edit in the page editor
 * and the Urdu translation all reach search engines and AI agents without a second copy of the text.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const STATEART_SECTION_TEXT   = 260;
const STATEART_SECTION_PHOTOS = 8;

/** Visible text of a node: no icons, buttons or scripts, and labels end with a colon. */
function stateart_section_text( DOMXPath $x, DOMNode $node, $skip_headings = false, $head = null ) {
	$out  = array();
	$skip = 'ancestor::*[@aria-hidden="true" or self::script or self::style or self::button[not(ancestor::ol)]]';
	$skip = $skip_headings ? $skip . ' or ancestor::h1 or ancestor::h2' : $skip;
	foreach ( $x->query( ".//text()[not($skip)]", $node ) as $t ) {
		$text = trim( preg_replace( array( '/[↗→←↓↑]/u', '/\s+/u' ), array( '', ' ' ), $t->nodeValue ) );
		if ( '' === $text || ( $head && ( $t->parentNode->isSameNode( $head ) || $t->parentNode->parentNode->isSameNode( $head ) ) ) ) {
			continue;
		}
		$label = in_array( $t->parentNode->nodeName, array( 'strong', 'b', 'h3', 'dt' ), true ) && $skip_headings;
		$out[] = $label && ! preg_match( '/[\p{P}]$/u', $text ) ? $text . ':' : $text;
	}
	return preg_replace( '/\s+([.,;:!?،۔؟])/u', '$1', implode( ' ', $out ) );
}

/** The text up to a word boundary. */
function stateart_section_cut( $text ) {
	if ( mb_strlen( $text ) <= STATEART_SECTION_TEXT ) {
		return rtrim( $text, ' :' );
	}
	$cut = mb_substr( $text, 0, STATEART_SECTION_TEXT );
	$end = mb_strrpos( $cut, ' ' );
	return preg_replace( '/[\s,;:،]+$/u', '', false === $end ? $cut : mb_substr( $cut, 0, $end ) ) . '…';
}

/** Whether the element has this class. */
function stateart_section_is( DOMElement $el, $class ) {
	return in_array( $class, preg_split( '/\s+/', $el->getAttribute( 'class' ) ), true );
}

/** Events in the list, as printed by stateart_events_list(). Stateart is not named as organiser. */
function stateart_section_events( DOMXPath $x, DOMElement $section ) {
	$out = array();
	foreach ( $x->query( './/li[@data-start and @data-end]', $section ) as $li ) {
		$name = $x->query( './/h3', $li )->item( 0 );
		if ( ! $name ) {
			continue;
		}
		$place = $x->query( './/p', $li )->item( 0 );
		$link  = $x->query( './/a[@href]', $li )->item( 0 );
		$event = array(
			'@type'     => 'Event',
			'name'      => stateart_section_text( $x, $name ),
			'startDate' => $li->getAttribute( 'data-start' ),
			'endDate'   => $li->getAttribute( 'data-end' ),
			'location'  => array(
				'@type'   => 'Place',
				'name'    => $place ? stateart_section_text( $x, $place ) : 'Lahore',
				'address' => array( '@type' => 'PostalAddress', 'addressLocality' => 'Lahore', 'addressRegion' => 'Punjab', 'addressCountry' => 'PK' ),
			),
		);
		if ( $link ) {
			$event['url'] = $link->getAttribute( 'href' );
		}
		$out[] = $event;
	}
	return $out;
}

/** Linked cards (services, projects, areas, guides) or numbered steps as list items. */
function stateart_section_items( DOMXPath $x, DOMElement $section ) {
	$items = array();
	$seen  = array();
	// The dark section's articles hold figures and values, not cards.
	$cards = stateart_section_is( $section, 'dark' ) ? array() : $x->query( './/article | .//a[.//h2 or .//h3]', $section );
	foreach ( $cards as $card ) {
		$name = $x->query( './/h2 | .//h3', $card )->item( 0 );
		$link = 'a' === $card->nodeName ? $card : $x->query( './/a[@href]', $card )->item( 0 );
		$url  = $link ? $link->getAttribute( 'href' ) : '';
		if ( ! $name || ! preg_match( '#^https?://(?!.*\.(?:webp|jpe?g|png|avif)(?:\?|$))#i', $url ) || isset( $seen[ $url ] ) ) {
			continue;
		}
		$seen[ $url ] = true;
		$items[]      = array( '@type' => 'ListItem', 'position' => count( $items ) + 1, 'name' => stateart_section_text( $x, $name ), 'url' => $url );
	}
	if ( count( $items ) > 1 ) {
		return $items;
	}
	$items = array();
	foreach ( $x->query( '(.//ol)[1]/li', $section ) as $li ) {
		$label = $x->query( './/strong | .//b | .//h3 | .//h4', $li )->item( 0 );
		// Without a marked label, the first of several elements is the step's name.
		$label = $label ? $label : ( $x->query( './*[not(@aria-hidden="true")]', $li )->length > 1 ? $x->query( './*[not(@aria-hidden="true")]', $li )->item( 0 ) : null );
		$text  = stateart_section_text( $x, $li );
		$name  = $label ? stateart_section_text( $x, $label ) : $text;
		if ( '' === $name ) {
			continue;
		}
		$item = array( '@type' => 'ListItem', 'position' => count( $items ) + 1, 'name' => $name );
		if ( $label && 0 === strpos( $text, $name ) && trim( substr( $text, strlen( $name ) ) ) ) {
			$item['description'] = trim( substr( $text, strlen( $name ) ) );
		}
		$items[] = $item;
	}
	return count( $items ) > 1 ? $items : array();
}

/** Photos that open large in the section's gallery. */
function stateart_section_photos( DOMXPath $x, DOMElement $section ) {
	$out = array();
	foreach ( $x->query( './/a[@data-lb and @href][.//img]', $section ) as $a ) {
		$url = $a->getAttribute( 'href' );
		if ( ! preg_match( '#^https?://[^?]+\.(?:webp|jpe?g|png|avif)(?:\?|$)#i', $url ) ) {
			continue;
		}
		$photo = array( '@type' => 'ImageObject', 'contentUrl' => $url );
		$alt   = trim( $x->query( './/img', $a )->item( 0 )->getAttribute( 'alt' ) );
		if ( '' !== $alt ) {
			$photo['caption'] = $alt;
		}
		$out[] = $photo;
		if ( count( $out ) >= STATEART_SECTION_PHOTOS ) {
			break;
		}
	}
	return $out;
}

/** The page's graph with one node for each content section of its HTML. */
function stateart_section_graph( array $graph, $html ) {
	$at    = null;
	$types = array();
	foreach ( $graph as $i => $node ) {
		$types = array_merge( $types, (array) ( $node['@type'] ?? array() ) );
		if ( null === $at && preg_match( '~#webpage$~', $node['@id'] ?? '' ) && ! empty( $node['url'] ) ) {
			$at = $i;
		}
	}
	if ( null === $at || ! preg_match( '~<main\b[^>]*>.*</main>~is', $html, $main ) ) {
		return $graph;
	}
	$doc  = new DOMDocument();
	$prev = libxml_use_internal_errors( true );
	$doc->loadHTML( '<?xml encoding="utf-8"?>' . $main[0] );
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	$x     = new DOMXPath( $doc );
	$page  = $graph[ $at ]['url'];
	$parts = array();
	foreach ( $x->query( '//section[not(ancestor::section)]' ) as $section ) {
		// The page name, the questions and the contact button are already described elsewhere in the graph.
		if ( $x->query( './/h1', $section )->length || stateart_section_is( $section, 'faq' ) || stateart_section_is( $section, 'cta' ) ) {
			continue;
		}
		$head = $x->query( './/h2[not(ancestor::article or ancestor::a or a)] | .//h3[not(ancestor::article or ancestor::a or ancestor::li or ancestor::details or a)]', $section )->item( 0 );
		$name = $head ? stateart_section_text( $x, $head ) : '';
		$name = '' === $name ? trim( $section->getAttribute( 'aria-label' ) ) : $name;
		// A list without its own heading, such as /areas/, goes by the page name.
		if ( '' === $name && $x->query( './article', $section )->length && $x->query( '//h1' )->length ) {
			$name = stateart_section_text( $x, $x->query( '//h1' )->item( 0 ) );
		}
		if ( '' === $name ) {
			continue;
		}
		$part = array( '@type' => 'WebPageElement' );
		$id   = $section->getAttribute( 'id' );
		if ( '' !== $id ) {
			$part['@id'] = $page . '#' . $id;
		}
		$part['name'] = $name;
		$events       = stateart_section_is( $section, 'events' ) ? stateart_section_events( $x, $section ) : array();
		$items        = $events ? array() : stateart_section_items( $x, $section );
		foreach ( $events as $n => $event ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $n + 1, 'item' => $event );
		}
		// The case study index has its own complete list.
		if ( $items && ! ( in_array( 'ItemList', $types, true ) && stateart_section_is( $section, 'work' ) ) ) {
			$part['mainEntity'] = array( '@type' => 'ItemList', 'name' => $name, 'numberOfItems' => count( $items ), 'itemListElement' => $items );
		} else {
			$text = stateart_section_cut( stateart_section_text( $x, $section, true, $head ) );
			if ( '' !== $text ) {
				$part['description'] = $text;
			}
		}
		$photos = stateart_section_photos( $x, $section );
		if ( $photos ) {
			$part['image'] = $photos;
		}
		$parts[] = $part;
	}
	if ( $parts ) {
		$have = $graph[ $at ]['hasPart'] ?? array();
		$have = isset( $have['@id'] ) || isset( $have['@type'] ) ? array( $have ) : $have;
		if ( ! $have && ! preg_match( '~"FAQPage"~', (string) json_encode( $graph[ $at ]['@type'] ) ) && in_array( $page . '#faq', array_column( $graph, '@id' ), true ) ) {
			$have = array( array( '@id' => $page . '#faq' ) );
		}
		$graph[ $at ]['hasPart'] = array_merge( $have, $parts );
	}
	return $graph;
}

/** Add the sections to the page's structured data. Anything unexpected leaves the page as it was. */
function stateart_section_schema( $html ) {
	if ( ! class_exists( 'DOMDocument' ) || false === strpos( $html, 'application/ld+json' ) ) {
		return $html;
	}
	$done = false;
	$new  = preg_replace_callback(
		'~(<script\b[^>]*application/ld\+json[^>]*>)(.*?)(</script>)~is',
		static function ( $m ) use ( $html, &$done ) {
			$data = $done ? null : json_decode( $m[2], true );
			if ( empty( $data['@graph'] ) || ! is_array( $data['@graph'] ) ) {
				return $m[0];
			}
			$done           = true;
			$data['@graph'] = stateart_section_graph( $data['@graph'], $html );
			$json           = json_encode( $data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
			return $json ? $m[1] . $json . $m[3] : $m[0];
		},
		$html
	);
	return is_string( $new ) ? $new : $html;
}

// Before the Urdu (3) and page editor (5) buffers, so this one sees their finished output.
add_action(
	'template_redirect',
	static function () {
		if ( is_admin() || is_404() || is_feed() || is_search() || is_preview() || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) || stateart_seo_plugin() ) {
			return;
		}
		ob_start( 'stateart_section_schema' );
	},
	2
);
