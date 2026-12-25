<?php
/** Resolve /urdu/... to the published WordPress object behind the matching English address. */
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/localize.php';

function stateart_is_urdu() {
	return defined( 'STATEART_URDU_PATH' );
}

function stateart_public_path() {
	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH );
	return '/' . ltrim( (string) $path, '/' );
}

add_filter( 'request', static function ( $vars ) {
	if ( is_admin() || ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
		return $vars;
	}
	$path = stateart_public_path();
	if ( ! preg_match( '~^/urdu(?:/([a-z0-9-]+(?:/[a-z0-9-]+)?))?/?$~D', $path, $matches ) ) {
		return $vars;
	}
	$slug = $matches[1] ?? '';
	if ( '' === $slug ) {
		$query = array( 'page_id' => (int) get_option( 'page_on_front' ) );
	} elseif ( 'estimator' === $slug ) {
		$query = array();
	} elseif ( 'case-studies' === $slug ) {
		$query = array( 'sa_cases' => '1' );
	} elseif ( 0 === strpos( $slug, 'case-studies/' ) ) {
		$query = array( 'sa_case' => basename( $slug ) );
	} else {
		$page = get_page_by_path( $slug, OBJECT, array( 'page', 'post' ) );
		if ( ! $page || 'publish' !== $page->post_status || $page->post_password || 'urdu' === $slug ) {
			return $vars;
		}
		$query = 'post' === $page->post_type ? array( 'p' => $page->ID ) : array( 'page_id' => $page->ID );
	}
	define( 'STATEART_URDU_PATH', '/' . ( '' === $slug ? '' : $slug . '/' ) );
	require_once __DIR__ . '/urdu.php';
	return $query;
}, 20 );

add_filter( 'redirect_canonical', static function ( $url ) {
	return stateart_is_urdu() ? false : $url;
}, 100 );

/** Address with the closing slash for a public route that WordPress does not redirect itself, or ''. */
function stateart_slash_target( $path ) {
	return preg_match( '~^/(?:urdu(?:/[a-z0-9-]+){0,2}|(?:services|case-studies)(?:/[a-z0-9-]+)?)$~D', $path ) ? $path . '/' : '';
}

// One address per page: /urdu/contact and /services/signage used to answer 200 beside the slashed address.
add_action( 'template_redirect', static function () {
	if ( is_404() || is_preview() || ! get_option( 'permalink_structure' ) || ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
		return;
	}
	$target = stateart_slash_target( stateart_public_path() );
	if ( '' === $target ) {
		return;
	}
	$query = wp_unslash( $_SERVER['QUERY_STRING'] ?? '' );
	wp_safe_redirect( home_url( $target ) . ( '' !== $query ? '?' . $query : '' ), 301 );
	exit;
}, 2 );

add_action( 'template_redirect', static function () {
	if ( ! stateart_is_urdu() || is_404() ) {
		return;
	}
	$path = STATEART_URDU_PATH;
	ob_start( static function ( $html ) use ( $path ) {
		return stateart_render_urdu( $html, $path, home_url(), get_template_directory_uri() . '/assets' );
	} );
}, 3 );

/**
 * English pages carry their Urdu copy in <details lang="ur">. The /urdu/ page is where readers find it,
 * so the English page leaves it out. The markup stays in the source because the guides build their Urdu page from it.
 */
function stateart_without_urdu_copy( $html ) {
	$clean = preg_replace( '~\s*<details\b[^>]*\blang=["\']ur["\'][^>]*>.*?</details>~is', '', $html );
	return is_string( $clean ) ? $clean : $html;
}

// Outside the page editor buffer (5), so saved edits keep their positions, and inside the schema one (2).
add_action( 'template_redirect', static function () {
	if ( ! stateart_is_urdu() && ! is_404() ) {
		ob_start( 'stateart_without_urdu_copy' );
	}
}, 4 );
add_filter( 'the_content_feed', 'stateart_without_urdu_copy' );

add_action( 'wp_head', static function () {
	if ( is_404() || is_search() || is_feed() || is_preview() ) {
		return;
	}
	$path = stateart_is_urdu() ? STATEART_URDU_PATH : stateart_public_path();
	if ( ! preg_match( '~^/(?:[a-z0-9-]+/){0,2}$~D', $path ) ) {
		return;
	}
	foreach ( array( 'en' => $path, 'ur' => '/urdu' . $path ) as $lang => $href ) {
		echo '<link rel="alternate" hreflang="' . $lang . '" href="' . esc_url( home_url( $href ) ) . '">' . "\n";
	}
}, 4 );
