<?php
/**
 * Service pages: /services/ (list) and /services/<slug>/ (Printing, Signage, ...).
 * Text lives in assets/data/services.json. Each page has its own title, description and FAQ,
 * so Google and AI assistants can match it to searches like "signage company in Lahore".
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/service-guides.php';

function stateart_portfolio() {
	static $data;
	if ( ! isset( $data ) ) {
		$data = json_decode( file_get_contents( get_template_directory() . '/assets/data/portfolio.json' ), true );
	}
	return $data;
}

/** All service pages, keyed by slug, with their address. */
function stateart_services() {
	static $all = null;
	if ( null !== $all ) {
		return $all;
	}
	$all  = array();
	$raw  = file_get_contents( get_template_directory() . '/assets/data/services.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$list = json_decode( (string) $raw, true );
	foreach ( (array) $list as $s ) {
		$s = stateart_service_enrich( $s );
		$s['url']          = stateart_service_url( $s['slug'] );
		$all[ $s['slug'] ] = $s;
	}
	foreach ( stateart_portfolio()['media'] as $item ) {
		$all[ $item['service'] ]['gallery'][] = $item;
	}
    $artwork=[
        'architectural-models/10'=>['the-pearl-mall-1',1536,1024],
        'portfolio/wrx-premier-mark-4'=>['wrx-premier-mark-1',1536,1024],
        'portfolio/wrx-premier-mark-100'=>['wrx-premier-mark-2',1536,1024],
        'portfolio/wrx-premier-mark-101'=>['wrx-premier-mark-3',1536,1024],
        'architectural-models/13'=>['amanah-noor-residence-night',1536,1024],
        'architectural-models/04'=>['sparco-tower-2',1536,1024],
        'portfolio/sparco-tower-89'=>['sparco-tower-1',1536,1024],
        'corporate-gifts/08'=>['starline-1',1536,1024],
        'portfolio/string-knots-2'=>['string-knots-1',1536,1024],
        'portfolio/string-knots-29'=>['string-knots-2',1536,1024],
        'portfolio/string-knots-31'=>['string-knots-3',1536,1024],
        'portfolio/string-knots-98'=>['string-knots-4',1536,1024],
        'branding/03'=>['shah-noor-developers-1',1536,1024],
        'corporate-gifts/19'=>['shah-noor-developers-2',1536,1024],
        'portfolio/shah-noor-developers-93'=>['shah-noor-developers-3',1536,1024],
        'portfolio/shah-noor-developers-96'=>['shah-noor-developers-4',1536,1024],
        'portfolio/pepsi-105'=>['pepsi-1',1536,1024],
        'signage/24'=>['oz-developers-bahria-sky-1',1536,1024],
        'signage/20'=>['oz-developers-bahria-sky-2',1536,1024],
        'portfolio/paccora-117'=>['paccora-4',1536,1024],
        'portfolio/paccora-115'=>['paccora-3',1536,1024],
        'portfolio/paccora-110'=>['paccora-2',1536,1024],
        'portfolio/paccora-108'=>['paccora-1',1536,1024],
        'portfolio/lujo-home-102'=>['lujo-home-1',1536,1024],
        'portfolio/lakedo-116'=>['lakedo-1',1536,1024],
        'portfolio/johny-and-jugnu-76'=>['johnny-and-jugnu-1',1536,1024],
        'portfolio/islamabad-golf-city-63'=>['islamabad-golf-city-4',1536,1024],
        'portfolio/islamabad-golf-city-109'=>['islamabad-golf-city-3',1536,1024],
        'portfolio/islamabad-golf-city-114'=>['islamabad-golf-city-2',1536,1024],
        'portfolio/hush-puppies-104'=>['hush-puppies-1',1536,1024],
        'portfolio/rumi-sultan-39'=>['rumi-sultan-1',1536,1024],
        'portfolio/rumi-sultan-41'=>['rumi-sultan-2',1536,1024],
        'portfolio/rumi-sultan-112'=>['rumi-sultan-3',1536,1024],
        'portfolio/rounding-star-55'=>['rounding-star-1',1536,1024],
        'portfolio/rounding-star-119'=>['rounding-star-3',1536,1024],
        'portfolio/genseb-21'=>['genseb-1',1536,1024],
        'portfolio/fwo-26'=>['fwo-3',1536,1024],
        'portfolio/fwo-62'=>['fwo-2',1536,1024],
        'portfolio/fwo-43'=>['fwo-4',1024,1536],
        'portfolio/ed-retreat-107'=>['ebd-retreat-1',1536,1024],
        'events-stages/06'=>['alfa-oz-sports-1',1122,1402],
        'signage/19'=>['cbd-punjab-1',1536,1024],
        'corporate-gifts/20'=>['descon-1',1536,1024],
        'portfolio/amanah-noor-residence-91'=>['amanah-noor-residence-3',1122,1402],
    ];
    $punjab_views = [
        'outdoor-advertising/05' => 1,
        'outdoor-advertising/03' => 2,
        'festive-decor/01' => 5,
        'festive-decor/02' => 6,
        'festive-decor/03' => 7,
        'events-stages/19' => 8,
        'events-stages/22' => 9,
        'events-stages/23' => 10,
        'events-stages/24' => 11,
    ];
    foreach($all as $slug=>$service){
        $gallery=[];
        foreach($service['gallery']??[] as $shot){
            // Site photographs chosen for a page stay as photographs.
            if ( ! empty( $shot['real'] ) ) {
                $gallery[] = $shot;
                continue;
            }
            if (($shot['client'] ?? '') === 'Toppy' && empty($shot['artwork'])) continue;
            $src=$shot['src'];
            if (isset($punjab_views[$src])) {
                $view = $punjab_views[$src];
                $shot['case']='punjab-government';
                $shot['client']='Punjab Government';
                $shot['artwork']='punjab-government-'.$view;
                $shot['concept']=true;
                $shot['video']=false;
                $shot['w']=1536;
                $shot['h']=1024;
                $shot['alt'] = [
                    1=>'Gulberg at sunset',
                    2=>'An illuminated roadside cutout',
                    5=>'A corridor of crescents',
                    6=>'A lantern at human scale',
                    7=>'Three arches for photographs',
                    8=>'A wall of coloured glass',
                    9=>'A triangular light tunnel',
                    10=>'A pyramid of arches',
                    11=>'Rings along a garden path',
                ][$view];
            }
            if ( in_array( $src, array( 'events-stages/08', 'events-stages/09' ), true ) ) {
                $opening = 'events-stages/08' === $src;
                $shot['client'] = 'OZ Developers (Huashu Chinatown)';
                $shot['case'] = 'huashu-chinatown';
                $shot['artwork'] = $opening ? 'huashu-chinatown-1' : 'huashu-chinatown-3';
                $shot['alt'] = $opening ? 'Huashu Chinatown showroom groundbreaking' : 'Huashu Group and OZ Developers signing backdrop';
                $shot['w'] = 1536;
                $shot['h'] = 1024;
                $shot['concept'] = true;
            } elseif (($shot['client'] ?? '') === 'OZ Developers (Lahore Sky)' && $src !== 'exhibition-stands/04') {
                $oz_views = ['architectural-models/01'=>1, 'outdoor-advertising/01'=>2, 'outdoor-advertising/02'=>4, 'events-stages/01'=>3,
                    'outdoor-advertising/12'=>5, 'outdoor-advertising/10'=>6,
                    'events-stages/12'=>7, 'events-stages/13'=>8];
                if (!isset($oz_views[$src])) continue;
                $shot['case']='oz-developers';
                $shot['artwork']='oz-developers-'.$oz_views[$src];
                $shot['w']=1536;
                $shot['h']=1024;
                $shot['concept']=true;
            }
            if(in_array($src,['events-stages/04','events-stages/05','events-stages/07'],true))continue;
            if($src==='portfolio/ed-retreat-107'){
                $shot['video']=false;
                $shot['case']='ebd-retreat';
                $shot['client']='EBD Retreat';
            }
            if(isset($artwork[$src])){
                [$shot['artwork'],$shot['w'],$shot['h']]=$artwork[$src];
                $shot['concept']=true;
                if (in_array($src, ['signage/20','signage/24'], true)) {
                    $shot['case']='oz-developers-bahria-sky';
                    $shot['alt']='OZ Developers illuminated Bahria Sky roadside sign';
                } elseif (($shot['case'] ?? '') === 'islamabad-golf-city') {
                    $shot['video']=false;
                } elseif ($src==='portfolio/johny-and-jugnu-76') {
                    $shot['client']='Johnny & Jugnu';
                    $shot['case']='johnny-and-jugnu';
                    $shot['alt']='Johnny & Jugnu round fries bucket';
                } elseif ($src==='portfolio/hush-puppies-104') {
                    $shot['video']=false;
                    $shot['case']='hush-puppies';
                    $shot['alt']='Hush Puppies illuminated shop sign and digital sale screen';
                } elseif ($src==='portfolio/lakedo-116') {
                    $shot['video']=false;
                    $shot['case']='lakedo';
                    $shot['alt']='Lakedo dust sheet carton with the eight-sheet count';
                } elseif ($src==='portfolio/lujo-home-102') {
                    $shot['video']=false;
                    $shot['case']='lujo-home';
                    $shot['alt']='Lujo Home mulberry silk pillowcase presentation box';
                } elseif (isset($artwork[$src]) && strpos($src, 'portfolio/paccora-') === 0) {
                    $shot['video']=false;
                    $shot['case']='paccora';
                    $shot['alt']=['portfolio/paccora-108'=>'Paccora presentation box','portfolio/paccora-110'=>'Unfolded blue Paccora panels','portfolio/paccora-115'=>'Paccora gold lettering detail','portfolio/paccora-117'=>'Three Paccora boxes'][$src];
                } elseif ($src==='portfolio/pepsi-105') {
                    $shot['video']=false;
                    $shot['case']='pepsi';
                    $shot['alt']='Pepsi vertical digital display';
                } elseif (in_array($src,['portfolio/rounding-star-55','portfolio/rounding-star-119'],true)) {
                    $shot['case']='rounding-star';
                    $shot['video']=false;
                    $shot['alt']=$src==='portfolio/rounding-star-55' ? 'Rounding Star silk pillowcase carton, front and back' : 'Open Rounding Star carton with a folded silk pillowcase';
                } elseif (strpos($shot['artwork'],'sparco-tower-')===0) {
                    $shot['client']='Sparco Tower';
                    $shot['case']='sparco-tower';
                    $shot['video']=false;
                    $shot['alt']='Sparco Tower architectural scale model';
                } elseif (strpos($shot['artwork'],'starline-')===0) {
                    $shot['client']='Starline';
                    $shot['case']='starline';
                    $shot['video']=false;
                    $shot['alt']='Starline corporate gift set';
                } elseif (strpos($shot['artwork'],'string-knots-')===0) {
                    $shot['client']='String Knots';
                    $shot['case']='string-knots';
                    $shot['video']=false;
                    $shot['alt']=['string-knots-1'=>'String Knots logo','string-knots-2'=>'Gold lettering on the lid','string-knots-3'=>'String Knots box on bedding','string-knots-4'=>'Open box with a black tray'][$shot['artwork']];
                } elseif ($src==='architectural-models/10') {
                    $shot['client']='The Pearl Mall';
                    $shot['case']='the-pearl-mall';
                    $shot['video']=false;
                    $shot['alt']='The Pearl Mall and Residency architectural model in a glass display case';
                } elseif (strpos($shot['artwork'],'wrx-premier-mark-')===0) {
                    $shot['case']='wrx-premier-mark';
                    $shot['client']='WRX Premier Mark';
                    $shot['video']=false;
                    $shot['alt']=['wrx-premier-mark-1'=>'WRX Premier Mark black and green pillowcase carton','wrx-premier-mark-2'=>'Front and reverse of the navy WRX pillowcase sleeve','wrx-premier-mark-3'=>'Gold lettering on navy WRX pillowcase packaging'][$shot['artwork']];
                } elseif ($src==='architectural-models/13') {
                    $shot['case']='amanah-noor-residence';
                    $shot['client']='Amanah Noor Residence';
                    $shot['alt']='Illuminated scale model of Amanah Noor Residence at night';
                    $shot['video']=false;
                } elseif (strpos($shot['artwork'],'shah-noor-developers-')===0) {
                    $shot['case']='shah-noor-developers';
                    $shot['video']=false;
                    $shot['alt']=[
                        'branding/03'=>'Shah Noor Developers logo on a light background',
                        'corporate-gifts/19'=>'White hard hat with the Shah Noor Developers logo',
                        'portfolio/shah-noor-developers-93'=>'Shah Noor Developers logo on dark green',
                        'portfolio/shah-noor-developers-96'=>'Yellow hard hat with the Shah Noor Developers logo',
                    ][$src];
                } elseif (strpos($src,'portfolio/rumi-sultan-')===0) {
                    $shot['case']='rumi-sultan';
                    $shot['video']=false;
                    $shot['alt']=['portfolio/rumi-sultan-39'=>'Rumi Sultan gold arch logo','portfolio/rumi-sultan-41'=>'Rumi Sultan circular Urdu sign','portfolio/rumi-sultan-112'=>'Rumi Sultan illuminated storefront'][$src];
                } elseif ($src==='portfolio/genseb-21') {
                    $shot['case']='genseb';
                    $shot['alt']='Genseb silk face mask packaging, front and back';
                } elseif (strpos($src,'portfolio/fwo-')===0) {
                    $shot['case']='fwo';
                } else {
                    $shot['alt']=$shot['client'].' design presentation';
                }
            }
            $gallery[]=$shot;
        }
        if ( 'packaging' === $slug ) {
            $gallery[] = [
                'src'=>'studies/pepsi-3', 'artwork'=>'pepsi-3', 'w'=>1536, 'h'=>1024,
                'client'=>'Pepsi', 'case'=>'pepsi', 'concept'=>true, 'video'=>false,
                'alt'=>'Pepsi blue presentation box with printed lid',
            ];
        }
        if ($slug === 'festive-decor') {
            foreach ([3=>'Rectangular Ramadan gateway',4=>'Curved Ramadan gateway'] as $i=>$alt) {
                $gallery[]=['src'=>'studies/punjab-government-'.$i,'artwork'=>'punjab-government-'.$i,
                    'client'=>'Punjab Government','case'=>'punjab-government','alt'=>$alt,
                    'concept'=>true,'video'=>false,'w'=>1536,'h'=>1024];
            }
        }
        foreach (['branding'=>[1], 'printing'=>[2,3], 'signage'=>[4]][$slug] ?? [] as $i) {
            $gallery[]=['src'=>'studies/team-99-'.$i,'artwork'=>'team-99-'.$i,
                'client'=>'Team 99','case'=>'team-99','alt'=>['','Team 99 logo','Team 99 business card','Team 99 folder','Team 99 reception wall'][$i],
                'concept'=>true,'video'=>false,'w'=>1536,'h'=>1024];
        }
        foreach (['branding'=>[1], 'printing'=>[3], 'signage'=>[2,4]][$slug] ?? [] as $i) {
            $gallery[]=['src'=>'studies/technoor-'.$i,'artwork'=>'technoor-'.$i,
                'client'=>'Technoor','case'=>'technoor','alt'=>['','Technoor logo','Technoor reception wall','Technoor business card','Technoor glass partition'][$i],
                'concept'=>true,'video'=>false,'w'=>1536,'h'=>1024];
        }
        foreach (['branding'=>[1], 'packaging'=>[2,3], 'signage'=>[4]][$slug] ?? [] as $i) {
            $gallery[]=['src'=>'studies/victorias-coffee-'.$i,'artwork'=>'victorias-coffee-'.$i,
                'client'=>'Victoria’s Coffee','case'=>'victorias-coffee',
                'alt'=>['','Victoria’s Coffee logo on paper','Victoria’s Coffee takeaway cup','Victoria’s Coffee pouch','Victoria’s Coffee illuminated round sign'][$i],
                'concept'=>true,'video'=>false,'w'=>1536,'h'=>1024];
        }
        if ( 'events-stages' === $slug ) {
            $gallery[] = [
                'src'=>'studies/lahore-sialkot-motorway-5', 'artwork'=>'lahore-sialkot-motorway-5',
                'client'=>'Lahore Sialkot Motorway', 'case'=>'lahore-sialkot-motorway',
                'alt'=>'Green and white balloon garlands at the toll plaza',
                'w'=>1536, 'h'=>1024, 'concept'=>true, 'video'=>false,
            ];
        }
        $project_views = [
            'digital-event-displays' => [ 'events-stages', 'Digital Event Displays', 'Freestanding digital displays' ],
            'changan-the-next-leap' => [ 'events-stages', 'Changan Motors — The Next Leap', 'Changan on stage for The Next Leap' ],
            'furniture-showroom-display' => [ 'events-stages', 'Furniture Showroom Display', 'A scalloped canopy for a furniture display' ],
            'indoor-event-stage' => [ 'events-stages', 'Indoor Event Stage', 'A crescent and star across the ballroom stage' ],
            'commercial-boulevard-model' => [ 'architectural-models', 'Commercial Boulevard Model', 'A boulevard in miniature' ],
            'bala-hisar-fort-model' => [ 'architectural-models', 'The Magnificent Bala Hisar', 'A fort seen from above' ],
            'blue-lit-display-model' => [ 'architectural-models', 'Blue Illuminated Display Model', 'A dome drawn in blue light' ],
            'pakistan-china-gateway' => [ 'events-stages', 'Pakistan–China Gateway', 'Flags along the approach to the gateway' ],
            'blissy-pillowcase-packaging' => [ 'packaging', 'Blissy Pillowcase Packaging', 'Blissy pillowcase packaging' ],
            'my-home-store-boxes' => [ 'packaging', 'MY Home Store Packaging', 'MY home STORE rigid boxes' ],
            'illuminated-rooftop-signs' => [ 'signage', 'Illuminated Rooftop Signs', 'A red marquee sign after dark' ],
            'green-lahore-initiative' => [ 'signage', 'Green Lahore Initiative', 'Green Lahore Initiative street sign' ],
            'kips-school' => [ 'outdoor-advertising', 'KIPS School', 'KIPS School roadside sign near Clock Tower' ],
            'mr-consultants' => [ 'corporate-gifts', 'M.R. Consultants', 'M.R. Consultants five-piece gift set' ],
            'halka-phulka' => [ 'branding', 'Halka Phulka', 'Halka Phulka food truck wrap' ],
            'kartarpur-welcome-balloon' => [ 'events-stages', 'Kartarpur', 'A welcome balloon above the courtyard' ],
            'gear-logo' => [ 'branding', 'Gear', 'A gear emblem on a parts carton' ],
            'racing-logo' => [ 'branding', 'Racing', 'Racing script on a white helmet' ],
            'refresh-logo' => [ 'branding', 'Refresh', 'A red and black mark on a white can' ],
            'gates-logo' => [ 'branding', 'Gates', 'Raised lettering on concrete' ],
            'route-logo' => [ 'branding', 'Route', 'A courier envelope for Route' ],
            'silver-fox-logo' => [ 'branding', 'Silver Fox', 'A geometric fox on a garment tag' ],
            'cover-up-logo' => [ 'branding', 'Cover Up', 'Black ink and gold foil on a card' ],
            'continental-parts-logo' => [ 'branding', 'Continental Parts', 'A winged crest on a parts box' ],
            'khans-shack' => [ 'signage', 'Khan’s Shack', 'Khan’s Shack after dark' ],
            'unveiling-curtain-stand' => [ 'events-stages', 'Unveiling Curtain Stand', 'A freestanding curtain for a plaque reveal' ],
            'netpac' => [ 'events-stages', 'Netpac', 'Netpac Road Show 2025 stage' ],
            'himalaya-national-park' => [ 'signage', 'Himalaya National Park', 'An outdoor plaque unveiling' ],
            'zn-tower-1' => [ 'architectural-models', 'ZN Tower 1', 'Street corner at Faisal Hills' ],
            '9d-technologies' => [ 'interiors-fit-outs', '9D Technologies', 'A raised wall sign for the 9D boardroom' ],
            'bop-family-gala' => [ 'events-stages', 'BOP Family Gala', 'The Season 4.0 cricket final under lights' ],
            'turkiye-republic-day' => [ 'events-stages', 'Türkiye Republic Day', '29 October across the auditorium stage' ],
            'evee' => [ 'corporate-gifts', 'evee', 'The evee 2026 desk set' ],
            'indus-logistics' => [ 'corporate-gifts', 'Indus Logistics', 'A thank-you for the Indus Logistics team' ],
            'forks-n-knives' => [ 'outdoor-advertising', 'Forks n Knives', 'One lunch deal on two Bahria Town lightboxes' ],
            'martial-arts-award' => [ 'trophies', 'Martial Arts Award', 'Unifight Award of Excellence' ],
            'uet-lahore' => [ 'trophies', 'UET Lahore', 'A plate for the 32nd convocation' ],
        ];
        foreach ( $project_views as $case_slug => $view ) {
            if ( $view[0] !== $slug ) {
                continue;
            }
            $gallery[] = [
                'src' => 'studies/' . $case_slug . '-1', 'artwork' => $case_slug . '-1',
                'client' => $view[1], 'case' => $case_slug, 'alt' => $view[2],
                'w' => 1536, 'h' => 1024, 'concept' => true, 'video' => false,
            ];
        }
        if ( 'project-execution' === $slug ) {
            foreach ( [
                [ 'kfc-4', 'KFC', 'kfc', 'KFC drive-thru pylon sign being installed from a lift' ],
                [ 'miraas-4', 'Miraas', 'miraas', 'Miraas restaurant interior and kitchen fit-out' ],
                [ 'hydro-water-1', 'Hydro Water', 'hydro-water', 'Hydro Water filter display stand in a mall' ],
                [ 'punjab-government-3', 'Punjab Government', 'punjab-government', 'Ramadan gateway installed over a Lahore road' ],
                [ 'oz-developers-1', 'OZ Developers (Lahore Sky)', 'oz-developers', 'Illuminated Lahore Sky architectural model' ],
            ] as $pe ) {
                $gallery[] = [ 'src' => 'studies/' . $pe[0], 'artwork' => $pe[0], 'client' => $pe[1], 'case' => $pe[2], 'alt' => $pe[3], 'w' => 1536, 'h' => 1024, 'concept' => true, 'video' => false ];
            }
        }
        $toppy_views = [
            'signage'=>[1,2,8], 'events-stages'=>[5], 'interiors-fit-outs'=>[3,4],
            'printing'=>[6], 'outdoor-advertising'=>[7], 'project-execution'=>[2,8],
        ];
        foreach ($toppy_views[$slug] ?? [] as $i) {
            $gallery[]=['src'=>'studies/toppy-'.$i,'artwork'=>'toppy-'.$i,
                'client'=>'Toppy','case'=>'toppy',
                'alt'=>['','Toppy red restaurant frontage at dusk','Toppy illuminated arrow sign on a pole','Toppy dining room with games tables','Toppy pickup counter design','Toppy launch photo wall on a truss','Toppy Stop the Slice timer game','Toppy roadside shelter design','Toppy circular counter sign'][$i],
                'w'=>1536,'h'=>1024,'concept'=>true,'video'=>false];
        }
        if ($slug==='signage') {
            foreach ([1,2,3,4] as $i) {
                $gallery[]=['src'=>'studies/made-com-'.$i,'artwork'=>'made-com-'.$i,
                    'client'=>'MADE.COM','case'=>'made-com',
                    'alt'=>['','MADE.COM illuminated lettering from the front','MADE.COM yellow-lit letters on a workbench','Light around the dot in MADE.COM','Proposed MADE.COM storefront at dusk'][$i],
                    'concept'=>true,'video'=>false,'w'=>1536,'h'=>1024];
            }
        }
        foreach (['branding'=>[1], 'packaging'=>[2], 'printing'=>[3], 'signage'=>[4]][$slug] ?? [] as $i) {
            $gallery[]=['src'=>'studies/wise-market-'.$i,'artwork'=>'wise-market-'.$i,
                'client'=>'Wise Market','case'=>'wise-market',
                'alt'=>['','Wise Market logo on paper','White Wise Market mailer box','Blue Wise Market business card','Wise Market projecting shop sign'][$i],
                'concept'=>true,'video'=>false,'w'=>1536,'h'=>1024];
        }
        if ($slug==='packaging') {
            $gallery[]=['src'=>'studies/wrx-premier-mark-4','artwork'=>'wrx-premier-mark-4',
                'client'=>'WRX Premier Mark','case'=>'wrx-premier-mark','alt'=>'Open WRX Premier Mark sleeve with a raised flap',
                'concept'=>true,'video'=>false,'w'=>1536,'h'=>1024];
        }
        $socioon_views = ['branding'=>[1], 'printing'=>[2,3], 'signage'=>[4]];
        foreach ($socioon_views[$slug] ?? [] as $i) {
            $gallery[]=['src'=>'studies/socioon-'.$i,'artwork'=>'socioon-'.$i,
                'client'=>'Socioon','case'=>'socioon','alt'=>['','Socioon wordmark','Socioon business card','Socioon folder','Socioon reception wall'][$i],
                'concept'=>true,'video'=>false,'w'=>1536,'h'=>1024];
        }
        $savour_views = [
            'branding'=>[1=>'Savour Foods logo in pink and white'],
            'packaging'=>[2=>'Savour takeaway carton',3=>'Savour paper bag'],
            'signage'=>[4=>'Savour illuminated projecting sign'],
        ];
        foreach ($savour_views[$slug] ?? [] as $i=>$alt) {
            $gallery[]=['src'=>'studies/savour-foods-'.$i,'artwork'=>'savour-foods-'.$i,
                'client'=>'Savour Foods','case'=>'savour-foods','alt'=>$alt,
                'concept'=>true,'video'=>false,'w'=>1536,'h'=>1024];
        }
        if ( 'interiors-fit-outs' === $slug ) {
            $stories = json_decode( file_get_contents( get_template_directory() . '/assets/data/interior-stories.json' ), true );
            $gallery = array_merge( $gallery, $stories ?: [] );
        }
        $all[$slug]['gallery']=$gallery;
    }
    return $all;
}

/** Address of the services list. */
function stateart_services_url() {
	return get_option( 'permalink_structure' ) ? home_url( '/services/' ) : add_query_arg( 'sa_services', '1', home_url( '/' ) );
}

/** Address of one service page. */
function stateart_service_url( $slug ) {
	return get_option( 'permalink_structure' ) ? home_url( '/services/' . rawurlencode( $slug ) . '/' ) : add_query_arg( 'sa_service', rawurlencode( $slug ), home_url( '/' ) );
}

/** The service shown on this request, or null. */
function stateart_current_service() {
	$slug = (string) get_query_var( 'sa_service' );
	if ( '' === $slug ) {
		// A real WordPress page under "Services" whose address matches a service.
		$sp = stateart_services_page();
		if ( ! $sp || ! is_page() ) {
			return null;
		}
		$p = get_queried_object();
		if ( ! $p || (int) $p->post_parent !== (int) $sp->ID ) {
			return null;
		}
		$slug = $p->post_name;
	}
	$all = stateart_services();
	return $all[ sanitize_title( $slug ) ] ?? null;
}

/** True on the services list (the real "Services" page, or the built-in /services/ address). */
function stateart_is_services_list() {
	if ( get_query_var( 'sa_services' ) ) {
		return true;
	}
	$sp = stateart_services_page();
	return $sp && is_page( $sp->ID );
}

/** True on the services list or a service page. */
function stateart_is_service_page() {
	return stateart_is_services_list() || (bool) stateart_current_service();
}

add_action(
	'init',
	function () {
		if ( stateart_services_page() ) {
			return; // Real WordPress pages serve /services/ and /services/<name>/.
		}
		add_rewrite_rule( '^services/?$', 'index.php?sa_services=1', 'top' );
		add_rewrite_rule( '^services/([^/]+)/?$', 'index.php?sa_service=$matches[1]', 'top' );
	},
	5
);

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'sa_services';
		$vars[] = 'sa_service';
		return $vars;
	}
);

add_action(
	'parse_query',
	function ( $q ) {
		if ( $q->is_main_query() && ( $q->get( 'sa_services' ) || '' !== (string) $q->get( 'sa_service' ) ) ) {
			$q->is_home     = false;
			$q->is_page     = false;
			$q->is_singular = false;
			$q->set( 'page_id', 0 );
		}
	}
);

add_filter(
	'redirect_canonical',
	function ( $url ) {
		return stateart_is_service_page() ? false : $url;
	}
);

add_action(
	'template_redirect',
	function () {
		global $wp_query;
		if ( '' === (string) get_query_var( 'sa_service' ) && ! get_query_var( 'sa_services' ) ) {
			return; // Real pages: WordPress handles them.
		}
		if ( '' !== (string) get_query_var( 'sa_service' ) && ! stateart_current_service() ) {
			$wp_query->set_404();
			status_header( 404 );
		} elseif ( stateart_is_service_page() ) {
			$wp_query->is_404 = false;
			status_header( 200 );
		}
	}
);

add_filter(
	'template_include',
	function ( $template ) {
		if ( stateart_is_services_list() ) {
			return get_template_directory() . '/templates/service-list.php';
		}
		if ( stateart_current_service() ) {
			return get_template_directory() . '/templates/service-single.php';
		}
		return $template;
	},
	99
);

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( stateart_is_services_list() ) {
			return __( 'Advertising, Media & Production Services in Lahore', 'stateart' ) . ' | ' . get_bloginfo( 'name' );
		}
		$s = stateart_current_service();
		return $s ? $s['seo_title'] : $title;
	},
	15
);

add_filter(
	'body_class',
	function ( $classes ) {
		if ( stateart_is_service_page() ) {
			$classes[] = 'service-page';
		}
		return $classes;
	}
);

/** Question and answer list as <details> rows. $faq = array( array( q, a ), ... ). */
function stateart_faq_html( $faq ) {
	$o = '<div class="faq-list">';
	foreach ( $faq as $qa ) {
		if ( empty( $qa[0] ) || empty( $qa[1] ) ) {
			continue;
		}
		$o .= '<details class="faq-item rv"><summary><h3>' . esc_html( $qa[0] ) . '</h3><span class="faq-ico" aria-hidden="true">+</span></summary><p>' . esc_html( $qa[1] ) . '</p></details>';
	}
	return $o . '</div>';
}

/** Links to every service page (used on the home page and service pages). */
function stateart_service_links( $skip = '' ) {
	$o = '<ul class="svc-links">';
	foreach ( stateart_services() as $s ) {
		if ( $s['slug'] === $skip ) {
			continue;
		}
		$o .= '<li><a class="u" href="' . esc_url( $s['url'] ) . '">' . esc_html( $s['name'] ) . '</a></li>';
	}
	return $o . '</ul>';
}

/** Keep the FAQ directory and its structured data in sync. */
function stateart_faq_groups() {
	$groups = array();
	$general = stateart_home_faq();
	if ( $general ) {
		$groups['general'] = array( 'name' => 'General', 'faq' => $general );
	}
	$extra = array(
		'printing' => array(
			array( 'What affects the price of flex printing in Lahore?', 'Start with the finished banner size. A 6 ft by 3 ft banner covers 18 square feet. To compare quotes, ask for the same material, quantity and finishing, and check whether delivery and installation are included.' ),
			array( 'How much does it cost to print 500 or 1,000 visiting cards in Lahore?', 'The price depends on the paper, finish, number of printed sides and quantity. For a business card printing quote, send the artwork and ask for both quantities on the same paper so you can compare the cost per card.' ),
		),
		'signage' => array(
			array( 'How much does a 3D sign board cost in Lahore?', 'The price depends on letter height, material, lighting and installation access. Send a straight-on photo of the shopfront, the available width and height, your logo and the location. We can then quote for acrylic or metal letters with or without LEDs.' ),
			array( 'What is the difference between an LED sign board and an acrylic sign board?', 'Acrylic is a material and LED is a light source. A shop sign can use both. Acrylic letters can be unlit, lit through the face or backlit to create a halo on the wall.' ),
		),
		'outdoor-advertising' => array(
			array( 'What determines billboard advertising rates in Lahore?', 'Stateart can book the billboard for you. The location, viewing direction, lighting and dates affect the rent. We quote for the space separately from design, printing and installation.' ),
		),
		'exhibition-stands' => array(
			array( 'What do you need for exhibition stall design and fabrication in Lahore?', 'Send the venue, event dates, floor plan, stall dimensions and the number of open sides. Include the products you want to display, any storage or screen requirements and the time available for setup.' ),
		),
		'festive-decor' => array(
			array( 'What Ramadan decorations can you install for a shop or mall?', 'Options include entrance arches, lanterns, crescents and illuminated Eid greetings. Share a photo of the entrance, measurements, the city and the date the display needs to be ready.' ),
		),
		'corporate-gifts' => array(
			array( 'Can I order customised corporate Eid gifts in Pakistan?', 'Yes. We can put together branded gift boxes with items such as diaries, bottles and pens. Share your logo, quantity, budget per box, delivery cities and the date recipients need their gifts.' ),
		),
		'packaging' => array(
			array( 'How do I get a quote for custom packaging boxes in Lahore?', 'Send the product dimensions, weight, quantity and a photo. Tell us whether the box is for shipping, retail display or gifting. That helps us recommend a box style and prepare a sample before the full order.' ),
		),
	);
	foreach ( stateart_services() as $service ) {
		$slug = $service['slug'];
		$service['faq'] = array_merge( $extra[ $slug ] ?? array(), $service['faq'] ?? array() );
		foreach ( $service['faq'] as $i => $qa ) {
			if ( 'Do you work outside Lahore?' === $qa[0] ) {
				$service['faq'][ $i ][0] = sprintf( 'Do you offer %s outside Lahore?', str_replace( '&', 'and', $service['name'] ) );
			}
		}
		if ( $service['faq'] ) {
			$groups[ $slug ] = $service;
		}
	}
	return $groups;
}

/** Home page FAQ: Customizer "Question | Answer" lines. */
function stateart_home_faq() {
	return stateart_pairs( stateart_mod( 'faq' ) );
}

/**
 * Photo gallery of one service: real project photos bundled with the theme
 * (assets/img/work/<service>/NN.webp, small copy NN-s.webp). Photos marked "concept"
 * are identified in the alternative text without covering the artwork.
 */
function stateart_service_gallery( $s ) {
	if ( empty( $s['gallery'] ) ) {
		return '';
	}
	$base = get_template_directory_uri() . '/assets/img/work/';
	$videos = count( array_filter( array_column( $s['gallery'], 'video' ) ) );
	$photos = count( $s['gallery'] ) - $videos;
	$counts = array();
	if ( $photos ) {
		$counts[] = sprintf( _n( '%d photo', '%d photos', $photos, 'stateart' ), $photos );
	}
	if ( $videos ) {
		$counts[] = sprintf( _n( '%d video', '%d videos', $videos, 'stateart' ), $videos );
	}
	$o    = '<section class="svc-work pad" id="work" aria-labelledby="work-h"><div class="svc-work-head"><h2 id="work-h" class="rv">' . esc_html( $s['gallery_title'] ?? __( 'Our work', 'stateart' ) ) . '</h2><p class="rv">' . esc_html( implode( ' · ', $counts ) ) . '</p></div><ul class="svc-grid">';
	foreach ( $s['gallery'] as $i => $g ) {
		/* translators: 1: service name, 2: photo number */
		$alt = sprintf( __( '%1$s project by Stateart, photo %2$d', 'stateart' ), $s['name'], $i + 1 );
		if ( ! empty( $g['client'] ) && $g['client'] !== $s['name'] ) {
			$alt = $g['client'] . ': ' . $s['name'];
		}
		$alt = $g['alt'] ?? $alt;
		if ( ! empty( $g['concept'] ) ) {
			$alt .= ' (' . __( 'concept', 'stateart' ) . ')';
		}
        $portfolio_art = [
            'events-stages/14'=>['rogers','rogers-1',1536,1024],
            'portfolio/reidius-technologies-82'=>['reidius-technologies','reidius-technologies-1',1536,1024],
            'signage/30'=>['park-and-drink','park-and-drink-1',1536,1024],
            'printing/01'=>['oneair','oneair-1',1536,1024],
            'printing/02'=>['oneair','oneair-2',1536,1024],
            'printing/03'=>['noor-garden','noor-garden-1',1536,1024],
            'portfolio/noor-garden-75'=>['noor-garden','noor-garden-2',1536,1024],
            'portfolio/noor-garden-73'=>['noor-garden','noor-garden-3',1536,1024],
            'portfolio/noor-garden-80'=>['noor-garden','noor-garden-4',1536,1024],
            'portfolio/ninety-flags-64'=>['ninety-flags','ninety-flags-1',1536,1024],
            'portfolio/ninety-flags-70'=>['ninety-flags','ninety-flags-2',1536,1024],
            'portfolio/ninety-flags-71'=>['ninety-flags','ninety-flags-3',1536,1024],
            'portfolio/ninety-flags-72'=>['ninety-flags','ninety-flags-4',1536,1024],
            'signage/16'=>['munchie-chicken','munchie-chicken-1',1536,1024],
            'festive-decor/09'=>['miraas','miraas-1',1536,1024],
            'signage/11'=>['miraas','miraas-2',1536,1024],
            'festive-decor/04'=>['miraas','miraas-3',1536,1024],
            'portfolio/metco-3'=>['metco','metco-1',1536,1024],
            'portfolio/metco-37'=>['metco','metco-2',1536,1024],
            'portfolio/maven-16'=>['maven','maven-1',1536,1024],
            'signage/14'=>['make-up-shake-up','make-up-shake-up-1',1536,1024],
            'portfolio/instagram-display-19'=>['ucp','ucp-1',1536,1024],
            'portfolio/instagram-display-22'=>['ucp','ucp-2',1536,1024],
            'branding/01'=>['krusteez','krusteez-1',1536,1024],
            'signage/18'=>['kfc','kfc-1',1536,1024],
            'signage/29'=>['kfc','kfc-2',1536,1024],
            'portfolio/kfc-94'=>['kfc','kfc-3',1536,1024],
            'exhibition-stands/01'=>['hydro-water','hydro-water-1',1536,1024],
            'interiors-fit-outs/01'=>['hydro-water','hydro-water-2',1536,1024],
            'events-stages/31'=>['horwin','horwin-1',1536,1024],
            'signage/01'=>['hari-bhavanam','hari-bhavanam-1',1536,1024],
            'events-stages/32'=>['haier','haier-1',1536,1024],
            'portfolio/h2o-water-79'=>['h2o-water','h2o-water-1',1536,1024],
            'exhibition-stands/03'=>['gsk','gsk-1',1536,1024],
            'signage/15'=>['gold-arena-jewellers','gold-arena-jewellers-1',1536,1024],
            'exhibition-stands/04'=>['lahore-sky-exhibition','lahore-sky-exhibition-1',1536,1024],
            'outdoor-advertising/04'=>['coca-cola','coca-cola-1',1536,1024],
            'signage/32'=>['ceylon-city-mart','ceylon-city-mart-1',1536,1024],
            'signage/12'=>['cdb-properties','cdb-properties-1',1536,1024],
            'signage/13'=>['cdb-properties','cdb-properties-2',1536,1024],
        ];
        if (isset($portfolio_art[$g['src']])) {
            [$g['case'], $g['artwork'], $g['w'], $g['h']] = $portfolio_art[$g['src']];
            if ('ucp' === $g['case']) {
                $g['client'] = 'UCP';
                $alt = 'ucp-1' === $g['artwork'] ? 'UCP Instagram swing photo booth' : 'UCP Instagram cloud photo booth';
            }
            $g['concept'] = true;
            $alt .= ' (concept)';
        }
		$big  = $base . $g['src'] . '.webp';
		$more = '';
        if ( ! empty( $g['story'] ) ) {
            $story = array_map( 'esc_html', $g['story'] );
            $more = '<div class="clip-caption"><strong>' . $story[0] . '</strong>';
            foreach ( [1 => 'Design idea', 2 => 'Process', 3 => 'Output'] as $k => $label ) {
                $more .= '<p><b>' . $label . '</b> ' . $story[$k] . '</p>';
            }
            $more .= '<details lang="ur" dir="rtl"><summary>اردو ترجمہ</summary><strong>' . $story[4] . '</strong>';
            foreach ( [5 => 'ڈیزائن کا خیال', 6 => 'تیاری کے مراحل', 7 => 'نتیجہ'] as $k => $label ) {
                $more .= '<p><b>' . $label . '</b> ' . $story[$k] . '</p>';
            }
            $more .= '</details></div>';
        }
        if ( ! empty( $g['caption'] ) ) {
            $more = '<div class="clip-caption"><strong>' . esc_html( $g['caption'] ) . '</strong><br>' . esc_html( $g['description'] ?? '' ) . '</div>';
        }
		if ( ( ! empty( $s['slug'] ) || $g['src']==='exhibition-stands/04' ) && ! empty( $g['case'] ) ) {
			$more = '<a class="portfolio-link" href="' . esc_url( stateart_case_url( $g['case'] ) ) . '">' . esc_html( $g['client'] ) . ' · View project ↗</a>';
		}
		if ( ! empty( $g['video'] ) ) {
			$o .= '<li class="svc-shot"><video controls playsinline muted preload="none" width="' . (int) $g['w'] . '" height="' . (int) $g['h'] . '" poster="' . esc_url( $big ) . '" src="' . esc_url( $base . $g['src'] . '.mp4' ) . '" aria-label="' . esc_attr( $alt ) . '"></video><p class="clip-caption">' . esc_html( $alt ) . '</p>' . $more . '</li>';
			continue;
		}
		$small = $base . $g['src'] . '-s.webp';
        $small_w = 640;
        if(isset($g['artwork'])) {
            $small = $big = stateart_asset('img/studies/'.$g['artwork'].'.webp');
            if ( file_exists( get_template_directory() . '/assets/img/studies/' . $g['artwork'] . '-800.webp' ) ) {
                $small   = stateart_asset( 'img/studies/' . $g['artwork'] . '-800.webp' );
                $small_w = 800;
            }
        }
		$o   .= '<li class="svc-shot"><a href="' . esc_url( $big ) . '" data-lb="' . (int) $i . '" aria-label="' . esc_attr( sprintf( __( 'Open photo: %s', 'stateart' ), $alt ) ) . '">';
		$o   .= '<img src="' . esc_url( $small ) . '" srcset="' . esc_url( $small ) . ' ' . $small_w . 'w, ' . esc_url( $big ) . ' 1400w" sizes="(max-width:700px) 50vw, 33vw" width="' . (int) $g['w'] . '" height="' . (int) $g['h'] . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async">';
		$o .= '</a>' . $more . '</li>';
	}
	$o .= '</ul>';
	if ( 'branding' === ( $s['slug'] ?? '' ) ) {
		$logos = array(
			array( '21', 'AquaSafe', 101, 66 ),
			array( '08', 'Bahria Sky', 51, 44 ),
			array( '05', 'Client crest', 60, 61 ),
			array( '20', 'Client crest', 54, 55 ),
			array( '47', 'CompuMSTR', 178, 35 ),
			array( '46', 'Cover Me', 183, 30 ),
			array( '38', 'Flippin Pizza', 105, 78 ),
			array( '57', 'GBA Group', 144, 65 ),
			array( '45', 'Ginza', 109, 83 ),
			array( '58', 'GlobBiz Avenue Gwadar', 89, 74 ),
			array( '60', 'Gwadar CPEC Holding', 131, 55 ),
			array( '07', 'Lahore Sky', 73, 57 ),
			array( '56', 'Lahore crest', 66, 66 ),
			array( '54', 'Master Plastic Pack', 84, 40 ),
			array( '61', 'Smart Green Farms', 164, 56 ),
			array( '29', 'Stoon', 90, 58 ),
			array( '43', 'Studio 5D', 123, 33 ),
			array( '26', 'Tech Work', 43, 61 ),
			array( '59', 'The Grand City', 110, 62 ),
			array( '28', 'Time Machine', 63, 78 ),
			array( '55', 'Wise Pakistan', 62, 62 ),
			array( '09', 'Wise Wheels', 73, 27 ),
		);
		$o .= '<h3 id="brand-logos" style="margin:3rem 0 1.5rem">' . esc_html__( 'Logos', 'stateart' ) . '</h3>';
		$o .= '<ul aria-labelledby="brand-logos" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(150px,100%),1fr));gap:1px;background:var(--line,#DFCDC9);padding:0;list-style:none">';
		foreach ( $logos as list( $id, $name, $width, $height ) ) {
			$file = '/uploads/2026/12/stateart-img-logos-' . $id . '.webp';
			$url  = file_exists( WP_CONTENT_DIR . $file ) ? content_url( $file ) : get_template_directory_uri() . '/assets/img/logos/' . $id . '.webp';
			$o .= '<li style="display:grid;place-items:center;background:white;min-height:136px;padding:14px">';
			$o .= '<img loading="lazy" style="max-width:100%;height:auto" src="' . esc_url( $url ) . '" width="' . $width . '" height="' . $height . '" alt="' . esc_attr( $name ) . '"></li>';
		}
		$o .= '</ul>';
	}
	return $o . '</section>';
}

add_action(
	'wp_footer',
	function () {
		$case = function_exists( 'stateart_current_case' ) ? stateart_current_case() : null;
		if ( ! stateart_current_service() && empty( $case['gallery'] ) && empty( stateart_topic()['gallery'] ) ) {
			return;
		}
		?>
<div class="lb" id="lb" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Photo viewer', 'stateart' ); ?>" hidden><img alt=""><p class="lb-cap"></p><button type="button" class="lb-x" aria-label="<?php esc_attr_e( 'Close', 'stateart' ); ?>">&times;</button><button type="button" class="lb-p" aria-label="<?php esc_attr_e( 'Previous photo', 'stateart' ); ?>">&larr;</button><button type="button" class="lb-n" aria-label="<?php esc_attr_e( 'Next photo', 'stateart' ); ?>">&rarr;</button></div>
<script>(function(){var b=document.getElementById('lb'),a=[].slice.call(document.querySelectorAll('[data-lb]'));if(!b||!a.length)return;var im=b.querySelector('img'),cp=b.querySelector('.lb-cap'),i=0,last=null;function show(n){i=(n+a.length)%a.length;var x=a[i],t=x.querySelector('img');im.src=x.href;im.alt=t.alt;cp.textContent=t.alt+'  ·  '+(i+1)+' / '+a.length}function open(n){last=document.activeElement;show(n);b.hidden=false;document.documentElement.style.overflow='hidden';b.querySelector('.lb-x').focus()}function shut(){b.hidden=true;im.src='';document.documentElement.style.overflow='';if(last)last.focus()}a.forEach(function(x,n){x.addEventListener('click',function(e){e.preventDefault();open(n)})});b.querySelector('.lb-x').onclick=shut;b.querySelector('.lb-p').onclick=function(){show(i-1)};b.querySelector('.lb-n').onclick=function(){show(i+1)};b.addEventListener('click',function(e){if(e.target===b)shut()});document.addEventListener('keydown',function(e){if(b.hidden)return;if(e.key==='Escape')shut();if(e.key==='ArrowLeft')show(i-1);if(e.key==='ArrowRight')show(i+1)})})();</script>
		<?php
	}
);
