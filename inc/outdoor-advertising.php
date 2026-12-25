<?php
/** Page-specific facts shared by the campaign guide, search snippets and structured data. */
defined( 'ABSPATH' ) || exit;

function stateart_outdoor_service( $service ) {
	$service['seo_title'] = 'Outdoor Advertising Agency in Lahore | Stateart';
	$service['desc'] = 'Plan outdoor advertising in Lahore with Stateart. Compare billboards, digital screen airtime, pole streamers and vehicle branding by route and budget.';
	$service['statement'] = 'Where should your campaign appear along the route?';
	$service['lead'] = 'Stateart plans out-of-home (OOH) advertising in Lahore. We book billboard space and digital screen airtime, then adapt the artwork for each site. Our in-house team prints and installs pole signs, streamers and vehicle graphics.';
	$service['cover'] = stateart_asset( 'img/studies/oz-developers-4.webp' );
	$service['items'] = array( 'Billboard space booking', 'Digital screen airtime', 'Pole signs and streamers', 'Vehicle and fleet graphics', 'Retail and event displays', 'Outdoor campaign design, printing and installation' );
	$service['phone'] = '+923286132802';
	$service['faq'] = array(
		array( 'Can I book time on an existing digital screen?', 'Yes. Stateart books ad slots on digital billboards and SMD screens. Send the location, dates and clip length. We check availability, daily hours and plays per hour before booking.' ),
		array( 'How do I plan an outdoor campaign for a Lahore store opening?', 'Mark the entrance and the last turn on a map. For a store in Gulberg, use a billboard or screen on the approach to introduce the offer, then consider a permitted directional sign near the turn. Check visibility from the correct lane before booking.' ),
		array( 'What should a multi-site outdoor advertising quote include?', 'Ask for a separate line for each location, with the format, dates and media charge. List artwork versions, production, installation and removal separately. For screens, include the playback schedule and the reporting available.' ),
		array( 'Can Stateart print and install an ad on a site I have already booked?', 'Yes. Send the site dimensions, the media owner’s artwork specifications, the access window and a photo of the frame. We can quote for production and fitting separately.' ),
		array( 'Who arranges permission for an outdoor display?', 'Agree with the site owner and installation team who will obtain the required permissions. We check the approved position, dates and access before installation. A proposed location is subject to availability.' ),
		array( 'How soon can an outdoor campaign go live?', 'The schedule depends on site confirmation, artwork approval, production and installation access. Share your launch date and the number of sites so we can confirm the production deadline before you book.' ),
		array( 'Can I use one design on a billboard and a vehicle?', 'Yes, with a separate layout for each surface. On a billboard we check the headline at a distance. On a vehicle we keep the logo and contact details clear of doors, handles and panel seams.' ),
		array( 'How can I check each installation?', 'Stateart sends installation photos. For a multi-site campaign, agree on a location list and the views you need before fitting, including night views for illuminated displays.' ),
	);
	return $service;
}

function stateart_outdoor_graph( $graph, $p ) {
	$service = $p['service'];
	foreach ( $graph as &$node ) {
		$type = (array) $node['@type'];
		if ( in_array( 'Organization', $type, true ) ) {
			$node['telephone'] = $service['phone'];
			$node['openingHours'] = 'Mo-Fr 10:00-19:00';
			$node['sameAs'] = array( 'https://www.facebook.com/stateartpk/', 'https://www.linkedin.com/company/stateartpk/', 'https://www.tiktok.com/@stateartpakistan', 'https://x.com/stateartpk' );
		} elseif ( in_array( 'WebPage', $type, true ) ) {
			$node['mainEntity'] = array( '@id' => $p['url'] . '#service' );
			$node['hasPart'] = array( '@id' => $p['url'] . '#faq' );
			$node['breadcrumb'] = array( '@id' => $p['url'] . '#breadcrumb' );
		} elseif ( in_array( 'Service', $type, true ) ) {
			$node['image'] = $service['cover'];
			$node['description'] = $service['lead'];
			$node['alternateName'] = 'Out-of-home advertising in Lahore';
			$node['mainEntityOfPage'] = array( '@id' => $p['url'] . '#webpage' );
			$node['areaServed'] = array( '@type' => 'City', 'name' => 'Lahore', 'containedInPlace' => array( '@type' => 'Country', 'name' => 'Pakistan' ) );
		}
	}
	unset( $node );
	return $graph;
}
