<?php
/**
 * Content helpers: defaults, Customizer values and data from the
 * Projects, Clients and Packages menus.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Default content shipped with the theme (assets/data/defaults.json). */
function stateart_defaults() {
	static $d = null;
	if ( null === $d ) {
		$raw = file_get_contents( get_template_directory() . '/assets/data/defaults.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$d   = json_decode( $raw, true );
	}
	return $d;
}

/** Default contact email: info@ plus this site's own domain (www. removed). */
function stateart_domain_email() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$host = $host ? preg_replace( '/^www\./i', '', $host ) : 'stateart.pk';
	return 'info@' . $host;
}

/** URL for a theme asset path such as img/door.webp; full URLs pass through. */
function stateart_asset( $path ) {
    if ($path === 'img/work/architectural-models/04.webp') $path='img/studies/sparco-tower-1.webp';
    if ($path === 'img/work/corporate-gifts/08.webp') $path='img/studies/starline-1.webp';
    if ($path === 'img/work/portfolio/string-knots-29.webp') $path='img/studies/string-knots-2.webp';
    if ($path === 'img/work/architectural-models/10.webp') $path='img/studies/the-pearl-mall-1.webp';
    static $toppy_views = [
        'img/work/printing/04.webp'=>6,
        'img/work/interiors-fit-outs/16.webp'=>3,
        'img/work/project-execution/03.webp'=>8,
        'img/work/project-execution/08.webp'=>2,
        'img/work/project-execution/09.webp'=>1,
        'img/work/project-execution/10.webp'=>8,
        'img/work/events-stages/15.webp'=>5,
        'img/work/events-stages/16.webp'=>5,
        'img/work/events-stages/17.webp'=>5,
        'img/work/events-stages/18.webp'=>5,
        'img/work/signage/08.webp'=>2,
        'img/work/signage/09.webp'=>1,
        'img/work/signage/10.webp'=>8,
        'img/work/signage/21.webp'=>2,
        'img/work/signage/22.webp'=>8,
        'img/work/signage/25.webp'=>1,
        'img/work/signage/26.webp'=>2,
        'img/work/signage/27.webp'=>8,
        'img/work/signage/28.webp'=>2,
        'img/work/signage/31.webp'=>1,
    ];
    if (is_string($path) && isset($toppy_views[$path])) $path='img/studies/toppy-'.$toppy_views[$path].'.webp';
    if (is_string($path) && strpos($path,'img/work/studies/toppy-')===0) $path=str_replace('img/work/studies/','img/studies/',$path);
    static $shah_noor_views = [
        'img/work/architectural-models/13.webp' => 1,
        'img/work/branding/03.webp' => 1,
        'img/work/corporate-gifts/19.webp' => 2,
        'img/work/portfolio/shah-noor-developers-93.webp' => 3,
        'img/work/portfolio/shah-noor-developers-96.webp' => 4,
    ];
    if (is_string($path) && isset($shah_noor_views[$path])) $path='img/studies/shah-noor-developers-'.$shah_noor_views[$path].'.webp';
    static $punjab_images = [
        'img/work/outdoor-advertising/05.webp' => 'img/studies/punjab-government-1.webp',
        'img/work/outdoor-advertising/03.webp' => 'img/studies/punjab-government-2.webp',
        'img/work/festive-decor/01.webp' => 'img/studies/punjab-government-5.webp',
        'img/work/festive-decor/02.webp' => 'img/studies/punjab-government-6.webp',
        'img/work/festive-decor/03.webp' => 'img/studies/punjab-government-7.webp',
        'img/work/events-stages/19.webp' => 'img/studies/punjab-government-8.webp',
        'img/work/events-stages/22.webp' => 'img/studies/punjab-government-9.webp',
        'img/work/events-stages/23.webp' => 'img/studies/punjab-government-10.webp',
        'img/work/events-stages/24.webp' => 'img/studies/punjab-government-11.webp',
    ];
    if (is_string($path) && isset($punjab_images[$path])) $path=$punjab_images[$path];
    if ($path === 'img/work/portfolio/rumi-sultan-41.webp') $path='img/studies/rumi-sultan-2.webp';
    static $oz_images = [
        'img/work/signage/20.webp' => 'img/studies/oz-developers-bahria-sky-2.webp',
        'img/work/signage/24.webp' => 'img/studies/oz-developers-bahria-sky-1.webp',
        'img/work/architectural-models/01.webp' => 'img/studies/oz-developers-1.webp',
        'img/work/architectural-models/02.webp' => 'img/studies/oz-developers-1.webp',
        'img/work/architectural-models/03.webp' => 'img/studies/oz-developers-1.webp',
        'img/work/outdoor-advertising/01.webp' => 'img/studies/oz-developers-2.webp',
        'img/work/outdoor-advertising/02.webp' => 'img/studies/oz-developers-4.webp',
        'img/work/outdoor-advertising/09.webp' => 'img/studies/oz-developers-2.webp',
        'img/work/outdoor-advertising/10.webp' => 'img/studies/oz-developers-2.webp',
        'img/work/outdoor-advertising/11.webp' => 'img/studies/oz-developers-2.webp',
        'img/work/outdoor-advertising/12.webp' => 'img/studies/oz-developers-2.webp',
        'img/work/outdoor-advertising/14.webp' => 'img/studies/oz-developers-4.webp',
        'img/work/outdoor-advertising/15.webp' => 'img/studies/oz-developers-2.webp',
        'img/work/events-stages/01.webp' => 'img/studies/oz-developers-3.webp',
        'img/work/events-stages/08.webp' => 'img/studies/oz-developers-3.webp',
        'img/work/events-stages/09.webp' => 'img/studies/oz-developers-3.webp',
        'img/work/events-stages/10.webp' => 'img/studies/oz-developers-3.webp',
        'img/work/events-stages/12.webp' => 'img/studies/oz-developers-3.webp',
        'img/work/events-stages/13.webp' => 'img/studies/oz-developers-3.webp',
    ];
    if (is_string($path) && isset($oz_images[$path])) $path = $oz_images[$path];
    if ($path==='img/work/festive-decor/04.webp') $path='img/studies/miraas-3.webp';
    if ($path==='img/work/festive-decor/09.webp') $path='img/studies/miraas-1.webp';
    if ($path==='img/work/signage/01.webp') $path='img/studies/hari-bhavanam-1.webp';
    if ($path==='img/work/exhibition-stands/04.webp') $path='img/studies/lahore-sky-exhibition-1.webp';
    if ($path==='img/work/outdoor-advertising/04.webp') $path='img/studies/coca-cola-1.webp';
    if (is_string($path) && preg_match('~img/work/events-stages/0[4-7](-s)?\.webp$~',$path)) {
        $path='img/studies/alfa-oz-sports-1.webp';
    }
    if ($path==='img/work/corporate-gifts/20.webp') $path='img/studies/descon-1.webp';
	if ( ! $path ) {
		return '';
	}
	if ( preg_match( '#^(https?:)?//#', $path ) ) {
		return $path;
	}
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/** Every Customizer field: key => array( section, label, type, default ). */
function stateart_fields() {
	static $f = null;
	if ( null !== $f ) {
		return $f;
	}
	$d = stateart_defaults();
	$f = array();

	$f['hero_title'] = array( 'hero', __( 'Hero headline (new line = line break)', 'stateart' ), 'textarea', $d['hero']['title'] );
	$f['hero_link']  = array( 'hero', __( 'Scroll link text', 'stateart' ), 'text', $d['hero']['link'] );
	$f['hero_tagline'] = array( 'hero', __( 'Line under the hero logo (empty = hidden)', 'stateart' ), 'text', 'Advertising · Media · Print' );
	$f['hero_video'] = array( 'hero', __( 'Hero video (MP4, optional). When set it plays instead of the slideshow; image 1 is shown while it loads.', 'stateart' ), 'video', '' );
	for ( $i = 1; $i <= 8; $i++ ) {
		/* translators: %d: slide number */
		$f[ "hero_img_$i" ] = array( 'hero', sprintf( __( 'Slideshow image %d', 'stateart' ), $i ), 'image', stateart_asset( $d['hero']['images'][ $i - 1 ] ?? '' ) );
	}

	$f['ticker_1']    = array( 'intro', __( 'Ticker text 1', 'stateart' ), 'text', $d['ticker'][0] );
	$f['ticker_2']    = array( 'intro', __( 'Ticker text 2', 'stateart' ), 'text', $d['ticker'][1] );
	$f['ticker_feeds'] = array( 'intro', __( 'Live events in the ticker: feed links, one per line (iCal .ics, RSS, or a Google Sheet with columns Title, Date, Link, Place shared as "Anyone with the link"). Read every hour. Empty = only the two texts above.', 'stateart' ), 'textarea', '' );
	$f['ticker_label'] = array( 'intro', __( 'Label before the live events', 'stateart' ), 'text', 'Happening in Lahore' );
	$f['ticker_max']   = array( 'intro', __( 'How many events to show (1–20)', 'stateart' ), 'text', '10' );
	$f['ticker_date_format'] = array( 'intro', __( 'Event date format (PHP, e.g. j M)', 'stateart' ), 'text', 'j M' );
	$f['intro_kicker'] = array( 'intro', __( 'Intro small label above the headline', 'stateart' ), 'text', isset( $d['intro']['kicker'] ) ? $d['intro']['kicker'] : 'About us' );
	$f['intro_title'] = array( 'intro', __( 'Intro headline', 'stateart' ), 'textarea', $d['intro']['title'] );
	$f['intro_text']  = array( 'intro', __( 'Intro text (new line = line break)', 'stateart' ), 'textarea', $d['intro']['text'] );

	foreach ( $d['services'] as $n => $s ) {
		$k = $n + 1;
		/* translators: %d: service number */
		$f[ "svc_{$k}_title" ] = array( 'services', sprintf( __( 'Service %d title', 'stateart' ), $k ), 'text', $s['title'] );
		/* translators: %d: service number */
		$f[ "svc_{$k}_count" ] = array( 'services', sprintf( __( 'Service %d small number', 'stateart' ), $k ), 'text', $s['count'] );
		/* translators: %d: service number */
		$f[ "svc_{$k}_brief" ] = array( 'services', sprintf( __( 'Service %d: options ticked in the brief form when clicked (comma separated service names, e.g. Printing, Signage, Events & stages)', 'stateart' ), $k ), 'text', $s['brief'] ?? '' );
		for ( $j = 1; $j <= 6; $j++ ) {
			/* translators: 1: service number, 2: image number */
			$f[ "svc_{$k}_img_$j" ] = array( 'services', sprintf( __( 'Service %1$d hover image %2$d', 'stateart' ), $k, $j ), 'image', stateart_asset( $s['images'][ $j - 1 ] ?? '' ) );
		}
	}

	$f['proof_title'] = array( 'proof', __( 'Dark section headline', 'stateart' ), 'textarea', $d['proof']['title'] );
	foreach ( $d['proof']['rows'] as $n => $r ) {
		$k = $n + 1;
		/* translators: %d: row number */
		$f[ "proof_{$k}_title" ] = array( 'proof', sprintf( __( 'Row %d title', 'stateart' ), $k ), 'text', $r['title'] );
		/* translators: %d: row number */
		$f[ "proof_{$k}_img" ] = array( 'proof', sprintf( __( 'Row %d image', 'stateart' ), $k ), 'image', stateart_asset( $r['image'] ) );
		/* translators: %d: row number */
		$f[ "proof_{$k}_items" ] = array( 'proof', sprintf( __( 'Row %d items, one per line: Label | Value', 'stateart' ), $k ), 'textarea', $r['items'] );
	}
	$f['industries_title'] = array( 'proof', __( 'Industries heading', 'stateart' ), 'text', $d['proof']['industries_title'] );
	$f['industries']       = array( 'proof', __( 'Industries, one per line', 'stateart' ), 'textarea', implode( "\n", $d['industries'] ) );

	$f['clients_title'] = array( 'clients', __( 'Logo section heading', 'stateart' ), 'text', $d['clients_section']['title'] );
	$f['score']         = array( 'clients', __( 'Big number (e.g. 100+)', 'stateart' ), 'text', $d['clients_section']['score'] );
	$f['score_label']   = array( 'clients', __( 'Text under the big number', 'stateart' ), 'text', $d['clients_section']['score_label'] );
	for ( $i = 1; $i <= 6; $i++ ) {
		$st = $d['statements'][ $i - 1 ] ?? array( 'quote' => '', 'title' => '', 'sub' => '' );
		/* translators: %d: slide number */
		$f[ "st_{$i}_quote" ] = array( 'clients', sprintf( __( 'Slide %d quote (empty = hidden)', 'stateart' ), $i ), 'textarea', $st['quote'] );
		/* translators: %d: slide number */
		$f[ "st_{$i}_title" ] = array( 'clients', sprintf( __( 'Slide %d name', 'stateart' ), $i ), 'text', $st['title'] );
		/* translators: %d: slide number */
		$f[ "st_{$i}_sub" ] = array( 'clients', sprintf( __( 'Slide %d role or company', 'stateart' ), $i ), 'text', $st['sub'] );
	}

	$f['solutions_title'] = array( 'solutions', __( 'Solutions headline', 'stateart' ), 'textarea', $d['solutions']['title'] );
	foreach ( $d['solutions']['tabs'] as $key => $label ) {
		/* translators: %s: tab key */
		$f[ "tab_$key" ] = array( 'solutions', sprintf( __( 'Tab label: %s', 'stateart' ), $key ), 'text', $label );
	}

	$f['cta_title']  = array( 'cta', __( 'Contact headline', 'stateart' ), 'textarea', $d['cta']['title'] );
	$f['cta_button'] = array( 'cta', __( 'Button text', 'stateart' ), 'text', $d['cta']['button'] );

	foreach ( $d['footer']['units'] as $n => $u ) {
		$k = $n + 1;
		/* translators: %d: item number */
		$f[ "unit_{$k}_name" ] = array( 'footer', sprintf( __( 'Footer item %d name', 'stateart' ), $k ), 'text', $u['name'] );
		/* translators: %d: item number */
		$f[ "unit_{$k}_text" ] = array( 'footer', sprintf( __( 'Footer item %d text', 'stateart' ), $k ), 'text', $u['text'] );
	}
	$f['footer_copy'] = array( 'footer', __( 'Copyright line', 'stateart' ), 'text', $d['footer']['copy'] );
	$f['email']       = array( 'footer', __( 'Contact email (empty = info@ your domain)', 'stateart' ), 'email', stateart_domain_email() );
	$f['brief_thanks'] = array( 'footer', __( 'Message after a brief is sent', 'stateart' ), 'text', 'Our Client Servicing team will call you back within 120 minutes with an estimated quote based on your brief.' );
	$f['turnstile_site']   = array( 'footer', __( 'CAPTCHA: Cloudflare Turnstile site key (empty = CAPTCHA off)', 'stateart' ), 'text', '0x4AAAAAAGpvVSvS0DRh8kFt' );
	$f['turnstile_secret'] = array( 'footer', __( 'CAPTCHA: Cloudflare Turnstile secret key', 'stateart' ), 'text', '' );
	$f['notify_email'] = array( 'footer', __( 'Send brief form emails to (not shown on the site)', 'stateart' ), 'email', 'stateartpakistan@gmail.com' );
	$f['office']      = array( 'footer', __( 'Office address', 'stateart' ), 'textarea', $d['contact']['office'] );
	$f['production']  = array( 'footer', __( 'Production address', 'stateart' ), 'textarea', $d['contact']['production'] );
	$f['form_id']     = array( 'footer', __( 'Formspree form ID (leave empty: the form uses Contact Form 7, or the built-in sender)', 'stateart' ), 'text', $d['contact']['form_id'] );
	$f['person_name']  = array( 'footer', __( 'Brief form: contact card name (a person or a team, e.g. Stateart Client Servicing)', 'stateart' ), 'text', $d['contact']['person_name'] );
	$f['person_role']  = array( 'footer', __( 'Brief form: contact person role', 'stateart' ), 'text', $d['contact']['person_role'] );
	$f['person_line']  = array( 'footer', __( 'Brief form: short line on the contact card (empty = hidden)', 'stateart' ), 'text', $d['contact']['person_line'] ?? '' );
	$f['person_photo'] = array( 'footer', __( 'Brief form: contact card photo (square). Empty = Stateart A mark on navy', 'stateart' ), 'image', '' );
	$f['person_whatsapp'] = array( 'footer', __( 'Mobile header and brief form: WhatsApp number with country code, e.g. +92 300 1234567 (empty = no WhatsApp button)', 'stateart' ), 'text', '' );
	$f['person_whatsapp_text'] = array( 'footer', __( 'WhatsApp: first message the client sees typed', 'stateart' ), 'text', 'Hi Stateart, I would like to discuss a project.' );
	$f['booking_url'] = array( 'footer', __( 'Book a call: booking link (Cal.com, Calendly or Google Calendar appointment page). Empty = no Book a call buttons', 'stateart' ), 'text', '' );
	$f['booking_title'] = array( 'footer', __( 'Book a call: section headline', 'stateart' ), 'textarea', "Prefer to talk?\nBook a call with us." );
	$f['booking_text'] = array( 'footer', __( 'Book a call: line under the headline', 'stateart' ), 'text', 'Pick a time that suits you. A 30-minute call with our Client Servicing team, free and with no obligation.' );
	$f['booking_label'] = array( 'footer', __( 'Book a call: button text', 'stateart' ), 'text', 'Book a call' );
	$f['person_phone'] = array( 'footer', __( 'Brief form: contact person phone (empty = no call button)', 'stateart' ), 'text', $d['contact']['person_phone'] );

	$f['cases_title_k'] = array( 'cases', __( 'Case studies page: dark words of the headline', 'stateart' ), 'text', $d['cases']['title_k'] );
	$f['cases_title']   = array( 'cases', __( 'Case studies page: grey words of the headline', 'stateart' ), 'text', $d['cases']['title'] );


	$f['seo_title']       = array( 'seo', __( 'Home page title in Google (about 60 letters)', 'stateart' ), 'text', 'Advertising & Media Agency in Lahore | Stateart' );
	$f['seo_description'] = array( 'seo', __( 'Home page description in Google and AI answers (about 155 letters)', 'stateart' ), 'textarea', 'Stateart is an advertising and media agency in Lahore. Book billboards and digital screen airtime or get a TV commercial, signage or printing quote.' );
	$f['seo_image']       = array( 'seo', __( 'Share image for WhatsApp, Facebook, LinkedIn (1200 x 630)', 'stateart' ), 'image', stateart_asset( 'img/social-preview.png' ) );
	$f['seo_city']        = array( 'seo', __( 'City', 'stateart' ), 'text', 'Lahore' );
	$f['seo_phone']       = array( 'seo', __( 'Business phone with country code, e.g. +92 42 1234567 (shown on the Contact page and to Google and AI)', 'stateart' ), 'text', '+92 328 6132802' );
	$f['seo_hours']       = array( 'seo', __( 'Opening hours, e.g. Mo-Sa 10:00-19:00', 'stateart' ), 'text', 'Mo-Fr 10:00-19:00' );
	$f['seo_founded']     = array( 'seo', __( 'Year founded, e.g. 2009', 'stateart' ), 'text', '2006' );
	$f['seo_alt_name']    = array( 'seo', __( 'Other name people search for, e.g. Stateart Pakistan', 'stateart' ), 'text', 'Stateart Pakistan' );
	$f['seo_social']      = array( 'seo', __( 'Profile links, one per line (Facebook, X, LinkedIn, YouTube, Instagram, TikTok, Pinterest, Google Business Profile). Shown as icons in the footer and on the Contact page', 'stateart' ), 'textarea', "https://www.facebook.com/stateartpk/\nhttps://x.com/stateartpk\nhttps://www.linkedin.com/company/145615256/\nhttps://www.youtube.com/@stateartpk\nhttps://www.instagram.com/stateartpk/\nhttps://www.tiktok.com/@stateartpakistan\nhttps://www.pinterest.com/stateartpakistan/" );
	$f['seo_topics']      = array( 'seo', __( 'What you do, one per line (added to the service titles for Google and AI)', 'stateart' ), 'textarea', "Advertising\nMedia planning\nBillboard booking\nDigital screen airtime\nTVC and DVC production\nNewspaper and magazine advertising\nDigital marketing\nSocial media management\nVideo production\nBrand activations\nPR and influencer campaigns\nCampaign reporting\nPrinting\nSignage\nBranding\nProject execution\nOutdoor advertising" );
	$f['faq']             = array( 'seo', __( 'Home page FAQ: one per line, Question | Answer (shown on the page and to Google and AI)', 'stateart' ), 'textarea', implode( "\n", array(
		'What does Stateart do? | Stateart books billboards and digital screen airtime, produces TV and digital commercials, and runs brand activations. Our Lahore team also prints and installs signs and retail displays.',
		'Where is Stateart located? | Our office is at Plot No. 90, Suite B-7, 1st Floor, Main Canal Road, Gulberg-II, Lahore. Production is at Royal Park, near Jin Plaza, Lakshami Chowk, McLeod Road, Lahore.',
		'Do you design and produce in-house? | Yes. Our studio designs the work and our own production unit in Lahore prints and fabricates it, then our team installs it.',
		'What signage do you make? | Shop front signboards, 3D acrylic and metal letters, LED and backlit signs, panaflex, office and wayfinding signs, and building signs.',
		'Which industries do you work with? | Real estate, retail, food and beverage, healthcare, education, finance, government, hospitality and more. Our clients include Toppy, OZ Developers, KFC and the Government of Punjab.',
		'Do you work outside Lahore? | Yes. We are based in Lahore and deliver and install print, signage and branding in other cities of Pakistan too.',
		'How do I get a quote? | Send a brief through the form on this site with what you need, the quantity or size, the location and your deadline. Our Client Servicing team calls you back within 120 minutes with an estimated quote based on your brief.',
	) ) );
	$f['seo_llms_extra']  = array( 'seo', __( 'Extra facts for AI assistants (llms.txt), e.g. questions and answers', 'stateart' ), 'textarea', '' );
	return $f;
}

/** A Customizer value, or its default. */
function stateart_mod( $key ) {
	$f = stateart_fields();
	$v = get_theme_mod( 'sa_' . $key, isset( $f[ $key ] ) ? $f[ $key ][3] : '' );
	// The TikTok account was renamed; a saved profile list may still hold the old address.
	if ( 'seo_social' === $key ) {
		$v = preg_replace( '#tiktok\.com/@stateartpk\b#', 'tiktok.com/@stateartpakistan', (string) $v );
	}
	// A value saved before the copy changed, still equal to an old default, follows the new default.
	$legacy = array(
		'intro_title' => array( 'Unlock the potential of your brand. We build brands people trust.' ),
		'intro_text'  => array( "Strategy-first branding, creative, media and production.\nFrom the first idea to the final print, all under one roof." ),
		'proof_title' => array( "Built with values.\nTrusted for 16+ years." ),
		'faq'         => array( str_replace( 'Our Client Servicing team calls you back within 120 minutes with an estimated quote based on your brief.', 'Our client servicing team replies with a quote.', $f['faq'][3] ), str_replace( 'Our clients include Toppy, OZ Developers, KFC and the Government of Punjab.', 'Over 16 years we have worked with 100+ brands across 25+ industries.', $f['faq'][3] ) ),
		'ticker_1'    => array( 'Stateart is the brand, creative & media studio in Lahore' ),
		'solutions_title' => array( "Full suite of brand\nand creative solutions" ),
	);
	static $legacy_json = null;
	if ( null === $legacy_json ) {
		// Old defaults (the agency mock content replaced in 1.17.0), as saved before the real client work went in.
		$legacy_json = json_decode( (string) file_get_contents( get_template_directory() . '/assets/data/legacy.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$legacy_json = is_array( $legacy_json ) ? $legacy_json : array();
	}
	if ( isset( $legacy_json[ $key ] ) ) {
		$legacy[ $key ] = array_merge( $legacy[ $key ] ?? array(), $legacy_json[ $key ] );
	}
	if ( isset( $legacy[ $key ], $f[ $key ] ) && is_string( $v ) && 'image' === $f[ $key ][2] ) {
		// An image still pointing at an old default file (theme copy or Media Library copy) follows the new default.
		foreach ( $legacy[ $key ] as $old ) {
			$tail = basename( $old );
			if ( $v && $tail && ( substr( $v, -strlen( $old ) ) === $old || false !== strpos( $v, 'stateart-' . str_replace( '/', '-', $old ) ) || substr( $v, -strlen( $tail ) ) === $tail ) ) {
				$v = $f[ $key ][3];
				break;
			}
		}
	} elseif ( isset( $legacy[ $key ], $f[ $key ] ) && is_string( $v ) ) {
		$norm = preg_replace( '/\s+/', ' ', trim( str_replace( array( '&amp;', '<br>' ), array( '&', ' ' ), $v ) ) );
		foreach ( $legacy[ $key ] as $old ) {
			if ( preg_replace( '/\s+/', ' ', trim( $old ) ) === $norm ) {
				$v = $f[ $key ][3];
				break;
			}
		}
	}
	// Keep the two company pages independent of the homepage and respect saved Customizer values.
	if ( did_action( 'wp' ) && isset( $f[ $key ] ) && $v === $f[ $key ][3] && is_page( array( 'about', 'how-we-work' ) ) ) {
		static $company_copy = array(
			'about' => array(
				'intro_kicker' => 'Our agency',
				'intro_title' => 'An advertising and media agency in Lahore.',
				'intro_text' => 'Since 2006, Stateart has worked with more than 3,000 clients across Pakistan, including KFC, Pepsi and the Government of Punjab.' . "\n" . 'We plan campaigns around the people you want to reach. Our designers adapt the same idea for a phone screen, a roadside billboard or a shop window.' . "\n" . 'Our Lahore workshop prints and builds the displays. Our crews install them on site.',
				'proof_title' => 'Our work in Pakistan.' . "\n" . 'What you can expect.',
				'proof_2_title' => 'Stateart at a glance',
				'proof_2_items' => 'Serving clients since | 2006' . "\n" . 'Clients served | 3k+' . "\n" . 'Studio and workshop | Lahore' . "\n" . 'Point of contact | One',
				'proof_3_title' => 'Working with us',
				'proof_3_items' => 'We agree on the audience, goal and launch date. | A clear brief' . "\n" . 'You see media and production costs separately. | An itemised estimate' . "\n" . 'You approve the design before we make it. | Your sign-off' . "\n" . 'We check dimensions and materials against the approved artwork. | Production checks' . "\n" . 'Our crew shares photos of the finished installation. | A record of the work',
				'cta_title' => 'Have a campaign in mind?' . "\n" . 'Let’s talk.',
			),
			'how-we-work' => array(
				'proof_title' => 'A shop opening' . "\n" . 'in Lahore.',
				'proof_1_title' => 'The launch plan',
				'proof_1_items' => 'Set the goal | Bring nearby shoppers in on opening day' . "\n" . 'Pick the locations | Choose screens along the main approach road' . "\n" . 'Make the offer clear | Show the opening date, offer and address' . "\n" . 'Prepare the shopfront | Print window graphics and fit the sign' . "\n" . 'Check the launch | Confirm screen timings and photograph the storefront',
				'proof_2_title' => 'What shoppers see',
				'proof_2_items' => 'Social ads | Date' . "\n" . 'Roadside screens | Route' . "\n" . 'Shopfront sign | Name' . "\n" . 'Window graphics | Offer',
				'cta_title' => 'What are you launching?' . "\n" . 'Tell us about it.',
			),
		);
		$page_slug = get_queried_object()->post_name;
		return $company_copy[ $page_slug ][ $key ] ?? $v;
	}
	// Homepage copy only. Preserve saved Customizer edits and the defaults used by inner pages.
	if ( did_action( 'wp' ) && is_front_page() && isset( $f[ $key ] ) && $v === $f[ $key ][3] ) {
		static $home_copy = array(
			'hero_tagline' => 'Advertising & Media Agency',
			'hero_title' => 'From Creative Strategy' . "\n" . 'to Real-World Execution.',
			'hero_link' => 'Meet Stateart',
			'ticker_1' => 'Campaign strategy. Media planning.',
			'ticker_2' => 'Design. Print. Install.',
			'intro_kicker' => 'Our agency',
			'intro_title' => 'One campaign, from screen to street.',
			'intro_text' => 'Stateart is an advertising and media agency in Lahore. We’ve worked with brands across Pakistan since 2006.' . "\n" . 'For a product launch, we plan where to reach your customers and adapt one idea for social ads, billboards and shop displays.' . "\n" . 'Our team designs, prints, builds and installs the displays. Our clients include KFC, Pepsi, Toppy and the Government of Punjab.',
			'proof_title' => 'How we run a campaign.' . "\n" . 'From brief to launch.',
			'proof_1_items' => '01 Campaign brief | Audience, goals and budget' . "\n" . '02 Media plan | Channels, locations and dates' . "\n" . '03 Creative approval | Message, copy and artwork' . "\n" . '04 Ad production | Film, print and fabrication' . "\n" . '05 Launch and checks | Check placements and installations',
			'solutions_title' => 'What does your' . "\n" . 'campaign need?',
			'cta_title' => 'Planning a campaign?' . "\n" . 'Let’s talk.',
		);
		if ( isset( $home_copy[ $key ] ) ) {
			return $home_copy[ $key ];
		}
		if ( 'faq' === $key ) {
			$answers = array(
				'What does Stateart do?' => 'What does Stateart do? | Stateart plans advertising campaigns, develops the creative idea and produces the ads. We also book billboards, digital screen slots and newspaper ads, and run roadshows and product sampling.',
				'Do you design and produce in-house?' => 'Which services do you handle in-house? | Our Lahore team handles design, printing, fabrication and installation. We work with specialist partners on paid search and social ads, social media management, market research, SEO and animation.',
				'What signage do you make?' => 'Do you produce TV and digital commercials? | Yes. We produce commercials for television and digital platforms. We do not plan or buy TV or radio airtime.',
				'How do I get a quote?' => 'What should I include in a campaign brief? | Tell us what you’re promoting, who you want to reach, the cities you have in mind and your launch date. Include a budget range if you have one. We’ll use it to recommend media and estimate production costs.',
			);
			$rows = stateart_lines( $v );
			foreach ( $rows as $i => $row ) {
				$question = trim( explode( '|', $row, 2 )[0] );
				$rows[ $i ] = $answers[ $question ] ?? $row;
			}
			return implode( "\n", $rows );
		}
	}
	if ( 'email' === $key && ! $v ) {
		$v = stateart_domain_email();
	}
	return $v;
}

/** Escaped text with new lines turned into <br>. */
function stateart_br( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', trim( (string) $text ) );
	return implode( '<br>', array_map( 'esc_html', $lines ) );
}

/** Non-empty lines of a textarea. */
function stateart_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/** "Label | Value" lines as pairs. */
function stateart_pairs( $text ) {
	$out = array();
	foreach ( stateart_lines( $text ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = array( $parts[0], $parts[1] ?? '' );
	}
	return $out;
}

/** A value that counts up when it is a number with an optional suffix, like 16+. */
function stateart_count_attr( $value ) {
	if ( preg_match( '/^(\d+)(\D{0,3})$/', trim( $value ), $m ) ) {
		return ' data-count="' . esc_attr( $m[1] ) . '" data-suffix="' . esc_attr( $m[2] ) . '"';
	}
	return '';
}

/** Section links work from any page. */
function stateart_home() {
	return is_front_page() ? '' : esc_url( home_url( '/' ) );
}

/** Formspree endpoint, or a placeholder that makes the form open the email app. */
function stateart_form_action() {
	$id = trim( (string) stateart_mod( 'form_id' ) );
	if ( $id ) {
		return 'https://formspree.io/f/' . rawurlencode( $id );
	}
	$cf7 = function_exists( 'stateart_cf7_id' ) ? stateart_cf7_id() : 0;
	if ( $cf7 ) {
		return rest_url( 'contact-form-7/v1/contact-forms/' . $cf7 . '/feedback' );
	}
	return stateart_brief_endpoint();
}

/** Published posts of a type, in menu order. */
function stateart_posts( $type ) {
	return get_posts(
		array(
			'post_type'        => $type,
			'post_status'      => 'publish',
			'numberposts'      => 300,
			'orderby'          => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'suppress_filters' => false,
		)
	);
}

/** Portfolio cards: from the Projects menu, or the theme defaults. */
function stateart_projects() {
	$posts = stateart_posts( 'sa_project' );
	if ( ! $posts ) {
		return array_map(
			function ( $p ) {
				$p['image'] = stateart_asset( $p['image'] );
				return $p;
			},
			stateart_defaults()['projects']
		);
	}
	$out = array();
	foreach ( $posts as $p ) {
		$name  = get_post_meta( $p->ID, 'sa_name', true );
		$out[] = array(
			'headline'    => get_the_title( $p ),
			'size'        => get_post_meta( $p->ID, 'sa_size', true ) ? get_post_meta( $p->ID, 'sa_size', true ) : 'short',
			'image'       => $name === 'Alfa OZ Sports' ? stateart_asset('img/studies/alfa-oz-sports-1.webp') : (string) get_the_post_thumbnail_url( $p, 'large' ),
			'label'       => get_post_meta( $p->ID, 'sa_label', true ),
			'name'        => $name,
			'kind'        => get_post_meta( $p->ID, 'sa_kind', true ),
			'popup_title' => get_post_meta( $p->ID, 'sa_popup_title', true ) ? get_post_meta( $p->ID, 'sa_popup_title', true ) : $name,
			'description' => wp_strip_all_tags( $p->post_content ),
		);
	}
	return $out;
}

/** Client logos and the big client index. */
function stateart_client_artwork( $name, $fallback ) {
	$logos = array(
		'Kingdom Group' => 'kingdom-group-1.webp',
		'Muhafiz City' => 'muhafiz-city-1.webp',
		'Onic' => 'onic-1.webp',
		'Government of Punjab' => 'punjab-government-12.webp',
		'Socioon' => 'socioon-1.webp',
		'Team 99' => 'team-99-1.webp',
		'Team 9' => 'team-99-1.webp',
		'Technoor' => 'technoor-1.webp',
		'Victoria’s' => 'victorias-coffee-1.webp',
		'Victoria’s Coffee' => 'victorias-coffee-1.webp',
		'Wise Market' => 'wise-market-1.webp',
		'Savour Foods' => 'savour-foods-1.webp',
		'Pearl-Continental' => 'pearl-continental-1.webp',
	);
	return isset( $logos[ $name ] ) ? 'img/studies/' . $logos[ $name ] : $fallback;
}

/** Case study URL for a client name, or '' when no case study exists. */
function stateart_client_case_url( $name ) {
	$slug = sanitize_title( in_array( $name, array( 'Government of Punjab' ), true ) ? 'Punjab Government' : $name );
	return stateart_case( $slug ) ? stateart_case_url( $slug ) : '';
}

function stateart_clients() {
	$posts = stateart_posts( 'sa_client' );
	$d     = stateart_defaults();
	if ( ! $posts ) {
		return array(
			'logos' => array_map(
				function ( $c ) {
					return array( 'src' => stateart_asset( stateart_client_artwork( $c['name'], $c['logo'] ) ), 'name' => $c['name'] );
				},
				$d['clients']
			),
			'index' => array_map(
				function ( $c ) {
					if ( 'Rogers' === $c['name'] ) { $c['image'] = 'img/studies/rogers-4.webp'; }
					if ( 'OneAir' === $c['name'] ) { $c['image'] = 'img/studies/oneair-4.webp'; }
					$c['image'] = stateart_asset( 'Krusteez' === $c['name'] ? 'img/studies/krusteez-1.webp' : $c['image'] );
					$c['url']   = stateart_client_case_url( $c['name'] );
					return $c;
				},
				$d['index']
			),
		);
	}
	$logos = array();
	$index = array();
	foreach ( $posts as $p ) {
		$logo = (string) get_the_post_thumbnail_url( $p, 'medium' );
		if ( $art = stateart_client_artwork( get_the_title( $p ), '' ) ) {
			$logo = stateart_asset( $art );
		}
		if ( $logo ) {
			$logos[] = array( 'src' => $logo, 'name' => 'Team 9' === get_the_title( $p ) ? 'Team 99' : get_the_title( $p ) );
		}
		if ( get_post_meta( $p->ID, 'sa_in_index', true ) ) {
			$hover   = get_post_meta( $p->ID, 'sa_hover', true );
			if ( 'OZ Developers (Bahria Sky)' === get_the_title( $p ) ) { $hover = stateart_asset( 'img/studies/oz-developers-bahria-sky-2.webp' ); }
			if ( 'OZ Developers' === get_the_title( $p ) ) { $hover = stateart_asset( 'img/studies/oz-developers-4.webp' ); }
			if ( in_array( get_the_title( $p ), ['Government of Punjab','Punjab Government'], true ) ) { $hover = stateart_asset( 'img/studies/punjab-government-2.webp' ); }
			if ( 'Shah Noor Developers' === get_the_title( $p ) ) { $hover = stateart_asset( 'img/studies/shah-noor-developers-1.webp' ); }
			if ( 'Sparco Tower' === get_the_title( $p ) ) { $hover = stateart_asset( 'img/studies/sparco-tower-1.webp' ); }
			if ( 'Starline' === get_the_title( $p ) ) { $hover = stateart_asset( 'img/studies/starline-1.webp' ); }
			if ( 'The Pearl Mall' === get_the_title( $p ) ) { $hover = stateart_asset( 'img/studies/the-pearl-mall-1.webp' ); }
			if ( 'Toppy' === get_the_title( $p ) ) { $hover = stateart_asset( 'img/studies/toppy-2.webp' ); }
			if ( 'Rogers' === get_the_title( $p ) ) { $hover = stateart_asset( 'img/studies/rogers-4.webp' ); }
			if ( 'OneAir' === get_the_title( $p ) ) { $hover = stateart_asset( 'img/studies/oneair-4.webp' ); }
			$short   = get_post_meta( $p->ID, 'sa_index_name', true );
			$index[] = array(
				'order'    => (int) get_post_meta( $p->ID, 'sa_index_order', true ),
				'name'     => $short ? $short : get_the_title( $p ),
				'sector'   => 'Shah Noor Developers' === get_the_title( $p ) ? 'Branding and site helmets' : get_post_meta( $p->ID, 'sa_sector', true ),
				'location' => get_post_meta( $p->ID, 'sa_location', true ),
				'image'    => 'Krusteez' === get_the_title( $p ) ? stateart_asset( 'img/studies/krusteez-1.webp' ) : ( $hover ? $hover : $logo ),
				'url'      => stateart_client_case_url( get_the_title( $p ) ),
			);
		}
	}
	usort(
		$index,
		function ( $a, $b ) {
			return $a['order'] <=> $b['order'];
		}
	);
	return array( 'logos' => $logos, 'index' => $index );
}

/** Solution packages grouped by tab. */
function stateart_packages() {
	// The service packs follow the service pages (assets/data/services.json), grouped by tab.
	$icons = array( 'a', 'b', 'c' );
	$out   = array();
	foreach ( stateart_services() as $sv ) {
		$g = ! empty( $sv['group'] ) ? $sv['group'] : 'print';
		$n = isset( $out[ $g ] ) ? count( $out[ $g ] ) : 0;
		$out[ $g ][] = array(
			'i'   => $icons[ $n % 3 ],
			't'   => $sv['name'],
			's'   => implode( ', ', array_slice( $sv['tags'], 0, 2 ) ),
			'd'   => $sv['lead'],
			'box' => $sv['items'],
			'p'   => $sv['process'],
			'u'   => $sv['url'],
		);
	}
	return $out;
}

/** Everything the front-page script renders. */
function stateart_script_data() {
	$clients  = stateart_clients();
	$projects = array();
	foreach ( stateart_projects() as $i => $p ) {
		if ( 'Shah Noor Developers' === $p['name'] ) {
			$p['description'] = 'Logo artwork and branded white and yellow site helmets for Shah Noor Developers.';
		}
		$projects[ 'p' . $i ] = array( $p['kind'], $p['popup_title'], $p['description'] );
	}
	return array(
		'logos'      => $clients['logos'],
		'index'      => $clients['index'],
		'industries' => stateart_lines( stateart_mod( 'industries' ) ),
		'packs'      => stateart_packages(),
		'projects'   => $projects,
		'email'      => stateart_mod( 'email' ),
	);
}

/** "Brief us" opens the brief drawer, on every page. */
/** Booking link (empty string when not set). */
function stateart_booking_url() {
	$u = trim( (string) stateart_mod( 'booking_url' ) );
	return preg_match( '#^https://#i', $u ) ? $u : '';
}

/** "Book a call" link; $class lets each place style it. */
function stateart_booking_link( $class = 'u', $inner = '' ) {
	$u = stateart_booking_url();
	if ( ! $u ) {
		return;
	}
	$label = (string) stateart_mod( 'booking_label' );
	echo '<a class="' . esc_attr( $class ) . '" href="' . stateart_home() . '#book">' . ( $inner ? $inner : esc_html( $label ) ) . '</a>';
}

/** WhatsApp number for every chat link, digits only. Set it in Customize > 14. Footer. */
function stateart_wa_number() {
	return preg_replace( '/\D/', '', (string) stateart_mod( 'person_whatsapp' ) ) ?: '923286132802';
}

function stateart_whatsapp_link( $class, $label ) {
	$number = preg_replace( '/\D/', '', (string) stateart_mod( 'person_whatsapp' ) );
	if ( ! $number ) {
		return;
	}
	$text = (string) stateart_mod( 'person_whatsapp_text' );
	if ( in_array( $number, array( '923286132802', '923117778601' ), true ) ) $text = ( trim( $text ) ?: 'Hi' ) . ' [SA:website]';
	$url = 'https://wa.me/' . $number . '?text=' . rawurlencode( $text );
	?>
	<a class="<?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $label ); ?>"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 0 0 4.74 1.21h.01c5.46 0 9.91-4.45 9.91-9.91A9.85 9.85 0 0 0 12.04 2zm0 18.15h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.23 8.23 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.25-8.24a8.24 8.24 0 0 1 8.24 8.25c0 4.54-3.7 8.23-8.24 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.87.85-.87 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"/></svg></a>
	<?php
}

function stateart_brief_button() {
	echo '<button type="button" class="nav-brief" data-brief aria-label="' . esc_attr__( 'Get a quote', 'stateart' ) . '" aria-haspopup="dialog" aria-controls="brief-dialog"><span class="u">' . esc_html__( 'Get a quote', 'stateart' ) . '</span><span class="arrow-circle" aria-hidden="true">→</span></button>'; // phpcs:ignore WordPress.Security.EscapeOutput
}


/** Social profile icons from Customize > SEO and AI search > Profile links. */
function stateart_social_links( $class = 'social' ) {
	$nets = array(
		'facebook.com'  => array( 'Facebook', '<path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21z"/>' ),
		'x.com'         => array( 'X', '<path d="M17.8 3.5h3l-6.6 7.5 7.8 9.5h-6.1l-4.8-5.9-5.5 5.9H2.6l7-7.9L2.2 3.5h6.2l4.3 5.4zm-1 15.3h1.7L7.3 5.1H5.5z"/>' ),
		'twitter.com'   => array( 'X', '<path d="M17.8 3.5h3l-6.6 7.5 7.8 9.5h-6.1l-4.8-5.9-5.5 5.9H2.6l7-7.9L2.2 3.5h6.2l4.3 5.4zm-1 15.3h1.7L7.3 5.1H5.5z"/>' ),
		'linkedin.com'  => array( 'LinkedIn', '<path d="M4.5 9h3v11h-3zM6 3.8a1.8 1.8 0 1 1 0 3.6 1.8 1.8 0 0 1 0-3.6zM10 9h2.9v1.5c.4-.8 1.4-1.7 3-1.7 3.1 0 3.7 2 3.7 4.7V20h-3v-5.8c0-1.4 0-3.1-1.9-3.1s-2.2 1.5-2.2 3V20h-3z"/>' ),
		'youtube.com'   => array( 'YouTube', '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8c1.6.4 7.8.4 7.8.4s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3z"/>' ),
		'tiktok.com'    => array( 'TikTok', '<path d="M14 2h3c.2 3.3 2.1 5.2 5 5.5v3.6a9 9 0 0 1-5-1.6V16a7 7 0 1 1-8-6.9v3.8A3.3 3.3 0 1 0 13.2 16V2z"/>' ),
		'pinterest.com' => array( 'Pinterest', '<path d="M12.4 2C6.9 2 3.8 5.8 3.8 9.3c0 2.4.9 4.5 2.8 5.3.4.2.6 0 .7-.3l.3-1.3c.1-.3 0-.5-.2-.7-.6-.7-1-1.6-1-2.8 0-3.4 2.5-5.5 5.8-5.5 3 0 5.2 1.9 5.2 4.9 0 3.6-1.6 6.1-3.9 6.1-1.3 0-2.2-1-1.9-2.3.4-1.5 1.1-3.1 1.1-4.2 0-.9-.5-1.7-1.6-1.7-1.3 0-2.3 1.3-2.3 3 0 1 .4 1.8.4 1.8l-1.5 6.3c-.3 1.4-.1 3.3 0 4.1.1.2.3.2.4 0 .5-.6 1.6-2.1 2-3.5l.8-3.1c.5 1 1.8 1.7 3.1 1.7 3.9 0 6.4-3.6 6.4-8.4 0-3.5-3.1-6.7-8-6.7z"/>' ),
		'instagram.com' => array( 'Instagram', '<path d="M12 7.3a4.7 4.7 0 1 0 0 9.4 4.7 4.7 0 0 0 0-9.4zm0 7.7a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm6-7.9a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0zM12 4.6c2.4 0 2.7 0 3.6.1 2.4.1 3.6 1.3 3.7 3.7.1.9.1 1.2.1 3.6s0 2.7-.1 3.6c-.1 2.4-1.3 3.6-3.7 3.7-.9.1-1.2.1-3.6.1s-2.7 0-3.6-.1c-2.4-.1-3.6-1.3-3.7-3.7-.1-.9-.1-1.2-.1-3.6s0-2.7.1-3.6C4.8 6 6 4.8 8.4 4.7c.9-.1 1.2-.1 3.6-.1zM12 3c-2.4 0-2.8 0-3.7.1C5.1 3.2 3.2 5 3.1 8.3 3 9.2 3 9.6 3 12s0 2.8.1 3.7c.1 3.2 2 5.1 5.2 5.2.9.1 1.3.1 3.7.1s2.8 0 3.7-.1c3.2-.1 5.1-2 5.2-5.2.1-.9.1-1.3.1-3.7s0-2.8-.1-3.7C20.8 5.1 18.9 3.2 15.7 3.1 14.8 3 14.4 3 12 3z"/>' ),
	);
	$out = '';
	foreach ( stateart_lines( stateart_mod( 'seo_social' ) ) as $url ) {
		$url  = esc_url( trim( $url ) );
		$host = preg_replace( '/^www\./', '', (string) wp_parse_url( $url, PHP_URL_HOST ) );
		if ( ! $url || empty( $nets[ $host ] ) ) {
			continue;
		}
		$n    = $nets[ $host ];
		$out .= '<li><a href="' . $url . '" target="_blank" rel="noopener me" aria-label="' . esc_attr( sprintf( /* translators: %s: network name */ __( 'Stateart on %s', 'stateart' ), $n[0] ) ) . '"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">' . $n[1] . '</svg></a></li>';
	}
	return $out ? '<ul class="' . esc_attr( $class ) . '">' . $out . '</ul>' : '';
}
