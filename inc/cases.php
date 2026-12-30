<?php
/**
 * Case study pages: /case-studies/ (list) and /case-studies/<slug>/ (one project).
 * Content comes from the Projects menu (fields in the "Case study page" box), or the theme defaults.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/case-service-links.php';

/** Address of the case studies list. */
function stateart_cases_url() {
	return get_option( 'permalink_structure' ) ? home_url( '/case-studies/' ) : add_query_arg( 'sa_cases', '1', home_url( '/' ) );
}

/** Address of one case study page. */
function stateart_case_url( $slug ) {
	return get_option( 'permalink_structure' ) ? home_url( '/case-studies/' . rawurlencode( $slug ) . '/' ) : add_query_arg( 'sa_case', rawurlencode( $slug ), home_url( '/' ) );
}

/** Text with one "Label: value" (or "Label | value") per line, as pairs. */
function stateart_case_pairs( $text, $sep = ':' ) {
	$out = array();
	foreach ( stateart_lines( $text ) as $line ) {
		$bits  = explode( $sep, $line, 2 );
		$out[] = array( trim( $bits[0] ), trim( $bits[1] ?? '' ) );
	}
	return $out;
}

/** "40+ | stationery items" lines as array( number, suffix, label ). */
function stateart_case_stats( $text ) {
	$out = array();
	foreach ( stateart_case_pairs( $text, '|' ) as $p ) {
		if ( preg_match( '/^([\d.,]+)\s*(.*)$/u', $p[0], $m ) ) {
			$out[] = array( $m[1], $m[2], $p[1] );
		} else {
			$out[] = array( $p[0], '', $p[1] );
		}
	}
	return $out;
}

/** One default project (from assets/data/defaults.json) as a case study. */
function stateart_case_from_default( $p ) {
	$c = $p['case'];
	return array(
		'slug'      => $p['slug'],
		'name'      => $p['name'],
		'short'     => $c['short'],
		'label'     => $p['label'],
		'group'     => $p['group'],
		'size'      => $p['size'],
		'headline'  => $p['headline'],
		'kind'      => $p['kind'],
		'image'     => $p['image'] ? stateart_asset( $p['image'] ) : '',
		'title_k'   => $c['title_k'],
		'title'     => $c['title'],
		'tags'      => $c['tags'],
		'cover'     => stateart_asset( $c['cover'] ),
		'statement' => $c['statement'],
		'lead'      => $c['lead'],
		'intro'     => $c['intro'],
		'facts'     => $c['facts'],
		'sections'  => array_map(
			function ( $s ) {
				return array( $s['h'], $s['p'] );
			},
			$c['sections']
		),
		'images'    => array_map( 'stateart_asset', array( $c['wide1'], $c['pair'][0], $c['pair'][1], $c['wide2'] ) ),
		'outcome'   => $c['outcome'],
		'stats'     => $c['stats'],
		'gallery'   => $c['gallery'] ?? array(),
		'credits'   => $c['credits'],
	);
}

/** All case studies, in card order, keyed by slug. */
function stateart_cases() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$defs   = array();
	$byname = array();
	foreach ( stateart_defaults()['projects'] as $p ) {
		$defs[ $p['slug'] ]                  = stateart_case_from_default( $p );
		$byname[ strtolower( $p['name'] ) ] = $p['slug'];
	}
	$posts = stateart_posts( 'sa_project' );
	$cache = array();
	if ( ! $posts ) {
		$cache = $defs;
	} else {
		$blank = array(
			'short' => '', 'label' => '', 'group' => 'branding', 'size' => 'short', 'headline' => '', 'kind' => '', 'image' => '', 'title_k' => '', 'title' => '', 'tags' => array(), 'cover' => '',
			'statement' => '', 'lead' => '', 'intro' => '', 'facts' => array(), 'sections' => array( array( '', '' ), array( '', '' ), array( '', '' ), array( '', '' ) ), 'images' => array( '', '', '', '' ),
			'outcome' => '', 'stats' => array(), 'credits' => array(), 'gallery' => array(),
		);
		foreach ( $posts as $post ) {
			$m    = function ( $k ) use ( $post ) {
				return trim( (string) get_post_meta( $post->ID, $k, true ) );
			};
			$name = $m( 'sa_name' ) ? $m( 'sa_name' ) : get_the_title( $post );
			$dk   = $byname[ strtolower( $name ) ] ?? '';
			$c    = $dk ? $defs[ $dk ] : $blank;
			$slug = sanitize_title( $m( 'sa_slug' ) ? $m( 'sa_slug' ) : ( $dk ? $dk : $name ) );
			while ( isset( $cache[ $slug ] ) ) {
				$slug .= '-2';
			}
			$thumb          = (string) get_the_post_thumbnail_url( $post, 'full' );
			$c['slug']      = $slug;
			$c['name']      = $name;
			$c['headline']  = get_the_title( $post );
			$c['size']      = $m( 'sa_size' ) ? $m( 'sa_size' ) : $c['size'];
			$c['label']     = $m( 'sa_label' ) ? $m( 'sa_label' ) : $c['label'];
			$c['kind']      = $m( 'sa_kind' ) ? $m( 'sa_kind' ) : $c['kind'];
			$c['image']     = $thumb ? $thumb : $c['image'];
			$c['short']     = $c['short'] ? $c['short'] : $name;
			$c['group']     = $m( 'sa_group' ) ? $m( 'sa_group' ) : $c['group'];
			$intro          = trim( wp_strip_all_tags( $post->post_content ) );
			$c['intro']     = $intro ? $intro : $c['intro'];
			$c['title_k']   = $m( 'sa_title_k' ) ? $m( 'sa_title_k' ) : ( $c['title_k'] ? $c['title_k'] : $name . ',' );
			$c['title']     = $m( 'sa_title' ) ? $m( 'sa_title' ) : ( $c['title'] ? $c['title'] : lcfirst( $c['headline'] ) );
			$c['cover']     = $m( 'sa_cover' ) ? $m( 'sa_cover' ) : ( $c['cover'] ? $c['cover'] : $thumb );
			foreach ( array( 'statement', 'lead', 'outcome' ) as $k ) {
				$c[ $k ] = $m( 'sa_' . $k ) ? $m( 'sa_' . $k ) : $c[ $k ];
			}
			if ( $m( 'sa_tags' ) ) {
				$c['tags'] = array_values( array_filter( array_map( 'trim', explode( ',', $m( 'sa_tags' ) ) ), 'strlen' ) );
			}
			if ( $m( 'sa_facts' ) ) {
				$c['facts'] = stateart_case_pairs( $m( 'sa_facts' ) );
			}
			if ( $m( 'sa_credits' ) ) {
				$c['credits'] = stateart_case_pairs( $m( 'sa_credits' ) );
			}
			if ( $m( 'sa_stats' ) ) {
				$c['stats'] = stateart_case_stats( $m( 'sa_stats' ) );
			}
			$titles = array( 'The challenge', 'Our approach', '', '' );
			foreach ( array( 1, 2, 3, 4 ) as $n ) {
				$h = $m( "sa_s{$n}_title" );
				$p = $m( "sa_s{$n}_text" );
				$c['sections'][ $n - 1 ] = array( $h ? $h : ( $c['sections'][ $n - 1 ][0] ? $c['sections'][ $n - 1 ][0] : $titles[ $n - 1 ] ), $p ? $p : $c['sections'][ $n - 1 ][1] );
			}
			$imgs = stateart_lines( $m( 'sa_images' ) );
			foreach ( array( 0, 1, 2, 3 ) as $n ) {
				if ( ! empty( $imgs[ $n ] ) ) {
					$c['images'][ $n ] = esc_url_raw( $imgs[ $n ] );
				} elseif ( ! $c['images'][ $n ] && empty( $c['gallery'] ) ) {
					$c['images'][ $n ] = $c['cover'];
				}
			}
			$cache[ $slug ] = $c;
		}
	}
	// Older WordPress installs may still have the legacy project slug.
	if ( ! isset( $cache['oz-developers-bahria-sky'] ) && isset( $defs['oz-developers-bahria-sky'] ) ) {
		$cache['oz-developers-bahria-sky'] = $defs['oz-developers-bahria-sky'];
	}
	$portfolio = stateart_portfolio();
	foreach ( $portfolio['media'] as $item ) {
		if ( isset( $item['case'], $cache[ $item['case'] ] ) && ! isset( $portfolio['stories'][ $item['case'] ] ) ) {
			$cache[ $item['case'] ]['gallery'][] = $item;
		}
	}
	foreach ( $portfolio['stories'] as $slug => $story ) {
		if ( isset( $cache[ $slug ] ) ) {
			continue;
		}
		$gallery = array_map( function ( $id ) use ( $portfolio ) {
			return $portfolio['media'][ $id ];
		}, $story['media'] );
		$services = array_intersect_key( stateart_services(), array_flip( array_column( $gallery, 'service' ) ) );
		$tags = array_column( $services, 'name' );
		$cover = stateart_asset( 'img/work/' . $gallery[0]['src'] . '.webp' );
		$cache[ $slug ] = array(
			'slug' => $slug, 'name' => $story['name'], 'short' => $story['name'],
			'headline' => $story['headline'], 'lead' => $story['lead'],
			'label' => implode( ' & ', $tags ), 'kind' => $tags[0], 'tags' => $tags,
			'group' => $story['group'], 'size' => 'short', 'cover' => $cover,
			'image' => $cover, 'gallery' => $gallery, 'related_services' => array_keys( $services ),
		);
	}
    $studies = json_decode(file_get_contents(get_template_directory().'/assets/data/studies.json'), true);
    $titles = [
      'lahore-photo-album'=>['A mosque on the cover and inside the album','Album design concept','print'],
      'commemorative-medallions'=>['Lettering on oval and round medals','Commemorative awards','print'],
      'ebd-retreat'=>['Unwrapping silk, layer by layer','Packaging concept','build'],
      'forman-christian-college'=>['A college crest on paper and cloth','Stationery concept','build'],
      'fwo'=>['A roadside turn and the 55th Raising Day','Signage','signage'],
      'genseb'=>['Silk face mask packaging in black and red','Packaging concept','build'],
      'getgroup'=>['From a business card to a reception wall','Branding concept','build'],
      'cdb-properties'=>['Three illuminated signs on one office frontage','Signage concept','signage'],
      'ceylon-city-mart'=>['Six departments on one roadside sign','Signage concept','signage'],
      'coca-cola'=>['A festive gateway above the street','Outdoor advertising concept','signage'],
      'lahore-sky-exhibition'=>['An exhibition stand for Lahore Sky','Exhibition concept','events'],
      'gold-arena-jewellers'=>['Illuminated lettering above a jewellery window','Signage concept','signage'],
      'golden-kebab'=>['A restaurant identity from the street to the counter','Branding concept','build'],
      'gree'=>['Screen and LED lighting for GREE Partner Prestige 2025','Screen, LED lighting and panel','events'],
      'gsk'=>['Two product displays on one GSK stand','Exhibition stand concept','events'],
      'h2o-water'=>['From a blue logo to a bottle label','Branding and packaging concept','branding'],
      'haier'=>['Leading Together at Haier Brand Seminar 2025','Event stage and screens','events'],
      'hari-bhavanam'=>['Hari Bhavanam from roadside to restaurant','Signage and shopfront concepts','signage'],
      'hero'=>['HERO Special keyrings in red and white','Corporate gift concepts','build'],
      'honda'=>['The Honda HR-V e:HEV reveal','Vehicle launch stage concept','events'],
      'horwin'=>['Horwin on stage, from the front row to the back','Event stage and signage concept','events'],
      'hush-puppies'=>['A storefront sign and a changing sale screen','Retail signage and digital display','signage'],
      'hydro-water'=>['Water filters on display in two spaces','Display stand and showroom','build'],
      'islamabad-golf-city'=>['Pennants and illuminated displays','Outdoor advertising','signage'],
      'johnny-and-jugnu'=>['Around the Johnny & Jugnu fries bucket','Round food packaging concept','build'],
      'kfc'=>['The KFC drive-thru sign from the road','Illuminated drive-thru signage','signage'],
      'kingdom-group'=>['A crown on paper and stone','Branding concept','build'],
      'krusteez'=>['From the Krusteez shop sign to the takeaway bag','Restaurant branding concept','build'],
      'ucp'=>['An Instagram swing and cloud photo booth for UCP','Instagram event display','events'],
      'lahore-sialkot-motorway'=>['Lahore Sialkot Motorway plaque and toll plaza decor','Plaque and event decor','events'],
      'lakedo'=>['An eight-sheet pack from shelf to opening','Dust sheet packaging','build'],
      'lujo-home'=>['Unboxing a mulberry silk pillowcase','Silk pillowcase packaging','build'],
      'make-up-shake-up'=>['A yellow sign above a cosmetics shop window','Shopfront signage','signage'],
      'marcu-bakery'=>['A roadside bakery sign with a left turn','Bakery signage','signage'],
      'maven'=>['A stage built around the Maven name','Event stage concept','events'],
      'metco'=>['From cable catalogue to workwear','Print and workwear concepts','build'],
      'miraas'=>['From the Miraas entrance to the dining room','Restaurant interiors and signage','signage'],
      'muhafiz-city'=>['The Muhafiz City emblem on paper and at reception','Branding concept','build'],
      'munchie-chicken'=>['An illuminated sign at the order counter','Counter signage','signage'],
      'ninety-flags'=>['Four outdoor flags for Ninety','Outdoor flag concepts','signage'],
      'noor-garden'=>['Noor Garden from entry pass to illuminated display','Print and signage','build'],
      'oneair'=>['OneAir desk calendar and memo organiser','Corporate stationery','build'],
      'onic'=>['Onic wordmark in colour, monochrome and letterpress','Wordmark in print','build'],
      'oz-developers'=>['Lahore Sky across four display formats','Models and campaign displays','build'],
      'paccora'=>['Paccora presentation boxes','Packaging','build'],
      'rumi-sultan'=>['Rumi Sultan outdoor sign','Outdoor signage','signage'],
      'toppy'=>['Toppy outdoor sign','Outdoor signage','signage'],
      'park-and-drink'=>['Park and Drink roadside juice bar sign','Roadside signage','signage'],
      'huashu-chinatown'=>['Showroom groundbreaking and cooperation signing','Event branding','events'],
      'pearl-continental'=>['The Pearl-Continental monogram in four print treatments','Monogram in print','build'],
      'pepsi'=>['Pepsi on a vertical display and a presentation box','Digital signage and packaging','signage'],
      'punjab-government'=>['Punjab Government roadside signs and Ramadan lighting','Outdoor signage and festive lighting','signage'],
      'reidius-technologies'=>['Reidius Technologies from business card to reception wall','Brand identity and signage','build'],
      'rogers'=>['Rogers Spin to Win prize wheel','Interactive event display','events'],
      'rounding-star'=>['Rounding Star silk pillowcase packaging','Folding carton design','build'],
      'savour-foods'=>['Savour Foods from takeaway packaging to a street sign','Brand identity concepts','build'],
      'shah-noor-developers'=>['Shah Noor Developers brand identity and site helmets','Branding and site helmets','build'],
      'socioon'=>['The Socioon wordmark from business card to reception wall','Brand identity concepts','build'],
      'sparco-tower'=>['Sparco Tower from street level to the terrace','Architectural scale model','build'],
      'starline'=>['Starline Poly Packaging corporate gift set','Corporate gift set','build'],
      'team-99'=>['Team 99 from printed stationery to reception signage','Brand identity concepts','build'],
      'technoor'=>['Technoor in print and across the office','Brand identity concepts','build'],
      'the-pearl-mall'=>['The Pearl Mall and Residency in miniature','Architectural model','build'],
      'uet-lahore'=>['A plate for the 32nd convocation','32nd convocation shield','build'],
      'martial-arts-award'=>['Unifight Award of Excellence','Award of excellence','build'],
      'forks-n-knives'=>['One lunch deal on two Bahria Town lightboxes','Roadside lightboxes','signage'],
      'indus-logistics'=>['A thank-you for the Indus Logistics team','Staff appreciation kit','build'],
      'evee'=>['The evee 2026 desk set','Branded desk set','build'],
      'turkiye-republic-day'=>['29 October across the auditorium stage','Republic Day stage','events'],
      'bop-family-gala'=>['The Season 4.0 cricket final under lights','Cricket final display','events'],
      '9d-technologies'=>['A raised wall sign for the 9D boardroom','Boardroom wall sign','signage'],
      'zn-tower-1'=>['Street corner at Faisal Hills','Illuminated scale model','build'],
      'himalaya-national-park'=>['An outdoor plaque unveiling','Inauguration plaque','events'],
      'wagah-border'=>['Pakistan Heritage Sculptures & Monuments','Sculptures & Monuments','build'],
      'oz-champions-trophy-2025'=>['OZ Champions Trophy 2025','Cricket trophies','events'],
      'digital-event-displays'=>['Freestanding digital displays','Events & stages','events'],
      'changan-the-next-leap'=>['Changan on stage for The Next Leap','Events & stages','events'],
      'furniture-showroom-display'=>['A scalloped canopy for a furniture display','Events & stages','events'],
      'indoor-event-stage'=>['A crescent and star across the ballroom stage','Events & stages','events'],
      'commercial-boulevard-model'=>['A boulevard in miniature','Architectural model','build'],
      'bala-hisar-fort-model'=>['A fort seen from above','Architectural model','build'],
      'blue-lit-display-model'=>['A dome drawn in blue light','Architectural model','build'],
      'pakistan-china-gateway'=>['Flags along the approach to the gateway','Events & stages','events'],
      'blissy-pillowcase-packaging'=>['Blissy pillowcase packaging','Packaging','build'],
      'my-home-store-boxes'=>['MY home STORE rigid boxes','Packaging','build'],
      'illuminated-rooftop-signs'=>['A red marquee sign after dark','Signage','signage'],
      'green-lahore-initiative'=>['Green Lahore Initiative street sign','Signage','signage'],
      'kips-school'=>['KIPS School roadside sign near Clock Tower','Outdoor advertising','signage'],
      'mr-consultants'=>['M.R. Consultants five-piece gift set','Corporate gifts','build'],
      'halka-phulka'=>['Halka Phulka food truck wrap','Vehicle branding','build'],
      'kartarpur-welcome-balloon'=>['A welcome balloon above the courtyard','Events & stages','events'],
      'gear-logo'=>['A gear emblem on a parts carton','Branding','branding'],
      'racing-logo'=>['Racing script on a white helmet','Branding','branding'],
      'refresh-logo'=>['A red and black mark on a white can','Branding','branding'],
      'gates-logo'=>['Raised lettering on concrete','Branding','branding'],
      'route-logo'=>['A courier envelope for Route','Branding','branding'],
      'silver-fox-logo'=>['A geometric fox on a garment tag','Branding','branding'],
      'cover-up-logo'=>['Black ink and gold foil on a card','Branding','branding'],
      'continental-parts-logo'=>['A winged crest on a parts box','Branding','branding'],
      'khans-shack'=>['Khan’s Shack after dark','Signage','signage'],
      'unveiling-curtain-stand'=>['A freestanding curtain for a plaque reveal','Events & stages','events'],
      'basf'=>['Arrive to GLORY at the BASF photo booth','Event photo booth','events'],
      'netpac'=>['Netpac Road Show 2025 stage','Road Show 2025','events'],
      'victorias-coffee'=>['Victoria’s Coffee from the takeaway cup to the café sign','Café branding concepts','build'],
      'made-com'=>['MADE.COM illuminated letters','Illuminated signage','signage'],
      'wise-market'=>['Wise Market on paper, packaging and a shop sign','Brand identity concepts','build'],
      'dior'=>['A drawer box that reveals three silver bands','Packaging concept','build'],
      'al-asal-developers'=>['A gold arch in three finishes','Branding','build'],
      'cbd-punjab'=>['A directional sign for CBD Punjab','Signage','signage'],
      'cresco'=>['From the gift bag to the company profile','Branding','build'],
      'descon'=>['One identity across four corporate gifts','Corporate gifts','build']
    ];
    foreach($studies as $slug=>$study){
        if(!isset($cache[$slug])){
            if(!isset($titles[$slug])) continue;
            [$headline,$label,$group]=$titles[$slug];
            $cover=stateart_asset('img/studies/'.$study['items'][0][0]);
            $cache[$slug]=[
                'name'=>$study['name'],'short'=>$study['name'],'slug'=>$slug,
                'headline'=>$headline,'lead'=>$study['items'][0][3],
                'label'=>$label,'kind'=>$label,'tags'=>[$label],'group'=>$group,
                'size'=>'short','cover'=>$cover,'image'=>$cover,'related_services'=>[]
            ];
        }
        if ($slug === 'wagah-border') {
            $cache[$slug]['lead']='At Wagah Border, a locomotive, two carts and a series of portraits tell stories of travel and remembrance.';
            $cache[$slug]['intro']='Heritage sculptures at Wagah Border: a locomotive, two carts and a row of portrait busts that tell stories of Partition, travel and remembrance.'.' Images marked AI mockup are visualisations based on our project photos. Faces and inscriptions in them are approximate.';
            $cache[$slug]['facts']=[['Location','Wagah Border'],['Display','Heritage sculptures and monuments']];
            $cache[$slug]['related_services']=['sculptures-monuments'];
        }
        if ($slug === 'oz-champions-trophy-2025') {
            $cache[$slug]['parent_client']='oz-developers';
            $cache[$slug]['lead']='Two team trophies and four individual awards shared one table under the floodlights. Stateart’s project notes place the Lahore Sky event at Bahria Cricket Stadium and list Shahid Afridi as a guest. We made two team trophies and four individual awards for the event.';
            $cache[$slug]['related_services']=['trophies'];
        }
        if ($slug === 'digital-event-displays') $cache[$slug]['related_services']=['events-stages'];
        if ($slug === 'changan-the-next-leap') $cache[$slug]['related_services']=['events-stages'];
        if ($slug === 'furniture-showroom-display') $cache[$slug]['related_services']=['events-stages'];
        if ($slug === 'indoor-event-stage') $cache[$slug]['related_services']=['events-stages'];
        if ($slug === 'commercial-boulevard-model') $cache[$slug]['related_services']=['architectural-models'];
        if ($slug === 'bala-hisar-fort-model') $cache[$slug]['related_services']=['architectural-models'];
        if ($slug === 'blue-lit-display-model') $cache[$slug]['related_services']=['architectural-models'];
        if ($slug === 'pakistan-china-gateway') $cache[$slug]['related_services']=['events-stages'];
        if ($slug === 'blissy-pillowcase-packaging') $cache[$slug]['related_services']=['packaging'];
        if ($slug === 'my-home-store-boxes') $cache[$slug]['related_services']=['packaging'];
        if ($slug === 'illuminated-rooftop-signs') $cache[$slug]['related_services']=['signage'];
        if ($slug === 'green-lahore-initiative') $cache[$slug]['related_services']=['signage'];
        if ($slug === 'kips-school') $cache[$slug]['related_services']=['outdoor-advertising'];
        if ($slug === 'mr-consultants') $cache[$slug]['related_services']=['corporate-gifts'];
        if ($slug === 'halka-phulka') $cache[$slug]['related_services']=['branding'];
        if ($slug === 'lahore-sialkot-motorway') {
            $cache[$slug]['lead']='The engraved inauguration plaque and the green and white balloon garlands show two ways of marking an occasion on the Lahore Sialkot Motorway.';
            $cache[$slug]['related_services']=['events-stages'];
        }
        if ($slug === 'kartarpur-welcome-balloon') $cache[$slug]['related_services']=['events-stages'];
        if ($slug === 'gear-logo') $cache[$slug]['related_services']=['branding'];
        if ($slug === 'racing-logo') $cache[$slug]['related_services']=['branding'];
        if ($slug === 'refresh-logo') $cache[$slug]['related_services']=['branding'];
        if ($slug === 'gates-logo') $cache[$slug]['related_services']=['branding'];
        if ($slug === 'route-logo') $cache[$slug]['related_services']=['branding'];
        if ($slug === 'silver-fox-logo') $cache[$slug]['related_services']=['branding'];
        if ($slug === 'cover-up-logo') $cache[$slug]['related_services']=['branding'];
        if ($slug === 'continental-parts-logo') $cache[$slug]['related_services']=['branding'];
        if ($slug === 'khans-shack') $cache[$slug]['related_services']=['signage'];
        if ($slug === 'unveiling-curtain-stand') $cache[$slug]['related_services']=['events-stages'];
        if ($slug === 'hydro-water') {
            $cache[$slug]['intro'] = 'We built a mall display stand and fitted out a showroom for Hydro Water, with lit shelving that puts the water filters front and centre.'.' Images marked AI mockup are visualisations based on our project photos.';
        }
        if ($slug === 'islamabad-golf-city') {
            $cache[$slug]['lead']='The sponsor name sits near the wide end of each pennant. On the floor display, a black header connects two different campaign designs.';
        }
        if ($slug === 'noor-garden') {
            $cache[$slug]['lead'] = 'Noor Garden is a gated housing society in Gujrat, Pakistan, developed by Noor Developers. The project featured printed entry passes, a folder and illuminated signage.';
        }
        if ($slug === 'kfc') {
            $cache[$slug]['headline'] = 'KFC Quetta drive-thru pylon sign';
            $cache[$slug]['title'] = 'drive-thru pylon sign in Quetta';
            $cache[$slug]['lead'] = 'An illuminated double-cabinet drive-thru pylon sign for KFC in Quetta.';
            $cache[$slug]['intro'] = 'We fabricated and installed a double-cabinet pylon sign for the KFC drive-thru in Quetta. Our crew fixed both illuminated cabinets at height with a lift and wired them on site. Images marked AI mockup are visualisations based on our project photos.';
        }
        if ($slug === 'miraas') {
            $cache[$slug]['headline']='Miraas restaurant interiors, signage and festive lighting';
            $cache[$slug]['title']='from the entrance to the dining room.';
            $cache[$slug]['statement']='A restaurant project spanning the illuminated sign, full interior and kitchen equipment supply.';
            $cache[$slug]['lead']='We made the Miraas sign, completed the full restaurant interior and purchased and supplied the kitchen equipment.';
            $cache[$slug]['intro']='We also dressed the entrance with a festive arch, a red carpet and strings of lights for the opening season.'.' Images marked AI mockup are visualisations based on our project photos.';
            $cache[$slug]['facts']=[['Client','Miraas'],['Industry','Restaurants'],['Scope of work','Signage, full interior fit-out, festive decor and kitchen equipment procurement and supply']];
        }
        if ($slug === 'oz-developers-bahria-sky') {
            $cache[$slug]['lead']='An illuminated roadside sign for Bahria Sky, a project by OZ Developers.';
            $cache[$slug]['intro']='The sign pairs the Bahria Sky emblem with the OZ Developers logo on a dark frame, lit to read clearly at night.'.' Images marked AI mockup are visualisations based on our project photos.';
        }
        if ( 'huashu-chinatown' === $slug ) {
            $cache[$slug]['parent_client'] = 'oz-developers';
            $cache[$slug]['related_services'] = array( 'events-stages' );
        }
        if ($slug === 'punjab-government') {
            $cache[$slug]['headline']='Punjab Government roadside signs and Ramadan lighting';
            $cache[$slug]['title']='from the roadside to the Ramadan walkway.';
            $cache[$slug]['statement']='How do you design for a passing driver and a visitor on foot?';
            $cache[$slug]['lead']='In Gulberg, a single anniversary panel sits high above traffic. Inside the Ramadan walkway, pairs of illuminated crescents draw visitors through the hall.';
            $cache[$slug]['intro']='For the Government of Punjab we produced and installed roadside displays, Ramadan gateways and decorative lighting in Lahore. Street displays use bold shapes that a passing driver reads in a second; inside the walkway, lanterns and coloured glass reward visitors on foot.'.' Images marked AI mockup are visualisations based on our project photos.';
            $cache[$slug]['facts']=[['Client','Punjab Government'],['Scope of work','Roadside displays, Ramadan gateways and decorative lighting']];
            $cache[$slug]['tags']=['Outdoor signage','Ramadan decor','Lighting'];
            $cache[$slug]['label']=$cache[$slug]['kind']='Outdoor signage and festive lighting';
            $cache[$slug]['related_services']=['outdoor-advertising','festive-decor','lights','events-stages'];
        }
        if ($slug === 'rounding-star') {
            $cache[$slug]['lead']='The black front names the pillowcase and its size. A window in the blue back panel reveals the fabric inside.';
            $cache[$slug]['intro']='We developed the carton artwork, folding structure and print finishes, including spot UV lines, for a silk pillowcase box.'.' Images marked AI mockup are visualisations based on our project photos.';
            $cache[$slug]['facts']=[['Client','Rounding Star'],['Product','Silk pillowcase'],['Scope','Carton artwork, folding study and print finishes']];
            $cache[$slug]['related_services']=['packaging'];
        }
        if ($slug === 'string-knots') {
            $cache[$slug]['lead']='Four loops appear above gold lettering on the photographed lid. A second lid carries the symbol alone, with a plain black tray inside.';
            $cache[$slug]['intro']='Gift boxes for String Knots: gold lettering and the four-loop symbol on the lid, with a plain black tray inside.'.' Images marked AI mockup are visualisations based on our project photos.';
        }
        if ($slug === 'wrx-premier-mark') {
            $cache[$slug]['lead']='Green script follows the folds of black satin on the carton. A second design pairs a navy sleeve with white or gold lettering.';
            $cache[$slug]['intro']='Cartons and sleeves for WRX Premier Mark pillowcases, from the flat layout to the finished pack.'.' Images marked AI mockup are visualisations based on our project photos.';
            $cache[$slug]['related_services']=['packaging'];
        }
        if ($slug === 'shah-noor-developers') {
            $cache[$slug]['headline']='Shah Noor Developers brand identity and site helmets';
            $cache[$slug]['title']='a geometric logo and branded site helmets.';
            $cache[$slug]['label']='Branding and site helmets';
            $cache[$slug]['lead']='A geometric logo for Shah Noor Developers, applied on white and olive green and on branded white and yellow site helmets.';
            $cache[$slug]['tags']=['Branding','Site helmets'];
            $cache[$slug]['related_services']=['branding','corporate-gifts'];
        }
        if ($slug === 'toppy') {
            $cache[$slug]['headline']='Restaurant interior, shopfront and signage';
            $cache[$slug]['label']=$cache[$slug]['kind']='Interior, shopfront and signage';
            $cache[$slug]['tags']=['Interior fit-out','Shopfront','Signage'];
            $cache[$slug]['lead']='Stateart delivered the restaurant interior, shopfront and signage for Toppy.';
            $cache[$slug]['intro']='The red shopfront and illuminated signs guide guests to the entrance. Inside, the colour continues across the dining area. Images marked AI mockup or concept are visualisations and design studies based on our site photos.';
            $cache[$slug]['related_services']=['interiors-fit-outs','signage','project-execution'];
        }
        $cache[$slug]['study']=$study;
        $cache[$slug]['image']=$cache[$slug]['cover']=stateart_asset('img/studies/'.$study['items'][0][0]);
        $cache[$slug]['gallery']=[];
        $cache[$slug]['images']=['','','',''];
    }
	foreach ( $cache as $slug => $c ) {
		$cache[ $slug ]['url'] = stateart_case_url( $slug );
	}
	return $cache;
}

/** One case study, or null. */
function stateart_case( $slug ) {
	$all = stateart_cases();
	return $all[ $slug ] ?? null;
}

/** The case study shown on this request, or null. */
function stateart_current_case() {
	$slug = get_query_var( 'sa_case' );
	return '' === $slug ? null : stateart_case( sanitize_title( $slug ) );
}

/** True on the case studies list or a case study page. */
function stateart_is_case_page() {
	return (bool) get_query_var( 'sa_cases' ) || '' !== get_query_var( 'sa_case' );
}

add_action(
	'init',
	function () {
		add_rewrite_rule( '^case-studies/?$', 'index.php?sa_cases=1', 'top' );
		add_rewrite_rule( '^case-studies/([^/]+)/?$', 'index.php?sa_case=$matches[1]', 'top' );
		if ( get_option( 'stateart_rewrite' ) !== STATEART_VERSION ) {
			flush_rewrite_rules( false );
			update_option( 'stateart_rewrite', STATEART_VERSION );
		}
	}
);

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'sa_cases';
		$vars[] = 'sa_case';
		return $vars;
	}
);

/* These pages are not the blog home, so is_front_page() stays false on them. */
add_action(
	'parse_query',
	function ( $q ) {
		if ( $q->is_main_query() && ( $q->get( 'sa_cases' ) || '' !== (string) $q->get( 'sa_case' ) ) ) {
			$q->is_home     = false;
			$q->is_page     = false;
			$q->is_singular = false;
			$q->set( 'page_id', 0 );
		}
	}
);

/* Case pages have no WP posts behind them. Skip WordPress's own 404 handling so it does not
   send no-cache headers; a missing case is still turned into a 404 below. */
add_filter(
	'pre_handle_404',
	function ( $handled, $q ) {
		if ( $q->is_main_query() && ( $q->get( 'sa_cases' ) || '' !== (string) $q->get( 'sa_case' ) ) ) {
			if ( '' === (string) $q->get( 'sa_case' ) || stateart_current_case() ) {
				return true;
			}
		}
		return $handled;
	},
	10,
	2
);

/* With a static front page, never redirect these addresses to the home page. */
add_filter(
	'redirect_canonical',
	function ( $url ) {
		return stateart_is_case_page() ? false : $url;
	}
);

add_action(
	'template_redirect',
	function () {
		if ( '' !== get_query_var( 'sa_case' ) && ! stateart_current_case() ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		} elseif ( stateart_is_case_page() ) {
			status_header( 200 );
		}
	}
);

add_filter(
	'template_include',
	function ( $template ) {
		if ( get_query_var( 'sa_cases' ) ) {
			return get_template_directory() . '/templates/case-list.php';
		}
		if ( ! empty( stateart_current_case()['related_services'] ) || ( isset(stateart_current_case()['study']) && !isset(stateart_current_case()['sections']) ) ) {
			return get_template_directory() . '/templates/portfolio.php';
		}
		if ( ! empty( stateart_current_case()['concept_art'] ) ) {
			return get_template_directory() . '/templates/client-concept.php';
		}
		if ( stateart_current_case() ) {
			return get_template_directory() . '/templates/case-single.php';
		}
		return $template;
	},
	99
);

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( get_query_var( 'sa_cases' ) ) {
			return __( 'Case studies: Print, Signage & Events in Lahore', 'stateart' ) . ' | ' . get_bloginfo( 'name' );
		}
		$c = stateart_current_case();
		return $c ? stateart_case_title( $c ) : $title;
	}
);

add_filter(
	'body_class',
	function ( $classes ) {
		if ( ! is_front_page() ) {
			$classes[] = 'inner';
		}
		return $classes;
	}
);

/** The "Got a project in mind?" block, shared by the home page and inner pages. */
function stateart_cta_section( $label = null, $service = '' ) {
	$label = $label ?? stateart_mod( 'cta_button' );
	?>
<section class="cta pad" id="contact">
  <h2 class="fill"><?php echo stateart_br( stateart_mod( 'cta_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
  <button class="cta-btn" data-brief data-cursor="<?php echo esc_attr( $label ); ?>"<?php if ( '' !== $service ) : ?> data-service="<?php echo esc_attr( $service ); ?>"<?php endif; ?>><span class="cta-dot" aria-hidden="true">✎</span><?php echo esc_html( $label ); ?></button>
</section>
	<?php
}

/**
 * Show two pairs and one feature on home. Repeat the original seven slots on the full list.
 * Project subpages do not occupy a slot in the grid.
 */
function stateart_case_grid( $home = false ) {
	$pattern = $home
		? array( 'tall', 'short', 'short', 'tall', 'wide' )
		: array( 'tall', 'short', 'tall', 'short', 'short', 'tall', 'wide' );
	$cases = stateart_cases();
	if ( $home ) {
		$featured = array( 'punjab-government', 'oz-developers', 'kfc', 'toppy', 'miraas' );
		$ordered  = array();
		foreach ( $featured as $slug ) {
			if ( isset( $cases[ $slug ] ) ) {
				$ordered[ $slug ] = $cases[ $slug ];
			}
		}
		// Fill any unavailable slot from the remaining clients in their usual order.
		$cases = $ordered + $cases;
	}
	$cards = array();
	foreach ( $cases as $c ) {
		if ( ! empty( $c['parent_client'] ) || in_array( $c['slug'], array( 'oz-developers-bahria-sky', 'lahore-sky-exhibition' ), true ) ) {
			continue;
		}
		if ( $home && ! empty( $c['concept_art'] ) ) {
			continue;
		}
		$c['size'] = $pattern[ count( $cards ) % count( $pattern ) ];
		$cards[]   = $c;
		if ( $home && count( $cards ) === count( $pattern ) ) {
			break;
		}
	}
	return $cards;
}

/** Filter chips for the case studies list: key => label. */
function stateart_case_filter_defs() {
	return array(
		'signage'   => array( __( 'Signage & outdoor', 'stateart' ), '\\bsign|shopfront|lightbox|outdoor|billboard|flag' ),
		'events'    => array( __( 'Events & stages', 'stateart' ), 'event|stage|exhibition|launch|display|booth|road show|gala|unveil|balloon|decor|screen|lighting' ),
		'models'    => array( __( 'Models & sculptures', 'stateart' ), 'model|sculpture|monument' ),
		'branding'  => array( __( 'Branding & print', 'stateart' ), 'brand|identity|logo|wordmark|monogram|stationery|print|album|helmet|workwear' ),
		'packaging' => array( __( 'Packaging', 'stateart' ), 'packaging|\\bboxes' ),
		'gifts'     => array( __( 'Gifts & awards', 'stateart' ), 'gift|award|shield|plaque|kit|desk set' ),
	);
}

/** Space-separated filter keys for one case card, from its label and group. */
function stateart_case_filter_keys( $c ) {
	$text = strtolower( ( isset( $c['label'] ) ? $c['label'] : '' ) . ' ' . ( isset( $c['headline'] ) ? $c['headline'] : '' ) );
	$keys = array();
	foreach ( stateart_case_filter_defs() as $k => $def ) {
		if ( preg_match( '/' . $def[1] . '/', $text ) ) {
			$keys[] = $k;
		}
	}
	foreach ( preg_split( '/\s+/', (string) ( isset( $c['group'] ) ? $c['group'] : '' ) ) as $g ) {
		if ( in_array( $g, array( 'signage', 'events', 'branding' ), true ) ) {
			$keys[] = $g;
		}
	}
	return implode( ' ', array_unique( $keys ) );
}

/**
 * Card image with an 800px version for phones and small tablets, when one exists
 * next to the original (name-800.webp).
 */
function stateart_card_img( $url, $alt = '' ) {
	$img = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async">';
	$base = trailingslashit( get_template_directory_uri() );
	if ( 0 !== strpos( $url, $base ) || ! preg_match( '/\.webp$/', $url ) ) {
		return $img;
	}
	$rel   = substr( $url, strlen( $base ) );
	$small = preg_replace( '/\.webp$/', '-800.webp', $rel );
	if ( ! file_exists( get_template_directory() . '/' . $small ) ) {
		return $img;
	}
	return '<picture><source media="(max-width:900px)" srcset="' . esc_url( $base . $small ) . '" type="image/webp">' . $img . '</picture>';
}

/** Render one home page card. */
function stateart_case_card( $c ) {
    if ( 'oz-developers' === $c['slug'] ) {
        $c['name'] = 'OZ Developers';
        $c['label'] = 'Events, signage and models';
        $c['headline'] = 'Lahore Sky, Bahria Sky and Huashu Chinatown';
    }
	$size = in_array( $c['size'], array( 'short', 'tall', 'wide' ), true ) ? $c['size'] : 'short';
	?>
    <a class="card <?php echo esc_attr( $size ); ?>" href="<?php echo esc_url( $c['url'] ); ?>" data-project="<?php echo esc_attr( $c['slug'] ); ?>" data-group="<?php echo esc_attr( $c['group'] ); ?>">
      <div class="media<?php echo $c['image'] ? '' : ' type-card'; ?>">
<?php if ( $c['image'] ) : ?>
        <?php echo stateart_card_img( $c['image'], $c['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<?php else : ?>
        <span><?php echo esc_html( $c['kind'] ); ?></span><strong><?php echo esc_html( $c['name'] ); ?></strong><span><?php echo esc_html( $c['label'] ); ?></span>
<?php endif; ?>
      </div>
      <div class="cap"><h3 class="lines"><?php echo esc_html( $c['headline'] ); ?></h3><p><span><?php echo esc_html( $c['label'] ); ?>:</span> <span class="u"><?php echo esc_html( $c['name'] ); ?></span></p></div>
    </a>
	<?php
}

// Preserve incoming links to the former project attribution.
add_action(
	'template_redirect',
	function () {
		if ( 'bahria-town' === get_query_var( 'sa_case' ) || ( is_page( 'bahria-town' ) && ! stateart_current_area() ) ) {
			wp_safe_redirect( stateart_is_urdu() ? home_url( '/urdu/case-studies/oz-developers-bahria-sky/' ) : stateart_case_url( 'oz-developers-bahria-sky' ), 301 );
			exit;
		}
	},
	-10
);

/** Search title for a case study: no repeated client name, about 65 letters at most. */
function stateart_case_title( $c ) {
	$brand = ' | ' . get_bloginfo( 'name' );
	$head  = trim( rtrim( (string) $c['headline'], '.' ) );
	$name  = trim( (string) $c['name'] );
	$base  = preg_replace( '/\s*\(.*\)$/', '', $name );
	$t     = ( '' === $head ) ? $name : ( ( '' !== $base && false !== mb_stripos( $head, $base ) ) ? $head : $name . ': ' . $head );
	$max   = 65 - mb_strlen( $brand );
	if ( mb_strlen( $t ) > $max ) {
		$label = trim( (string) ( isset( $c['label'] ) ? $c['label'] : '' ) );
		if ( mb_strlen( $head ) <= $max && '' !== $head && false !== mb_stripos( $head, $base ) ) {
			$t = $head;
		} elseif ( '' !== $label && mb_strlen( $name . ': ' . $label ) <= $max ) {
			// A whole phrase reads better in search results than a headline cut mid-sentence.
			$t = $name . ': ' . $label;
		} elseif ( mb_strlen( $name ) <= $max ) {
			$t = $name;
		} else {
			$t = stateart_seo_cut( $t, $max );
		}
	}
	return $t . $brand;
}
