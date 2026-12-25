<?php
/** Outdoor campaign data for the shared service template, guide and gallery. */
defined( 'ABSPATH' ) || exit;

$work = array(
	array( 'oz-developers', 'oz-developers-4', 'Lahore Sky', 'Lahore Sky truck carrying an illuminated scale model for OZ Developers' ),
	array( 'oz-developers', 'oz-developers-2', 'Lahore Sky', 'Outdoor campaign panels for OZ Developers', 'For Lahore Sky, the roadside panels put the tower above the project name. The OZ Developers case study shows how we adapted the same design for an exhibition stand and an illuminated model. The vehicle display is a concept.' ),
	array( 'punjab-government', 'punjab-government-1', 'Gulberg, Lahore', 'Punjab Government anniversary panel above traffic at sunset', 'For the Punjab Government, the anniversary panel sits high above traffic. A bold silhouette lets approaching drivers recognise the subject before they can read the lettering.' ),
	array( 'forks-n-knives', 'forks-n-knives-1', 'Bahria Town', 'Two illuminated Forks n Knives lunch offer panels on Main Boulevard', 'On Main Boulevard, two roadside lightboxes advertise a lunch deal. The layout gives the price and offer the most space so passing customers can read them at night.' ),
	array( 'miraas', 'miraas-5', 'Miraas', 'Seafood campaign on a Bahria Town roadside lightbox' ),
	array( 'coca-cola', 'coca-cola-1', 'Coca-Cola', 'Branded festive gateway spanning the road' ),
	array( 'punjab-government', 'punjab-government-2', 'Punjab Government', 'Illuminated roadside cutout after dark' ),
	array( 'oz-developers', 'oz-developers-6', 'Lahore Sky', 'Welcome banner for the Lahore Sky campaign' ),
	array( 'oz-developers', 'oz-developers-5', 'OZ Developers', 'Shahid Afridi campaign posters for Lahore Sky' ),
	array( 'islamabad-golf-city', 'islamabad-golf-city-4', 'Islamabad Golf City', 'Four sponsor pennants' ),
	array( 'islamabad-golf-city', 'islamabad-golf-city-3', 'Islamabad Golf City', 'Backlit promotional panel' ),
	array( 'islamabad-golf-city', 'islamabad-golf-city-2', 'Islamabad Golf City', 'Side profile of the display in daylight' ),
	array( 'fwo', 'fwo-4', 'FWO', '55th Raising Day display' ),
	array( 'ninety-flags', 'ninety-flags-1', 'Ninety Homes', 'Navy residential campaign flag' ),
	array( 'ninety-flags', 'ninety-flags-2', 'Ninety Housing', 'Brick red housing campaign flag' ),
	array( 'ninety-flags', 'ninety-flags-3', 'Ninety Farms', 'Green outdoor flag for the farms campaign' ),
	array( 'ninety-flags', 'ninety-flags-4', 'Ninety Tower', 'Blue flag for the tower campaign' ),
	array( 'kips-school', 'kips-school-1', 'KIPS School', 'Roadside sign near Clock Tower' ),
	array( 'toppy', 'toppy-7', 'Toppy', 'Stop the Slice campaign artwork' ),
);

// Only finished artwork belongs in this gallery. Keep each case linked to its client.
$s['gallery'] = array();
$projects     = array();
foreach ( $work as $job ) {
	$s['gallery'][] = array(
		'src'     => $job[1],
		'artwork' => $job[1],
		'case'    => $job[0],
		'client'  => $job[2],
		'alt'     => $job[3] . ' (AI mockup)',
		'w'       => 1536,
		'h'       => 1024,
	);
	if ( isset( $job[4] ) ) {
		$projects[] = array( $job[0], $job[2], $job[4] );
	}
}

$s['process_title'] = 'From site check to installation';
$s['process'] = array(
	'Send the target area, campaign dates and budget. We compare sites and formats and confirm who handles permissions.',
	'We check dimensions, sightlines, lighting and access, then send a layout for each format for approval.',
	'Our team prints and fabricates the displays, installs them on the agreed dates and sends site photos.',
	'We arrange any agreed maintenance and removal at the end of the campaign.',
);
$s['faq_title'] = 'Outdoor advertising FAQs';
$s['guide'] = array(
	'anchors'          => true,
	'comparison_title' => 'Choosing an outdoor advertising format in Lahore',
	'options'          => array(
		array( 'Billboards and hoardings', 'Choose a large, fixed display for a product launch or a property campaign. For a site on Main Boulevard in Gulberg, check the view from the approaching lane before deciding how large the headline needs to be.' ),
		array( 'Digital screen airtime', 'Run a timed offer on an existing screen. For example, ask which screens near a restaurant are available during the lunch rush and how often the offer will appear.' ),
		array( 'Pole signs and streamers', 'Use repeated displays to guide visitors along a route. For an event, put the name on each panel and reserve the direction arrow for the approach to the turn.' ),
		array( 'Vehicle and fleet branding', 'Choose vehicle graphics when the route matters more than a single location. Send side and rear photos of each vehicle type so we can fit the design around doors and windows.' ),
		array( 'Retail and event displays', 'For a restaurant offer or a mall activation, use a lightbox or freestanding panel close to the point of sale. Check how the message reads in daylight and after dark.' ),
	),
	'price_title'      => 'What does outdoor advertising cost in Lahore?',
	'price_factors'    => array(
		'Start with a list of sites. For each one, record the map pin, viewing direction, display size and dates. Compare the booking charge for the full route before adding production costs.',
		'For example, a seven-day route with six printed pole signs and two screens needs two different estimates. Price the six prints and fittings by size and quantity. Price the two screens by scheduled hours and plays.',
		'Design and production. List the sizes, quantities, print materials and number of artwork versions. A second layout for a vehicle changes the design work.',
		'Installation and removal. Include transport, height, access hours and any lifting equipment. Agree on maintenance visits and a removal date before signing off.',
	),
	'quote_title'      => 'Get an outdoor advertising quote',
	'quote_checklist'  => array( 'Send a map pin for each proposed site, or mark the route and the direction of travel.', 'Include the campaign dates, budget and any artwork you already have.' ),
	'quote_note'       => 'Tell us whether you need a booking or already have a site. For a digital ad, include the clip length and preferred hours.',
	'office'           => array(
		'phone'   => '0328 6132802',
		'address' => 'Plot No. 90, Suite B-7, 1st Floor, Main Canal Road, Gulberg-II, Lahore',
		'hours'   => 'Monday to Friday, 10 am to 7 pm. We take an hour for lunch and pause for Friday prayers.',
	),
	'projects_title'   => 'Outdoor campaigns in Lahore',
	'projects'         => $projects,
);
