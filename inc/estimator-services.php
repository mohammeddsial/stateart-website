<?php
/** Public service pages supplement the estimator's built-in calculators. */
defined( 'ABSPATH' ) || exit;

function stateart_estimator_directory() {
	$root = stateart_services_page();
	if ( ! $root || 'publish' !== $root->post_status || '' !== $root->post_password ) {
		return array();
	}
	$topics = stateart_topics();
	$pages  = get_pages( array(
		'parent'      => $root->ID,
		'post_status' => 'publish',
		'sort_column' => 'menu_order,post_title',
	) );
	$items = array();
	foreach ( $pages as $page ) {
		$slug = $page->post_name;
		if ( '' !== $page->post_password || ! $slug || in_array( $slug, array( 'flex-printing', 'smd-screens' ), true ) ) {
			continue;
		}
		$name = trim( wp_strip_all_tags( html_entity_decode( $page->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8' ), true ) );
		$name = preg_replace( '/ in Lahore$/i', '', $name );
		if ( '' === $name ) {
			continue;
		}
		$items[] = array(
			'id'    => rawurldecode( $slug ),
			'name'  => $name,
			'ur'    => stateart_ur_text( $name ),
			'media' => in_array( $slug, array( 'media-planning', 'advertising-agency', 'creative-campaigns', 'brand-activations', 'trade-marketing', 'transit-advertising', 'digital-outdoor-advertising', 'newspaper-advertising', 'digital-marketing', 'video-production', 'public-relations' ), true ) || 'media-planning' === ( $topics[ $slug ]['parent'] ?? '' ),
		);
	}
	return $items;
}

function stateart_estimator_data() {
	$data = wp_json_encode( stateart_estimator_directory(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
	return '<script id="sa-service-pages" type="application/json">' . $data . '</script>';
}

function stateart_estimator_html( $html ) {
	$charset = '<meta charset="utf-8">';
	$html = str_replace( $charset, $charset . stateart_estimator_data(), $html );
	if ( ! function_exists( 'stateart_style_current' ) ) {
		return $html;
	}
	$html = str_replace( 'name="theme-color" content="#451638"', 'name="theme-color" content="' . stateart_style_main_color() . '"', $html );
	return stateart_style_inject( $html, stateart_style_current() );
}

// Refresh both ends of the quotation flow on publication, edits, moves and removal.
function stateart_estimator_purge( $id, $page, $update = false, $before = null ) {
	if ( 'page' !== $page->post_type ) {
		return;
	}
	$root = get_page_by_path( 'services' );
	foreach ( array( $page, $before ) as $item ) {
		if ( ! $item || 'publish' !== $item->post_status ) {
			continue;
		}
		if ( 'services' === $item->post_name || ( $root && (int) $item->post_parent === (int) $root->ID ) ) {
			foreach ( array( '/estimator/', '/urdu/estimator/', '/contact/', '/urdu/contact/' ) as $path ) {
				do_action( 'litespeed_purge_url', home_url( $path ) );
			}
			break;
		}
	}
}
add_action( 'wp_after_insert_post', 'stateart_estimator_purge', 10, 4 );
add_action( 'deleted_post', 'stateart_estimator_purge', 10, 2 );
