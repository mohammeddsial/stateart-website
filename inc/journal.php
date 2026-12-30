<?php
/**
 * Blog, Lahore area pages and the Urdu page.
 *
 * - Blog: normal WordPress posts (Posts > Add New). /blog/ lists them; home.php and single.php draw them.
 * - Areas: /areas/ and one child page per entry in assets/data/areas.json.
 * - Urdu: /urdu/, drawn by page-urdu.php.
 * A one-time setup creates the pages and the first posts. Later edits and deletions by the owner are respected.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bump this to run the setup again (it only adds what is missing). */
define( 'STATEART_JOURNAL_VER', '7' );

/** Area pages by slug, from assets/data/areas.json. */
function stateart_areas() {
	static $areas = null;
	if ( null === $areas ) {
		$areas = json_decode( (string) file_get_contents( get_template_directory() . '/assets/data/areas.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$areas = is_array( $areas ) ? $areas : array();
	}
	return $areas;
}

/** First posts: slug => title, excerpt and, for a scheduled post, its UTC publishing time. The text is in assets/data/posts/<slug>.html. */
function stateart_journal_seeds() {
	return array(
		'3d-sign-board-price-lahore'    => array(
			'3D Sign Board Price in Lahore: What You Pay For',
			'Compare 3D sign board prices in Lahore for a 12 × 3 ft shopfront. Work out panel area, price raised letters and check LED lighting and installation costs.',
		),
		'how-to-choose-shop-sign-board' => array(
			'How to Choose a Sign Board for Your Shop',
			'Seven steps to choosing a shop sign board: viewing distance, wording, material, lighting, colour, approval and the final drawing. With an Urdu version.',
		),
		'smd-screen-size-for-events-lahore' => array(
			'What Size SMD Screen Fits Your Lahore Event?',
			'Size an SMD screen for a Lahore event. Use a 6 m stage screen to check cabinet count, slide fit and the details to ask for in a rental quote.',
		),
		'flex-printing-square-feet-cost-lahore' => array(
			'How to Calculate Flex Printing Cost in Lahore',
			'Work out flex banner sizes in feet and inches, add up a mixed order and compare Lahore printing quotes for materials, eyelets, delivery and fitting.',
		),
		'shop-signage-site-survey-lahore' => array(
			'How to Measure a Shopfront for Signage in Lahore',
			'Measure your shop opening, mark a photo and send a clear signage brief. See a worked Lahore example and what to confirm before the board is made.',
		),
		'business-card-printing-prices-lahore' => array(
			'Business Card Printing Prices in Lahore',
			'Compare business card printing prices in Lahore for one name or a whole team. Check card stock, sides, finish and quantity before you order.',
		),
		'smd-screen-rental-lahore-checklist' => array(
			'SMD Screen Rental in Lahore: Booking Checklist',
			'Renting an SMD screen in Lahore? Check the screen size, hours, operator, power and dismantling before you compare quotes and pay an advance.',
		),
		'exhibition-stall-planning-lahore' => array(
			'How to Plan an Exhibition Stall in Lahore',
			'Plan an exhibition stall in Lahore from the organiser’s floor plan. Check open sides, visitor space, wall text, setup timing and what a quote covers.',
		),
		'flex-banner-design-checklist-lahore' => array(
			'How to Prepare a Flex Banner Design for Print',
			'Check a flex banner design before printing: frame size, letter height, photo quality, file type and eyelets. A short checklist for Lahore shops.',
		),
		'logo-file-for-printing-lahore' => array(
			'Which Logo File Should You Send to a Printer?',
			'AI, EPS, SVG, PDF, PNG or JPG? Check your logo file in a minute, see which one suits signs and cards, and what to do with only a WhatsApp picture.',
		),
		'shop-sign-safety-approval-lahore' => array(
			'Shop Sign Safety and Approval in Lahore',
			'Who approves a shop sign in Lahore, what the DHA rules say on size and wiring, and how to check your board for wind and electrical risk.',
		),
		'questions-before-paying-advance-lahore' => array(
			'7 Questions Before You Pay an Advance in Lahore',
			'Paying an advance for a sign, print job, event or fit-out? Get these seven answers in writing first, with a message you can copy and a payment plan.',
		),
		'billboard-proof-photos-lahore' => array(
			'How to Check Your Billboard Really Went Up',
			'Paid for a billboard in Lahore? See which photos to ask for and when, how to spot an old photo, and what to do if the sheet is missing or torn.',
		),
		'event-day-checklist-lahore' => array(
			'Event Checklist: One Week Before to the Last Guest',
			'A simple event checklist for Lahore: generator questions, screen and sound tests, what to do two hours before guests, and a plan if something fails.',
		),
		// 05:00 UTC is 10:00 in Lahore.
		'ramadan-decor-lighting-lahore' => array(
			'Ramadan Decor in Lahore: What to Order and When',
			'Plan Ramadan 2027 decor in Lahore: order dates, what each feature needs, a running-power sum and how to reuse the display for Eid.',
			'2026-12-29 05:00:00',
		),
		'exhibition-stall-cost-lahore' => array(
			'Exhibition Stall Cost in Lahore: Budget Guide',
			'What an exhibition stall costs in Lahore: base estimates for 3 × 3 m and 6 × 3 m stalls, extras to ask about and the 2027 Expo Centre dates.',
			'2026-12-30 05:00:00',
		),
		'billboard-advertising-rates-lahore' => array(
			'Billboard Rates in Lahore: 2027 Guide',
			'Published monthly billboard and LED screen rates in Lahore, what printing adds and how to compare two sites before you book in 2027.',
			'2027-01-05 05:00:00',
		),
		'architectural-scale-models-lahore' => array(
			'Architectural Models in Lahore: Choosing a Scale',
			'Choose the scale, base size and lighting for a property model in Lahore, with worked sizes and lessons from the Lahore Sky stand.',
			'2027-01-12 05:00:00',
		),
		'shopfront-makeover-gulberg-mm-alam-road' => array(
			'Gulberg and MM Alam Road Shopfront Makeovers',
			'Plan a shopfront makeover in Gulberg or on MM Alam Road: what to change first, plaza and PHA checks and a night-fitting plan.',
			'2027-01-19 05:00:00',
		),
		'corporate-event-staging-dha-cantt' => array(
			'Corporate Event Staging in DHA and Cantt, Lahore',
			'Plan a corporate event or brand activation in DHA or Lahore Cantt: venue access, stage and text sizes, sampling numbers and a setup timeline.',
			'2027-01-20 05:00:00',
		),
		'printing-packaging-mcleod-road-royal-park' => array(
			'Printing Near McLeod Road and Royal Park: A Guide',
			'Getting print or packaging done near McLeod Road or Royal Park, Lahore: what to carry, how to compare quotes and how to approve a proof.',
			'2027-02-02 05:00:00',
		),
	);
}

/* One-time setup, after the main site structure (priority 1) and before the rewrite flush (priority 999). */
add_action(
	'init',
	function () {
		if ( get_option( 'stateart_journal_ver' ) === STATEART_JOURNAL_VER || ! get_option( 'permalink_structure' ) ) {
			return;
		}
		// add_option fails when the row exists, so two visitors arriving together cannot both run this.
		if ( ! add_option( 'stateart_journal_lock_' . STATEART_JOURNAL_VER, 1, '', false ) ) {
			return;
		}
		stateart_journal_setup();
		update_option( 'stateart_journal_ver', STATEART_JOURNAL_VER );
		update_option( 'stateart_flush_rules', 1, false );
	},
	50
);

/** Creates the missing pages and first posts. */
function stateart_journal_setup() {
	$blog = stateart_ensure_page( 'blog', 'Blog' );
	if ( $blog && 'page' === get_option( 'show_on_front' ) && ! get_option( 'page_for_posts' ) ) {
		update_option( 'page_for_posts', $blog );
	}
	$parent = stateart_ensure_page( 'areas', 'Areas we serve in Lahore', 0, 'page-areas.php' );
	$order  = 1;
	foreach ( $parent ? stateart_areas() : array() as $slug => $area ) {
		stateart_ensure_page( $slug, $area['name'], $parent, 'page-areas.php', $order++ );
	}
	stateart_ensure_page( 'urdu', 'لاہور میں سائن بورڈ اور پرنٹنگ', 0, 'page-urdu.php' );

	foreach ( stateart_journal_seeds() as $slug => $seed ) {
		stateart_journal_seed_post( $slug, $seed[0], $seed[1], $seed[2] ?? '' );
	}
}

/** Starter post text with the {{assets}}, {{home}} and {{post:slug}} placeholders filled in. */
function stateart_journal_seed_html( $file ) {
	$html = strtr(
		(string) file_get_contents( $file ), // phpcs:ignore WordPress.WP.AlternativeFunctions
		array(
			'{{assets}}' => get_template_directory_uri() . '/assets',
			'{{home}}'   => home_url( '/' ),
		)
	);
	return preg_replace_callback(
		'/\{\{post:([a-z0-9-]+)\}\}/',
		function ( $m ) {
			$p = get_page_by_path( $m[1], OBJECT, 'post' );
			return $p ? get_permalink( $p ) : home_url( '/blog/' );
		},
		$html
	);
}

/** Adds one starter post, once. With a UTC time in the future, WordPress publishes it at that time. */
function stateart_journal_seed_post( $slug, $title, $excerpt, $date_gmt = '' ) {
	$file = get_template_directory() . '/assets/data/posts/' . $slug . '.html';
	if ( get_page_by_path( $slug, OBJECT, 'post' ) || get_option( 'stateart_made_post_' . $slug ) || ! is_readable( $file ) ) {
		return;
	}
	$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'fields' => 'ID' ) );
	$later  = $date_gmt && strtotime( $date_gmt . ' UTC' ) > time();
	$dates  = $date_gmt ? array( 'post_date_gmt' => $date_gmt, 'post_date' => get_date_from_gmt( $date_gmt ) ) : array();
	$id     = wp_insert_post(
		wp_slash(
			$dates + array(
				'post_type'      => 'post',
				'post_status'    => $later ? 'future' : 'publish',
				'post_title'     => $title,
				'post_name'      => $slug,
				'post_excerpt'   => $excerpt,
				'post_content'   => stateart_journal_seed_html( $file ),
				'post_author'    => $admins ? (int) $admins[0] : 0,
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			)
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		error_log( 'Stateart: could not add post ' . $slug . ': ' . $id->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		return;
	}
	update_option( 'stateart_made_post_' . $slug, 1, false );
	if ( $later ) {
		$queue        = (array) get_option( 'stateart_scheduled_posts', array() );
		$queue[ $id ] = strtotime( $date_gmt . ' UTC' );
		update_option( 'stateart_scheduled_posts', $queue );
	}
}

/* WordPress can miss a publishing time on a quiet site. The next visit then publishes the post. Dates the owner changes are kept. */
add_action(
	'init',
	function () {
		$queue = (array) get_option( 'stateart_scheduled_posts', array() );
		$due   = array_filter(
			$queue,
			function ( $time ) {
				return $time <= time();
			}
		);
		if ( ! $due ) {
			return;
		}
		update_option( 'stateart_scheduled_posts', array_diff_key( $queue, $due ) );
		foreach ( array_keys( $due ) as $id ) {
			check_and_publish_future_post( $id );
		}
	},
	60
);

/* Lists, the sitemap and the Urdu copy change when a scheduled post goes live, so the page cache starts again. */
add_action(
	'future_to_publish',
	function ( $post ) {
		if ( 'post' === $post->post_type ) {
			do_action( 'litespeed_purge_all' );
		}
	}
);

/* Older guides link to the former calculator address. Point them straight at the estimator. */
add_filter(
	'the_content',
	function ( $html ) {
		return str_replace( '/calculator/?tab=', '/estimator/?tab=', $html );
	}
);

/** Address of the blog list, or '' when there is none. */
function stateart_blog_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id && 'publish' === get_post_status( $id ) ? get_permalink( $id ) : '';
}

/** The area shown on this request (with its slug), or null. The /areas/ list itself returns null. */
function stateart_current_area() {
	if ( ! is_page_template( 'page-areas.php' ) ) {
		return null;
	}
	$slug  = (string) get_post_field( 'post_name', get_queried_object_id() );
	$areas = stateart_areas();
	return isset( $areas[ $slug ] ) ? $areas[ $slug ] + array( 'slug' => $slug ) : null;
}

/** Published area pages: array( name, url ). */
function stateart_area_links( $skip = '', $lahore_only = false ) {
	$out = array();
	foreach ( stateart_areas() as $slug => $area ) {
		if ( $lahore_only && ! empty( $area['city'] ) && 'Lahore' !== $area['city'] ) {
			continue;
		}
		$url = $slug === $skip ? '' : stateart_page_url( 'areas/' . $slug, '' );
		if ( $url ) {
			$out[] = array( $area['name'], $url );
		}
	}
	return $out;
}

/** True on the pages drawn by this file. */
function stateart_is_journal() {
	return is_home() || is_singular( 'post' ) || is_page_template( array( 'page-areas.php', 'page-urdu.php' ) );
}

/** First image in a post: the featured image, else the first one in the text. Empty while a password is needed. */
function stateart_post_image( $post ) {
	if ( post_password_required( $post ) ) {
		return '';
	}
	if ( has_post_thumbnail( $post ) ) {
		return (string) get_the_post_thumbnail_url( $post, 'large' );
	}
	return preg_match( '/<img[^>]+src="([^"]+)"/', $post->post_content, $m ) ? esc_url_raw( html_entity_decode( $m[1] ) ) : '';
}

/** Links to areas, guides and the Urdu page for a service page. */
function stateart_journal_links( $service ) {
	if ( ! in_array( $service, array( 'signage', 'printing', 'outdoor-advertising' ), true ) ) {
		return '';
	}
	$links = stateart_area_links();
	$urdu  = stateart_page_url( 'urdu', '' );
	$posts = 'signage' === $service ? get_posts( array( 'numberposts' => 3 ) ) : array();
	foreach ( $posts as $p ) {
		$links[] = array( $p->post_title, get_permalink( $p ) );
	}
	if ( ! $links && ! $urdu ) {
		return '';
	}
	$o = '<section class="cs-row pad"><h3 class="rv">' . esc_html__( 'Areas and guides', 'stateart' ) . '</h3><div class="cs-body rv"><ul class="svc-links">';
	foreach ( $links as $l ) {
		$o .= '<li><a class="u" href="' . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a></li>';
	}
	if ( $urdu && ! stateart_is_urdu() ) {
		$o .= '<li><a class="u" lang="ur" href="' . esc_url( $urdu ) . '">اردو میں پڑھیں</a></li>';
	}
	return $o . '</ul></div></section>';
}

/** Pair each public page with the same route in the other language. */
function stateart_language_home_link() {
	if ( is_404() || is_search() ) {
		return;
	}
	$path = is_preview()
		? apply_filters( 'stateart_preview_language_path', '' )
		: ( stateart_is_urdu() ? STATEART_URDU_PATH : stateart_public_path() );
	if ( ! preg_match( '~^/(?:[a-z0-9-]+/){0,2}$~D', $path ) ) {
		return;
	}
	if ( stateart_is_urdu() ) {
		echo '<a class="u lang-home" lang="en" dir="ltr" href="' . esc_url( home_url( $path ) ) . '"><span>English</span></a>';
	} else {
		echo '<a class="u lang-home" lang="ur" dir="rtl" href="' . esc_url( home_url( '/urdu' . $path ) ) . '"><span>اردو</span></a>';
	}
}

function stateart_ui_label( $label ) {
	return function_exists( 'stateart_urdu_label' ) ? stateart_urdu_label( $label ) : $label;
}

function stateart_areas_footer() {
	$links = stateart_area_links( '', true );
	$urdu  = stateart_page_url( 'urdu', '' );
	if ( ! $links && ! $urdu ) {
		return;
	}
	$index = stateart_page_url( 'areas', '' );
	$label = esc_html__( 'Areas in Lahore', 'stateart' );
	$heading = $index ? '<a href="' . esc_url( $index ) . '">' . $label . '</a>' : $label;
	echo '<nav class="foot-col foot-areas" aria-label="' . esc_attr__( 'Areas in Lahore', 'stateart' ) . '"><p class="foot-h">' . $heading . '</p><ul>';
	foreach ( $links as $l ) {
		echo '<li><a class="u" href="' . esc_url( $l[1] ) . '">' . esc_html( stateart_ui_label( $l[0] ) ) . '</a></li>';
	}
	if ( $urdu && ! stateart_is_urdu() ) {
		echo '<li><a class="u" lang="ur" href="' . esc_url( $urdu ) . '">اردو</a></li>';
	}
	echo '</ul></nav>';
}

// Fetch the Urdu face early only on the full Urdu page. Other pages have bilingual links or stories.
add_action(
	'wp_head',
	function () {
		if ( stateart_is_urdu() ) {
			echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url( get_template_directory_uri() . '/assets/fonts/noto-nastaliq-urdu-v1.woff2' ) . '">' . "\n";
		}
	},
	1
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( stateart_is_journal() ) {
			$css = '/assets/css/journal.css';
			wp_enqueue_style( 'stateart-journal', get_template_directory_uri() . $css, array( 'stateart' ), filemtime( get_template_directory() . $css ) );
		}
		$css = '/assets/css/urdu.css';
		wp_enqueue_style( 'stateart-urdu', get_template_directory_uri() . $css, array( 'stateart' ), filemtime( get_template_directory() . $css ) );
	},
	20
);

/* The Urdu page declares its language to browsers, screen readers and search engines. */
add_filter(
	'language_attributes',
	function ( $attrs ) {
		return stateart_is_urdu() ? 'lang="ur" dir="rtl"' : $attrs;
	}
);

/* ---------- Search ---------- */

/** Title, description and address for the blog list, posts, areas and the Urdu page, or null. */
function stateart_journal_seo_page() {
	if ( ! stateart_is_journal() ) {
		return null;
	}
	$id   = get_queried_object_id();
	$page = array(
		'type'  => 'page',
		'title' => wp_get_document_title(),
		'desc'  => '',
		'url'   => get_permalink( $id ),
		'image' => stateart_mod( 'seo_image' ),
	);
	if ( is_home() ) {
		$page['type'] = 'blog';
		$page['desc'] = 'Guides to sign boards, printing and outdoor advertising in Lahore from the Stateart team: prices, materials, sizes and approvals, with Urdu versions.';
		$paged        = max( 1, (int) get_query_var( 'paged' ) );
		$page['url']  = $paged > 1 ? get_pagenum_link( $paged, false ) : stateart_blog_url();
		return $page;
	}
	if ( is_singular( 'post' ) ) {
		$post          = get_queried_object();
		$image         = stateart_post_image( $post );
		$page['type']  = 'post';
		$text          = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
		$page['desc']  = post_password_required( $post ) ? stateart_mod( 'seo_description' ) : stateart_seo_cut( $text );
		$page['image'] = $image ? $image : $page['image'];
		return $page;
	}
	if ( is_page_template( 'page-urdu.php' ) ) {
		$page['type'] = 'urdu';
		$page['desc'] = 'لاہور میں دکان کے سائن بورڈ، 3D حروف، پرنٹنگ، پیکنگ اور آؤٹ ڈور اشتہارات۔ اسٹیٹ آرٹ کا دفتر گلبرگ ٹو میں ہے۔ تصویر اور ناپ بھیج کر قیمت معلوم کریں۔';
		return $page;
	}
	$area         = stateart_current_area();
	$page['type'] = $area ? 'area' : 'areas';
	$page['desc'] = $area ? $area['desc'] : 'Sign boards, printing and outdoor advertising in Gulberg, DHA, Bahria Town and Johar Town, Lahore. See local work and what to check before you order.';
	if ( $area ) {
		$page['area']  = $area;
		$page['image'] = stateart_asset( 'img/studies/' . $area['work'][0][1] );
	}
	return $page;
}

/** schema.org items for the pages above. */
function stateart_journal_schema( $p ) {
	$home = home_url( '/' );
	$org  = array( '@id' => $home . '#organization' );
	$item = function ( $pos, $name, $url ) {
		return array( '@type' => 'ListItem', 'position' => $pos, 'name' => $name, 'item' => $url );
	};
	$crumbs = array( $item( 1, 'Home', $home ) );
	$graph  = array();
	switch ( $p['type'] ) {
		case 'post':
			$post = get_queried_object();
			if ( stateart_blog_url() ) {
				$crumbs[] = $item( 2, 'Blog', stateart_blog_url() );
			}
			$crumbs[] = $item( count( $crumbs ) + 1, $post->post_title, $p['url'] );
			$graph[]  = array(
				'@type'            => 'BlogPosting',
				'@id'              => $p['url'] . '#article',
				'headline'         => $post->post_title,
				'description'      => $p['desc'],
				'image'            => $p['image'],
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'author'           => $org,
				'publisher'        => $org,
				'mainEntityOfPage' => array( '@id' => $p['url'] . '#webpage' ),
			);
			break;
		case 'area':
			$area_name = isset( $p['area']['city'] ) ? $p['area']['city'] : $p['area']['name'] . ', Lahore';
			$service_name = isset( $p['area']['service_title'] ) ? ucfirst( $p['area']['service_title'] ) : 'Sign boards and printing';
			$crumbs[] = $item( 2, 'Areas', stateart_page_url( 'areas', $home ) );
			$crumbs[] = $item( 3, $p['area']['name'], $p['url'] );
			$graph[]  = array(
				'@type'       => 'Service',
				'@id'         => $p['url'] . '#service',
				'name'        => $service_name . ' in ' . $area_name,
				'description' => $p['desc'],
				'url'         => $p['url'],
				'provider'    => $org,
				'areaServed'  => array( '@type' => 'Place', 'name' => $area_name ),
			);
			break;
		case 'blog':
		case 'areas':
		case 'urdu':
			$crumbs[] = $item( 2, 'blog' === $p['type'] ? 'Blog' : get_post_field( 'post_title', get_queried_object_id() ), $p['url'] );
			break;
		default:
			return array();
	}
	$graph[] = array( '@type' => 'BreadcrumbList', '@id' => $p['url'] . '#breadcrumb', 'itemListElement' => $crumbs );
	return $graph;
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( stateart_seo_plugin() ) {
			return $title;
		}
		if ( is_home() ) {
			$paged = (int) get_query_var( 'paged' );
			return 'Sign Board and Printing Guides for Lahore' . ( $paged > 1 ? ', page ' . $paged : '' ) . ' | Stateart';
		}
		if ( is_page_template( 'page-urdu.php' ) ) {
			return 'لاہور میں سائن بورڈ، 3D حروف اور پرنٹنگ | اسٹیٹ آرٹ';
		}
		if ( is_page_template( 'page-areas.php' ) ) {
			$area = stateart_current_area();
			return $area ? $area['seo_title'] : 'Sign Boards and Printing Across Lahore: Areas | Stateart';
		}
		return $title;
	},
	25
);

/* Category, date and author lists repeat the blog, and author lists show login names: keep them out of search. */
add_filter(
	'wp_robots',
	function ( $robots ) {
		return is_category() || is_tag() || is_date() || is_author() ? array( 'noindex' => true, 'follow' => true ) : $robots;
	}
);
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'taxonomies' === $name ? false : $provider;
	},
	10,
	2
);
