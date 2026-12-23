<?php
/** Present assigned WordPress menu entries in departments, without adding unpublished links. */
defined( 'ABSPATH' ) || exit;

function stateart_nav_departments( $items ) {
	$definitions = array(
		'Creative & Branding'       => 'branding custom-calligraphy',
		'Events & Activations'      => 'brand-activations trade-marketing events-stages exhibition-stands exhibition-stall-fabrication festive-decor lights',
		'Outdoor & Signage'         => 'outdoor-advertising billboard-advertising transit-advertising digital-outdoor-advertising signage 3d-sign-boards vehicle-branding retail-branding smd-screens',
		'Printing & Fabrication'    => 'printing flex-printing packaging albums flags corporate-gifts trophies medals architectural-models interiors-fit-outs sculptures-monuments project-execution',
		'Advertising & Strategy'    => 'advertising-agency campaign-strategy creative-campaigns market-research public-relations',
		'Media Planning & Buying'   => 'media-planning newspaper-advertising',
		'Digital Marketing'         => 'digital-marketing social-media-management seo',
		'Production & Films'        => 'video-production tvc-production commercial-photography animation',
		'Other services'           => '',
	);
	$groups = array_fill_keys( array_keys( $definitions ), array() );
	$lookup = array();
	foreach ( $definitions as $label => $slugs ) {
		foreach ( array_filter( explode( ' ', $slugs ) ) as $slug ) {
			$lookup[ $slug ] = $label;
		}
	}
	foreach ( $items as $item ) {
		$slug = basename( (string) wp_parse_url( $item['url'], PHP_URL_PATH ) );
		$groups[ $lookup[ $slug ] ?? 'Other services' ][] = $item;
	}
	return array_filter( $groups );
}

function stateart_department_links( $items, $location ) {
	$mobile = 'mobile' === $location;
	$footer = 'footer' === $location;
	$groups = stateart_nav_departments( $items );
	echo '<div class="sa-groups">';
	foreach ( $groups as $label => $links ) {
		$title = esc_html( stateart_ui_label( $label ) );
		if ( $mobile ) {
			$current = in_array( true, array_column( $links, 'current' ), true );
			echo '<details class="sa-dept"' . ( $current ? ' open' : '' ) . '><summary>' . $title . '</summary>';
		} else {
			echo '<div class="sa-dept"><p class="sa-dept-title">' . $title . '</p>';
		}
		echo '<ul' . ( $mobile ? ' class="menu-sub"' : '' ) . '>';
		foreach ( $links as $link ) {
			echo '<li><a' . ( $footer ? ' class="u"' : '' ) . ' href="' . esc_url( $link['url'] ) . '"' . stateart_menu_attrs( $link ) . '>' . esc_html( stateart_ui_label( $link['title'] ) ) . '</a></li>';
		}
		echo '</ul>' . ( $mobile ? '</details>' : '</div>' );
	}
	echo '</div>';
}

