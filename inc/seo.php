<?php
/**
 * Search and AI-answer visibility: titles, descriptions, canonical links, social cards,
 * schema.org data, sitemap entries for case studies, robots.txt and /llms.txt.
 * Settings: Appearance > Customize > Stateart homepage > 16. SEO and AI search.
 * If Yoast, Rank Math, AIOSEO or SEOPress is active, the head tags here step aside
 * (those plugins write their own); the sitemap, robots.txt and llms.txt parts stay.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** True when a full SEO plugin is active and owns the head tags. */
function stateart_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/** Service titles from the home page, plus the extra topics field. */
function stateart_seo_topics() {
	$out = array();
	$d   = stateart_defaults();
	for ( $k = 1; $k <= count( $d['services'] ); $k++ ) {
		$t = trim( (string) stateart_mod( "svc_{$k}_title" ) );
		if ( $t ) {
			$out[] = $t;
		}
	}
	return array_values( array_unique( array_merge( stateart_lines( stateart_mod( 'seo_topics' ) ), $out ) ) );
}

/** Text cut to a length at a word boundary. */
function stateart_seo_cut( $text, $len = 158 ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );
	if ( mb_strlen( $text ) <= $len ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $len - 1 );
	$cut = preg_replace( '/\s+\S*$/u', '', $cut );
	return rtrim( $cut, ' ,;:-' ) . '…';
}

/** Page-specific summaries shared by metadata and visible introductory text. */
function stateart_page_summary( $page ) {
	$summaries = array(
		'about' => 'Meet the team at Stateart, a Lahore advertising and media agency. See how our designers, printers and installers turn campaign plans into finished work.',
		'contact' => 'Contact Stateart in Lahore for printing, signage and advertising. Share your project size, quantity, location and deadline to request a quote.',
		'how-we-work' => 'Tell us who you want to reach and when. We plan the media, develop the ads and check each placement against the plan you approve.',
		'services' => 'Explore Stateart services in Lahore. Book billboard space and digital screen airtime, produce a TV commercial or plan a brand activation.',
		'case-studies' => 'Explore Stateart print, signage, branding and event projects. Design concepts are labelled separately from completed client work.',
		'reviews' => 'Worked with Stateart in Lahore? Tell us what went well and what we could improve in a public review on Clutch or Trustpilot.',
		'terms' => 'Terms for using the Stateart website: quotes and prices, project images, copyright, the details you send us and how to contact our Lahore office.',
		'quotation-terms' => 'Check how to approve a Stateart quotation, confirm artwork, pay the advance and agree on delivery dates and transport charges.',
	);
	return $summaries[ $page ] ?? '';
}

/** Title, description, address and image of the page on this request. */
require_once __DIR__ . '/printing-press.php';
require_once __DIR__ . '/snippets.php';

function stateart_seo_page() {
	if ( is_page( 'printing-press' ) ) {
		return array_merge( array( 'type' => 'press' ), stateart_press_details() );
	}
	$home = home_url( '/' );
	$img  = stateart_mod( 'seo_image' );
	$desc = stateart_mod( 'seo_description' );
	$journal = stateart_journal_seo_page();
	if ( $journal ) {
		return $journal;
	}
	if ( get_query_var( 'sa_cases' ) ) {
		return array(
			'type'  => 'cases',
			'title' => wp_get_document_title(),
			'desc'  => stateart_page_summary( 'case-studies' ),
			'url'   => stateart_cases_url(),
			'image' => $img,
		);
	}
	if ( stateart_is_services_list() ) {
		return array(
			'type'  => 'services',
			'title' => wp_get_document_title(),
			'desc'  => stateart_page_summary( 'services' ),
			'url'   => stateart_services_url(),
			'image' => $img,
		);
	}
	$sv = stateart_current_service();
	if ( $sv ) {
		return array(
			'type'    => 'service',
			'service' => $sv,
			'title'   => wp_get_document_title(),
			'desc'    => stateart_seo_cut( $sv['desc'], 165 ),
			'url'     => $sv['url'],
			'image'   => ! empty( $sv['cover'] ) ? $sv['cover'] : $img,
		);
	}
	$c = function_exists( 'stateart_current_case' ) ? stateart_current_case() : null;
	if ( $c ) {
		$text = $c['lead'] ? $c['lead'] : ( $c['intro'] ? $c['intro'] : $c['headline'] );
		return array(
			'type'  => 'case',
			'case'  => $c,
			'title' => wp_get_document_title(),
			'desc'  => stateart_snippet_cut( wp_strip_all_tags( $c['name'] . ': ' . lcfirst( (string) ( $c['label'] ? $c['label'] : $c['headline'] ) ) . ' by Stateart, Lahore. ' . $text ) ),
			'url'   => $c['url'],
			'image' => $c['cover'] ? $c['cover'] : ( $c['image'] ? $c['image'] : $img ),
		);
	}
	if ( is_front_page() ) {
		return array(
			'type'  => 'home',
			'title' => wp_get_document_title(),
			'desc'  => stateart_seo_cut( $desc ),
			'url'   => $home,
			'image' => $img,
		);
	}
	if ( is_page( 'faq' ) ) {
		return array(
			'type'  => 'faq',
			'crumb' => 'FAQ',
			'title' => wp_get_document_title(),
			'desc'  => 'Compare printing and 3D sign board costs in Lahore, plan billboard campaigns, and find out what to send for a custom packaging or exhibition stall quote.',
			'url'   => get_permalink(),
			'image' => $img,
		);
	}
	if ( is_singular() ) {
		$p = get_queried_object();
		$topic = ! $p->post_password ? stateart_topic() : null;
		if ( ! empty( $topic['share_cover'] ) && ! empty( $topic['cover'] ) ) {
			$img = stateart_asset( 'img/studies/' . $topic['cover'] . '.webp' );
		}
		// Service templates can supply all page copy without a saved WordPress excerpt.
		$summary = $topic['seo_description'] ?? stateart_page_summary( $p->post_name );
		return array(
			'type'  => 'page',
			'topic' => $topic,
			'slug'  => $p->post_name,
			'crumb' => $p->post_title,
			'title' => wp_get_document_title(),
			'desc'  => stateart_seo_cut( has_excerpt( $p ) ? get_the_excerpt( $p ) : ( $summary ? $summary : ( trim( wp_strip_all_tags( $p->post_content ) ) ? $p->post_content : $desc ) ) ),
			'url'   => get_permalink( $p ),
			'image' => has_post_thumbnail( $p ) ? get_the_post_thumbnail_url( $p, 'large' ) : $img,
		);
	}
	return array(
		'type'  => 'other',
		'title' => wp_get_document_title(),
		'desc'  => stateart_seo_cut( $desc ),
		'url'   => '',
		'image' => $img,
	);
}

/* Home page title from the Customizer. */
add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( is_page( 'faq' ) && ! stateart_seo_plugin() ) {
			return 'Printing, Signage and Advertising FAQs in Lahore | Stateart';
		}
		if ( stateart_seo_plugin() ) {
			return $title;
		}
		if ( ! $title && is_page( 'about' ) ) {
			return 'About Stateart | Advertising & Media Agency in Lahore';
		}
		if ( ! $title && is_page( 'how-we-work' ) ) {
			return 'How We Plan and Launch Campaigns | Stateart';
		}
		/* Plain pages (About, Contact, How we work, FAQ): add what and where. */
		if ( ! is_front_page() && is_page() && ! $title ) {
			$t    = single_post_title( '', false );
			$focus = is_page( 'about' ) ? __( 'Advertising & Media Agency in Lahore', 'stateart' ) : __( 'Print & Signage in Lahore', 'stateart' );
			$tail = ' | ' . $focus . ' | ' . get_bloginfo( 'name' );
			if ( $t && false === mb_stripos( $t, 'Lahore' ) && mb_strlen( $t . $tail ) <= 65 ) {
				return $t . $tail;
			}
			return $title;
		}
		if ( ! is_front_page() ) {
			return $title;
		}
		$t = trim( (string) stateart_mod( 'seo_title' ) );
		return $t ? $t : $title;
	},
	20
);

/* Description, canonical, social cards and schema.org data in <head>. */
add_action(
	'wp_head',
	function () {
		if ( stateart_seo_plugin() ) {
			return;
		}
		$p = stateart_seo_page();
		$p['title'] = stateart_plain_title( $p['title'] );
		$p['service_types'] = stateart_page_types( $p );
		if ( ! empty( $p['service_types']['meta'] ) ) {
			$p['desc'] = $p['service_types']['meta'];
		}
		if ( $p['desc'] ) {
			echo '<meta name="description" content="' . esc_attr( $p['desc'] ) . '">' . "\n";
		}
		/* WordPress writes the canonical link on normal pages; case pages need their own. */
		if ( in_array( $p['type'], array( 'cases', 'case', 'services', 'service', 'blog' ), true ) && ! is_singular() ) {
			echo '<link rel="canonical" href="' . esc_url( $p['url'] ) . '">' . "\n";
		}
		$og = array(
			'og:type'        => in_array( $p['type'], array( 'case', 'post' ), true ) ? 'article' : 'website',
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:locale'      => 'urdu' === $p['type'] ? 'ur_PK' : str_replace( '-', '_', get_bloginfo( 'language' ) ),
			'og:title'       => $p['title'],
			'og:description' => $p['desc'],
			'og:url'         => $p['url'],
			'og:image'       => $p['image'],
		);
		foreach ( $og as $k => $v ) {
			if ( $v ) {
				echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
			}
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( $p['title'] ) . '">' . "\n";
		if ( $p['desc'] ) {
			echo '<meta name="twitter:description" content="' . esc_attr( $p['desc'] ) . '">' . "\n";
		}
		if ( $p['image'] ) {
			echo '<meta name="twitter:image" content="' . esc_url( $p['image'] ) . '">' . "\n";
		}
		echo '<script type="application/ld+json">' . wp_json_encode( stateart_schema( $p ), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	},
	3
);

/** schema.org graph: the business, the website, and this page. */
function stateart_schema( $p ) {
	$home  = home_url( '/' );
	$org   = $home . '#organization';
	$topic = $p['topic'] ?? null;
	$name  = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Stateart';
	$lines = stateart_lines( stateart_mod( 'office' ) );
	$city  = trim( (string) stateart_mod( 'seo_city' ) );

	$business = array(
		'@type'       => array( 'LocalBusiness', 'Organization' ),
		'@id'         => $org,
		'name'        => $name,
		'url'         => $home,
		'logo'        => array(
			'@type' => 'ImageObject',
			'url'   => stateart_asset( 'img/stateart-site-icon-512.png' ),
		),
		'image'       => stateart_mod( 'seo_image' ),
		'description' => stateart_mod( 'seo_description' ),
		'slogan'      => stateart_mod( 'footer_copy' ),
		'email'       => stateart_mod( 'email' ),
		'areaServed'  => array(
			array( '@type' => 'City', 'name' => $city ? $city : 'Lahore' ),
			array( '@type' => 'Country', 'name' => 'Pakistan' ),
		),
		'knowsAbout'  => stateart_seo_topics(),
	);
	$alt = trim( (string) stateart_mod( 'seo_alt_name' ) );
	if ( $alt ) {
		$business['alternateName'] = $alt;
	}
	if ( $lines ) {
		$business['address'] = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => preg_replace( '/,\s*' . preg_quote( $city ? $city : 'Lahore', '/' ) . '\s*$/i', '', implode( ', ', $lines ) ),
			'addressLocality' => $city ? $city : 'Lahore',
			'addressRegion'   => 'Punjab',
			'addressCountry'  => 'PK',
		);
		if ( 'Lahore' === $business['address']['addressLocality'] ) {
			$street = preg_replace( '/،\s*لاہور$/u', '', $business['address']['streetAddress'] );
			$business['address']['streetAddress'] = $street;
			if ( preg_match( '/(?:Main Canal Road, Gulberg-II|مین کینال روڈ، گلبرگ ۲)$/iu', $street ) ) {
				$business['address']['postalCode'] = '54660';
			}
		}
	}
	$phone = trim( (string) stateart_mod( 'seo_phone' ) );
	if ( $phone ) {
		$business['telephone']    = $phone;
		$business['contactPoint'] = array(
			'@type'             => 'ContactPoint',
			'contactType'       => 'sales',
			'telephone'         => $phone,
			'email'             => stateart_mod( 'email' ),
			'areaServed'        => 'PK',
			'availableLanguage' => array( 'en', 'ur' ),
		);
	}
	$hours = trim( (string) stateart_mod( 'seo_hours' ) );
	if ( $hours ) {
		$business['openingHours'] = $hours;
	}
	$founded = trim( (string) stateart_mod( 'seo_founded' ) );
	if ( $founded ) {
		$business['foundingDate'] = $founded;
	}
	$same = array_values( array_filter( array_map( 'esc_url_raw', stateart_lines( stateart_mod( 'seo_social' ) ) ) ) );
	if ( $same ) {
		$business['sameAs'] = $same;
	}

	$business['hasOfferCatalog'] = array(
		'@type'           => 'OfferCatalog',
		'name'            => __( 'Services', 'stateart' ),
		'itemListElement' => array_values(
			array_map(
				function ( $sv ) {
					return array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => $sv['name'], 'url' => $sv['url'] ) );
				},
				stateart_agent_services( false )
			)
		),
	);

	$graph = array(
		$business,
		array(
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'url'        => $home,
			'name'       => $name,
			'publisher'  => array( '@id' => $org ),
			'inLanguage' => get_bloginfo( 'language' ),
		),
	);

	if ( $p['url'] ) {
		$page = array(
			'@type'       => 'case' === $p['type'] ? 'WebPage' : ( 'cases' === $p['type'] ? 'CollectionPage' : 'WebPage' ),
			'@id'         => $p['url'] . '#webpage',
			'url'         => $p['url'],
			'name'        => $p['title'],
			'description' => $p['desc'],
			'isPartOf'    => array( '@id' => $home . '#website' ),
			'about'       => array( '@id' => $org ),
			'inLanguage'  => 'urdu' === $p['type'] ? 'ur' : get_bloginfo( 'language' ),
		);
		if ( $p['image'] ) {
			$page['primaryImageOfPage'] = array( '@type' => 'ImageObject', 'url' => $p['image'] );
		}
		if ( $topic || in_array( $p['type'], array( 'service', 'area' ), true ) ) {
			$page['mainEntity'] = array( '@id' => $p['url'] . '#service' );
		}
		if ( ! empty( $topic['breadcrumb_label'] ) ) {
			$page['breadcrumb'] = array( '@id' => $p['url'] . '#breadcrumb' );
		}
		if ( ! empty( $topic['faq'] ) || ( 'area' === $p['type'] && ! empty( $p['area']['faq'] ) ) ) {
			$page['hasPart'] = array( '@id' => $p['url'] . '#faq' );
		}
		$kinds = array( 'about' => 'AboutPage', 'contact' => 'ContactPage' );
		if ( isset( $kinds[ $p['slug'] ?? '' ] ) ) {
			$page['@type']      = array( 'WebPage', $kinds[ $p['slug'] ] );
			$page['mainEntity'] = array( '@id' => $org );
		}
		if ( 'faq' === $p['type'] ) {
			$page['@type'] = 'FAQPage';
			$page['mainEntity'] = array();
			foreach ( stateart_faq_groups() as $slug => $group ) {
				foreach ( $group['faq'] as $qa ) {
					if ( ! empty( $qa[0] ) && ! empty( $qa[1] ) ) {
						$page['mainEntity'][] = array(
							'@type' => 'Question', 'name' => $qa[0],
							'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $qa[1] ),
						);
					}
				}
			}
		}
		$graph[] = $page;
	}

	if ( in_array( $p['type'], array( 'cases', 'case' ), true ) ) {
		$crumbs = array(
			array( 'Home', $home ),
			array( __( 'Case studies', 'stateart' ), stateart_cases_url() ),
		);
		if ( 'case' === $p['type'] ) {
			$crumbs[] = array( $p['case']['name'], $p['url'] );
		}
		$items = array();
		foreach ( $crumbs as $i => $cr ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $cr[0], 'item' => $cr[1] );
		}
		$graph[] = array( '@type' => 'BreadcrumbList', '@id' => $p['url'] . '#breadcrumb', 'itemListElement' => $items );
	}

	if ( ! empty( $topic['breadcrumb_label'] ) || in_array( $p['type'], array( 'services', 'service' ), true ) ) {
		$items = array(
			array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home ),
			array( '@type' => 'ListItem', 'position' => 2, 'name' => __( 'Services', 'stateart' ), 'item' => stateart_services_url() ),
		);
		if ( 'service' === $p['type'] ) {
			$items[] = array( '@type' => 'ListItem', 'position' => 3, 'name' => $p['service']['name'], 'item' => $p['url'] );
		} elseif ( ! empty( $topic['breadcrumb_label'] ) ) {
			$items[] = array( '@type' => 'ListItem', 'position' => 3, 'name' => $topic['breadcrumb_label'], 'item' => $p['url'] );
		}
		$graph[] = array( '@type' => 'BreadcrumbList', '@id' => $p['url'] . '#breadcrumb', 'itemListElement' => $items );
	}

	if ( ! empty( $p['crumb'] ) && empty( $topic['breadcrumb_label'] ) ) {
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $p['url'] . '#breadcrumb',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => $p['crumb'], 'item' => $p['url'] ),
			),
		);
	}

	if ( 'service' === $p['type'] ) {
		$sv      = $p['service'];
		$graph[] = array(
			'@type'       => 'Service',
			'@id'         => $p['url'] . '#service',
			'name'        => $sv['name'],
			'serviceType' => $sv['name'],
			'description' => $sv['desc'],
			'url'         => $p['url'],
			'provider'    => array( '@id' => $org ),
			'areaServed'  => array( '@type' => 'City', 'name' => $city ? $city : 'Lahore' ),
			'hasOfferCatalog' => array(
				'@type'           => 'OfferCatalog',
				'name'            => $sv['name'],
				'itemListElement' => array_map(
					function ( $it ) {
						return array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => $it ) );
					},
					$sv['items']
				),
			),
		);
	}

	// Topic pages share a template, but the H1 and lead identify a distinct service.
	if ( $topic && $p['url'] ) {
		$graph[] = array(
			'@type'            => 'Service',
			'@id'              => $p['url'] . '#service',
			'name'             => $topic['title'],
			'serviceType'      => preg_replace( '/ in Lahore$/', '', $topic['title'] ),
			'description'      => $topic['lead'],
			'url'              => $p['url'],
			'provider'         => array( '@id' => $org ),
			'areaServed'       => array( '@type' => 'City', 'name' => 'Lahore' ),
			'mainEntityOfPage' => array( '@id' => $p['url'] . '#webpage' ),
		);
	}

	$faq = $topic['faq'] ?? array();
	if ( 'service' === $p['type'] ) {
		$faq = $p['service']['faq'];
	} elseif ( 'area' === $p['type'] ) {
		$faq = $p['area']['faq'] ?? array();
	} elseif ( 'home' === $p['type'] ) {
		$faq = stateart_home_faq();
	}
	$faq = array_values( array_filter( $faq, function ( $qa ) { return ! empty( $qa[0] ) && ! empty( $qa[1] ); } ) );
	if ( $faq ) {
		$graph[] = array(
			'@type'      => 'FAQPage',
			'@id'        => $p['url'] . '#faq',
			'mainEntity' => array_map(
				function ( $qa ) {
					return array( '@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $qa[1] ) );
				},
				$faq
			),
		);
	}

	if ( 'case' === $p['type'] ) {
		$c    = $p['case'];
		$work = array(
			'@type'       => 'CreativeWork',
			'@id'         => $p['url'] . '#work',
			'name'        => $c['name'] . ': ' . rtrim( $c['headline'], '.' ),
			'description' => $p['desc'],
			'url'         => $p['url'],
			'creator'     => array( '@id' => $org ),
			'genre'       => $c['kind'],
			'keywords'    => implode( ', ', (array) $c['tags'] ),
		);
		if ( $p['image'] ) {
			$work['image'] = $p['image'];
		}
		$graph[] = $work;
	}

	if ( 'cases' === $p['type'] ) {
		$items = array();
		$i     = 1;
		foreach ( stateart_cases() as $c ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $i++, 'url' => $c['url'], 'name' => $c['name'] );
		}
		$graph[] = array( '@type' => 'ItemList', 'name' => __( 'Case studies', 'stateart' ), 'itemListElement' => $items );
	}

	$graph = array_merge( $graph, stateart_journal_schema( $p ) );

	if ( 'service' === $p['type'] && 'outdoor-advertising' === $p['service']['slug'] ) {
		$graph = stateart_outdoor_graph( $graph, $p );
	}
	if ( 'service' === $p['type'] && 'trophies' === $p['service']['slug'] ) {
		$graph = stateart_trophy_graph( $graph, $p );
	} elseif ( 'service' === $p['type'] && ! empty( $p['service']['guide']['cover'] ) ) {
		$graph = stateart_guide_graph( $graph, $p );
	}
	if ( 'press' === $p['type'] ) {
		$graph = stateart_press_graph( $graph, $p );
	}
	$graph = stateart_service_type_graph( $graph, $p );
	return array( '@context' => 'https://schema.org', '@graph' => $graph );
}

/** Date given to case studies first seen by this code: their text and photos were last revised then. */
define( 'STATEART_CASES_SINCE', '2026-12-17T00:00:00+00:00' );

/**
 * Last change of each case study, by slug. Most case studies live in theme files and have no
 * date of their own, so a fingerprint of each one is kept and its date moves when the content does.
 */
function stateart_case_dates() {
	static $dates = null;
	if ( null !== $dates ) {
		return $dates;
	}
	$old   = get_option( 'stateart_case_dates', array() );
	$old   = is_array( $old ) ? $old : array();
	$known = array();
	foreach ( stateart_cases() as $slug => $c ) {
		$mark = md5( (string) wp_json_encode( $c ) );
		if ( isset( $old[ $slug ] ) && $old[ $slug ][0] === $mark ) {
			$known[ $slug ] = $old[ $slug ];
		} else {
			$known[ $slug ] = array( $mark, $old ? gmdate( 'c' ) : STATEART_CASES_SINCE );
		}
	}
	if ( $known !== $old ) {
		update_option( 'stateart_case_dates', $known, false );
	}
	$dates = array_map(
		function ( $row ) {
			return $row[1];
		},
		$known
	);
	return $dates;
}

/** Last change of any case study. */
function stateart_cases_latest() {
	$dates = stateart_case_dates();
	return $dates ? max( $dates ) : STATEART_CASES_SINCE;
}

// A missing WordPress GMT timestamp can render as -0001-11-30. Leave the
// optional date out when there is no reliable modification time.
function stateart_sitemap_valid_date( $entry ) {
	if ( isset( $entry['lastmod'] ) && ! preg_match( '/^[1-9][0-9]{3}-/', $entry['lastmod'] ) ) {
		unset( $entry['lastmod'] );
	}
	return $entry;
}
add_filter( 'wp_sitemaps_posts_entry', 'stateart_sitemap_valid_date' );

/* The sitemap index also says when each part last changed. */
add_filter(
	'wp_sitemaps_index_entry',
	function ( $entry, $type, $subtype ) {
		if ( 'casestudies' === $type ) {
			return $entry + array( 'lastmod' => stateart_cases_latest() );
		}
		$latest = 'post' === $type ? get_posts( array( 'post_type' => $subtype, 'numberposts' => 1, 'orderby' => 'modified', 'order' => 'DESC' ) ) : array();
		return $latest ? stateart_sitemap_valid_date( $entry + array( 'lastmod' => get_post_modified_time( 'c', true, $latest[0] ) ) ) : $entry;
	},
	10,
	3
);

/* Case study pages in wp-sitemap.xml. */
add_action(
	'init',
	function () {
		if ( ! function_exists( 'wp_register_sitemap_provider' ) || ! class_exists( 'WP_Sitemaps_Provider' ) || ! get_option( 'permalink_structure' ) ) {
			return;
		}
		if ( ! class_exists( 'Stateart_Sitemap_Cases' ) ) {
			/** Sitemap entries for /case-studies/ and each case study. */
			class Stateart_Sitemap_Cases extends WP_Sitemaps_Provider {
				public function __construct() {
					$this->name        = 'stateart';
					$this->object_type = 'casestudies';
				}
				public function get_url_list( $page_num, $object_subtype = '' ) {
					$urls = array();
					if ( ! stateart_services_page() ) { // Real pages are already in the WordPress pages sitemap.
						$urls[] = array( 'loc' => stateart_services_url() );
						foreach ( stateart_services() as $sv ) {
							$urls[] = array( 'loc' => $sv['url'] );
						}
					}
					if ( file_exists( get_template_directory() . '/inc/calculator.php' ) ) {
						$urls[] = array( 'loc' => home_url( '/estimator/' ) );
					}
					$urls[] = array( 'loc' => stateart_cases_url(), 'lastmod' => stateart_cases_latest() );
					$dates = stateart_case_dates();
					foreach ( stateart_cases() as $slug => $c ) {
						$urls[] = array( 'loc' => $c['url'], 'lastmod' => $dates[ $slug ] );
					}
					return $urls;
				}
				public function get_max_num_pages( $object_subtype = '' ) {
					return 1;
				}
			}
		}
		wp_register_sitemap_provider( 'stateart', new Stateart_Sitemap_Cases() );

		// Urdu routes share WordPress records with English pages. Mirror only the
		// public sitemap entries, including the theme's virtual case studies.
		if ( ! class_exists( 'Stateart_Sitemap_Urdu' ) ) {
			class Stateart_Sitemap_Urdu extends WP_Sitemaps_Provider {
				private $entries;

				public function __construct() {
					$this->name        = 'urdu';
					$this->object_type = 'urdu';
				}

				private function append_translations( &$urls, $source, $type ) {
					$origin = home_url();
					$pages = $source->get_max_num_pages( $type );
					for ( $page = 1; $page <= $pages; $page++ ) {
						foreach ( $source->get_url_list( $page, $type ) as $row ) {
							$loc = $row['loc'];
							if ( 0 !== strpos( $loc, $origin . '/' ) || strpbrk( $loc, '?#' ) ) {
								continue;
							}
							$ur = stateart_ur_url( $loc, $origin );
							// WordPress already lists the standalone /urdu/ homepage.
							if ( $ur !== $loc && $ur !== home_url( '/urdu/' ) ) {
								$urls[ $ur ] = array( 'loc' => $ur );
							}
						}
					}
				}

				private function entries() {
					if ( null !== $this->entries ) {
						return $this->entries;
					}
					$providers = wp_get_sitemap_providers();
					$urls      = array();
					foreach ( array( 'posts' => array( 'page', 'post' ), 'stateart' => array( '' ) ) as $name => $types ) {
						if ( ! isset( $providers[ $name ] ) ) {
							continue;
						}
						$source = $providers[ $name ];
						foreach ( $types as $type ) {
							$this->append_translations( $urls, $source, $type );
						}
					}
					$this->entries = array_values( $urls );
					return $this->entries;
				}

				public function get_url_list( $page_num, $object_subtype = '' ) {
					$size = wp_sitemaps_get_max_urls( $this->object_type );
					return $page_num > 0 ? array_slice( $this->entries(), ( $page_num - 1 ) * $size, $size ) : array();
				}

				public function get_max_num_pages( $object_subtype = '' ) {
					return (int) ceil( count( $this->entries() ) / wp_sitemaps_get_max_urls( $this->object_type ) );
				}
			}
		}
		wp_register_sitemap_provider( 'urdu', new Stateart_Sitemap_Urdu() );
	}
);

/* Keep the user list (it shows login names) out of the sitemap. */
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

/** How automated systems may use the content (contentsignals.org): found and quoted in answers, not used to train models. */
define( 'STATEART_CONTENT_SIGNAL', 'Content-Signal: search=yes, ai-input=yes, ai-train=no' );

/* robots.txt: sitemap address, content signals, and search and AI answer crawlers welcome. */
add_filter(
	'robots_txt',
	function ( $output, $public ) {
		if ( ! $public ) {
			return $output;
		}
		$bots = array( 'Googlebot', 'Bingbot', 'OAI-SearchBot', 'ChatGPT-User', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User' );
		// Crawlers that only collect training data (owner chose to block them, 21 Dec 2026). Search crawlers above stay allowed.
		$train = array( 'GPTBot', 'ClaudeBot', 'Google-Extended', 'Applebot-Extended', 'CCBot' );
		// A crawler reads only the group that names it, so every group carries the signal.
		$output = preg_replace( '/^User-agent: \*[ \t]*$/mi', "$0\n" . STATEART_CONTENT_SIGNAL, $output );
		$out    = rtrim( $output ) . "\n\n# Search engines and AI answer engines are welcome.\n";
		foreach ( $bots as $b ) {
			$out .= "User-agent: {$b}\n" . STATEART_CONTENT_SIGNAL . "\nAllow: /\nDisallow: /wp-admin/\n\n";
		}
		$out .= "# AI training crawlers are not allowed.\n";
		foreach ( $train as $b ) {
			$out .= "User-agent: {$b}\nDisallow: /\n\n";
		}
		if ( false === stripos( $output, 'Sitemap:' ) && get_option( 'permalink_structure' ) ) {
			$out .= 'Sitemap: ' . home_url( '/wp-sitemap.xml' ) . "\n";
		}
		return $out;
	},
	20,
	2
);

/* /llms.txt: a short plain-text guide to the business for AI assistants. */
add_action(
	'init',
	function () {
		add_rewrite_rule( '^llms\.txt$', 'index.php?sa_llms=1', 'top' );
	},
	5
);
add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'sa_llms';
		return $vars;
	}
);
add_filter(
	'redirect_canonical',
	function ( $url ) {
		return get_query_var( 'sa_llms' ) ? false : $url;
	}
);
add_action(
	'init',
	function () {
		$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		if ( rtrim( $base, '/' ) . '/llms.txt' !== $path || is_admin() ) {
			return;
		}
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		echo stateart_llms_txt(); // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	},
	0
);
add_action(
	'template_redirect',
	function () {
		if ( ! get_query_var( 'sa_llms' ) ) {
			return;
		}
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		echo stateart_llms_txt(); // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	},
	0
);

/** The /llms.txt text (markdown). */
function stateart_llms_txt() {
	$name  = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Stateart';
	$plain = function ( $t ) {
		return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $t ) ) );
	};
	$o  = '# ' . $name . "\n\n";
	$o .= '> ' . $plain( stateart_mod( 'seo_description' ) ) . "\n\n";
	$about = $plain( stateart_mod( 'intro_text' ) );
	if ( $about ) {
		$o .= $about . "\n\n";
	}
	if ( stateart_faq_url() ) {
		$o .= '[Printing, signage and advertising FAQs in Lahore](' . stateart_faq_url() . ")\n\n";
	}
	$o .= "## Key facts\n\n";
	$o .= '- Website: ' . home_url( '/' ) . "\n";
	$o .= '- Based in: ' . ( stateart_mod( 'seo_city' ) ? stateart_mod( 'seo_city' ) : 'Lahore' ) . ", Pakistan\n";
	$o .= '- Office: ' . implode( ', ', stateart_lines( stateart_mod( 'office' ) ) ) . "\n";
	$prod = implode( ', ', stateart_lines( stateart_mod( 'production' ) ) );
	if ( $prod ) {
		$o .= '- ' . ( 0 === stripos( $prod, 'production' ) ? '' : 'Production: ' ) . $prod . "\n";
	}
	$o .= '- Email: ' . stateart_mod( 'email' ) . "\n";
	if ( stateart_mod( 'seo_phone' ) ) {
		$o .= '- Phone: ' . stateart_mod( 'seo_phone' ) . "\n";
	}
	if ( stateart_mod( 'seo_hours' ) ) {
		$o .= '- Hours: ' . stateart_mod( 'seo_hours' ) . "\n";
	}
	$o .= '- MCP server for AI agents (read-only): ' . stateart_mcp_url() . "\n";
	if ( stateart_terms_url() ) {
		$o .= '- Terms of use: ' . stateart_terms_url() . "\n";
	}
	$o .= '- How to start a project: send a brief at ' . home_url( '/#contact' ) . "\n";
	$o .= "\n## Services\n\n";
	foreach ( stateart_agent_services() as $sv ) {
		$o .= '- [' . $plain( $sv['name'] ) . '](' . $sv['url'] . '): ' . $plain( $sv['desc'] ) . "\n";
	}
	$areas = stateart_area_links();
	if ( $areas ) {
		$o .= "\n## Areas in Lahore\n\n";
		$index = stateart_page_url( 'areas', '' );
		if ( $index ) {
			$o .= '- [All areas served](' . $index . ")\n";
		}
		foreach ( $areas as $a ) {
			$o .= '- [' . $a[0] . '](' . $a[1] . ")\n";
		}
	}
	$guides = get_posts( array( 'numberposts' => 20, 'has_password' => false ) );
	if ( $guides ) {
		$o .= "\n## Guides\n\n";
		foreach ( $guides as $guide ) {
			$o .= '- [' . $plain( $guide->post_title ) . '](' . get_permalink( $guide ) . ")\n";
		}
	}
	$topics = stateart_seo_topics();
	if ( $topics ) {
		$o .= "\nAlso: " . implode( ', ', $topics ) . ".\n";
	}
	$faq = stateart_agent_faq_rows( stateart_home_faq(), stateart_agent_edits( (int) get_option( 'page_on_front' ) ) );
	if ( $faq ) {
		$o .= "\n## Frequently asked questions\n\n";
		foreach ( $faq as $qa ) {
			$o .= '### ' . $qa[0] . "\n" . $qa[1] . "\n\n";
		}
	}
	$inds = stateart_lines( stateart_mod( 'industries' ) );
	if ( $inds ) {
		$o .= "\n## Industries served\n\n- " . implode( "\n- ", $inds ) . "\n";
	}
	if ( get_option( 'permalink_structure' ) ) {
		$o .= "\n## Case studies\n\n";
		foreach ( stateart_cases() as $c ) {
			$o .= '- [' . $c['name'] . '](' . $c['url'] . '): ' . $plain( rtrim( $c['headline'], '.' ) ) . "\n";
		}
	}
	$extra = trim( (string) stateart_mod( 'seo_llms_extra' ) );
	if ( $extra ) {
		$o .= "\n## More\n\n" . $extra . "\n";
	}
	$same = stateart_lines( stateart_mod( 'seo_social' ) );
	if ( $same ) {
		$o .= "\n## Profiles\n\n- " . implode( "\n- ", $same ) . "\n";
	}
	return $o;
}
