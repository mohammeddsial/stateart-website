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
		$s['url']          = stateart_service_url( $s['slug'] );
		$all[ $s['slug'] ] = $s;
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
			return __( 'Services: Printing, Signage & Advertising in Lahore', 'stateart' ) . ' | ' . get_bloginfo( 'name' );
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

/** Home page FAQ: Customizer "Question | Answer" lines. */
function stateart_home_faq() {
	return stateart_pairs( stateart_mod( 'faq' ) );
}
