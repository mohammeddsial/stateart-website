<?php
/** Approved service content for the shared service template and search metadata. */
defined( 'ABSPATH' ) || exit;

function stateart_trophy_service( $service ) {
	$service['title_k']   = 'Custom trophies';
	$service['title']     = 'in Lahore';
	$service['seo_title'] = 'Custom Trophies in Lahore | Cricket & Awards | Stateart';
	$service['desc']      = 'Order custom trophies in Lahore for cricket tournaments, schools and corporate events. Compare cups, player awards and plaques. Get a quote from Stateart.';
	$service['cover']     = stateart_asset( 'img/studies/oz-champions-trophy-2025-1.webp' );
	$service['phone']     = '+923286132802';
	$service['lead']      = 'Stateart designs and makes custom trophies in Lahore for cricket tournaments, schools and corporate events. Choose a championship cup for the team, a cricket bat and ball for a player, or a plaque for a guest of honour.';
	$service['guide']     = array(
		'anchors'          => true,
		'comparison_title' => 'Which award suits your event?',
		'options'          => array(
			array( 'Championship cups', 'Choose a taller cup for the winning team and a smaller version for the runners-up. Keep the event name and year in the same position on both bases so the pair reads clearly in the team photo.' ),
			array( 'Individual cricket trophies', 'A bat, ball or set of wickets identifies the sport at a glance. Use a shared base design and change the category for Best Batter, Best Fielder or Player of the Match.' ),
			array( 'School and corporate awards', 'A star trophy works well for a series of achievement awards. A presentation plaque or commemorative plate gives you more room for a crest, a dedication and the date.' ),
		),
		'price_title'      => 'How much do custom trophies cost in Lahore?',
		'price_factors'    => array(
			'The price depends on the size, design, finish and quantity in each category. List the team cups separately from individual awards so you can compare the cost per piece.',
			'A shared shape with different titles needs fewer design variations than a separate shape for each category. Tell us whether each award also needs a recipient’s name or logo.',
			'Include presentation cases, packing and the delivery location in your brief. Ask for these costs separately when comparing quotes.',
		),
		'quote_title'      => 'Get a trophy quote',
		'quote_checklist'  => array(
			'List each award title, quantity, approximate height and preferred finish. Send your logo and the exact spelling of names you already know.',
			'Include the ceremony date, delivery address and any presentation cases you need.',
		),
		'quote_note'       => 'For example, a six-piece cricket order could include a winners’ cup, a runners-up cup and four player awards. Tell us which names will only be known on match day.',
		'office'           => array(
			'phone'   => '0328 6132802',
			'address' => 'Plot No. 90, Suite B-7, 1st Floor, Main Kanal Road, Gulberg-II, Lahore',
			'hours'   => 'Monday to Friday, 10 am to 7 pm. We take an hour for lunch and pause for Friday prayers.',
		),
		'projects_title'   => 'Trophies and awards we have made',
		'projects'         => array(
			array( 'oz-champions-trophy-2025', 'OZ Champions Trophy 2025', 'For the Lahore Sky cricket event at Bahria Cricket Stadium, Stateart made two team trophies and four individual awards. The set included Best Batter, Best Fielder, Most Valuable Player and Man of the Match.' ),
			array( 'alfa-oz-sports', 'Alfa OZ Sports event presentation', 'See the stage and LED backdrop for the Alfa OZ Sports ballroom event. This project shows how the team crest appears behind the speakers and guests in presentation photographs.' ),
			array( 'uet-lahore', 'UET Lahore convocation plate', 'The university crest and ceremony date sit inside a red and gold rim. The university name follows the curve of the plate for the 32nd convocation.' ),
			array( 'martial-arts-award', 'Unifight Award of Excellence', 'The championship details and award title share a circular plate. Contrasting lettering helps the title stand out inside the presentation case.' ),
		),
	);
	$service['process_title'] = 'From award list to presentation';
	$service['process'] = array(
		'Send your categories, quantities, logo, event date and delivery location. We confirm the proposed sizes and schedule.',
		'We sketch the trophy shape and place the award title, event identity and recipient’s name on the design.',
		'Check the wording and finish before production. For a tournament, agree on the text for any awards decided during the final.',
		'We check the finished pieces against your list and group them in presentation order.',
	);
	$service['faq_title'] = 'Custom trophy FAQs';
	$service['faq'] = array(
		array( 'Where can I order custom trophies in Lahore?', 'Contact Stateart in Gulberg-II, Lahore, on 0328 6132802 or send a project brief. Include your award categories, quantities, delivery location and ceremony date.' ),
		array( 'What determines the price of a cricket trophy?', 'Size, shape, finish, quantity and personalised lettering affect the price. To compare options, request separate prices for team cups, individual trophies, presentation cases and delivery.' ),
		array( 'Can we order matching team and individual trophies?', 'Yes. We can repeat the finish and base design across different sizes, then change the motif or title for each category.' ),
		array( 'What if we only know the winners on the day?', 'Use the event name, year and award category on each base. If you need individual names, share the announcement schedule so we can check whether there is time to add them.' ),
		array( 'Can we add our school crest, company logo or player names?', 'Yes. Send the logo artwork and a list with one row for each award. Check names, dates and category titles on the layout before approving production.' ),
		array( 'How early should we order trophies?', 'Send your event date as soon as you have an award list. The schedule depends on design approval, quantity, personalisation and delivery. We confirm timing after reviewing the brief.' ),
		array( 'What do you need for a quote?', 'Send the number of trophies in each category, approximate height, preferred finish, delivery location and event date. Include any logo or artwork you want to use.' ),
	);
	// Keep the KPL photos separate from the OZ event references.
	$service['gallery'][] = array(
		'src' => 'studies/oz-champions-trophy-2025-1', 'artwork' => 'oz-champions-trophy-2025-1',
		'client' => 'OZ Champions Trophy 2025', 'case' => 'oz-champions-trophy-2025',
		'alt' => 'Winning team trophy for the Lahore Sky cricket tournament (AI mockup)',
		'w' => 1536, 'h' => 1024, 'concept' => false, 'video' => false,
	);
	return $service;
}

function stateart_trophy_graph( $graph, $p ) {
	$sv = $p['service'];
	foreach ( $graph as &$node ) {
		$types = (array) $node['@type'];
		if ( in_array( 'Organization', $types, true ) ) {
			$node['telephone']    = $sv['phone'];
			$node['openingHours'] = 'Mo-Fr 10:00-19:00';
			$node['sameAs']       = array( 'https://www.facebook.com/stateartpk/', 'https://www.linkedin.com/company/stateartpk/', 'https://www.tiktok.com/@stateartpk', 'https://x.com/stateartpk' );
		} elseif ( in_array( 'WebPage', $types, true ) ) {
			$node['mainEntity'] = array( '@id' => $p['url'] . '#service' );
			$node['hasPart']    = array( '@id' => $p['url'] . '#faq' );
			$node['breadcrumb'] = array( '@id' => $p['url'] . '#breadcrumb' );
		} elseif ( in_array( 'Service', $types, true ) ) {
			$node['name']             = 'Custom trophies in Lahore';
			$node['serviceType']      = 'Custom trophies and presentation awards';
			$node['description']      = $sv['lead'];
			$node['image']            = $sv['cover'];
			$node['mainEntityOfPage'] = array( '@id' => $p['url'] . '#webpage' );
			$node['areaServed']       = array( '@type' => 'City', 'name' => 'Lahore', 'containedInPlace' => array( '@type' => 'Country', 'name' => 'Pakistan' ) );
		}
	}
	unset( $node );
	return $graph;
}
