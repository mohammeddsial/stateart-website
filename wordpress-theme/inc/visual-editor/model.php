<?php
/** Read-only render model for the edit canvas. Values use the same keys as the public renderer. */
defined( 'ABSPATH' ) || exit;

function sa_visual_model( $main, $calculator = false ) {
	$defaults = array();
	$changes = array();
	foreach ( stateart_editor_fields( $main, $calculator ) as $field ) {
		$key = $field['id'];
		$defaults[$key] = $field['default'];
		if ( isset( $field['prefix'] ) ) {
			$span = '<span data-run="' . $key . '"></span>';
			$changes[] = array( $field['offset'], $field['length'], $field['prefix'] . $span . $field['suffix'] );
			continue;
		}
		$attr = strtolower( explode( ' ', $field['label'] )[0] );
		if ( 'src' === $attr && 'Src · img' !== $field['label'] ) {
			continue; // Video sources stay in the player, posters are replaceable.
		}
		$name = array( 'src' => 'image', 'href' => 'link', 'alt' => 'alt', 'poster' => 'poster' )[$attr] ?? '';
		if ( $name ) {
			$changes[] = array( $field['offset'] + $field['length'] + 1, 0, ' data-' . $name . '="' . $key . '"' );
		}
	}
	foreach ( array_reverse( $changes ) as $change ) {
		$main = substr_replace( $main, $change[2], $change[0], $change[1] );
	}
	// Only the rendered, inert portion belongs in the client. Strip embedded data and form payloads.
	$main = preg_replace( '~<!--[\s\S]*?-->|<(script|style|noscript|iframe|template|object|canvas)\b[^>]*>[\s\S]*?</\1\s*>~i', '', $main );
	$main = preg_replace( '~<input\b(?=[^>]*\btype=["\x27]?hidden\b)[^>]*>~i', '', $main );
	$main = preg_replace( '~\s(?:on[a-z]+|nonce|action|formaction|srcdoc)\s*=\s*(?:"[^"]*"|\x27[^\x27]*\x27|[^\s>]+)~i', '', $main );
	if ( $calculator ) {
		$main = preg_replace( '~^<body\b[^>]*>~i', '<main>', $main );
		$main = preg_replace( '~</body>$~iD', '</main>', $main );
	}
	return array( 'markup' => $main, 'defaults' => $defaults );
}

/** Cache the unedited region separately. Never cache an authenticated response or a translation. */
function sa_visual_capture( $id, $html, $main, $scope, $hash ) {
	if ( is_user_logged_in() || defined( 'STATEART_URDU_PATH' ) || ( 'body' !== $scope && is_preview() ) ||
		! empty( $_GET['preview'] ) || array_diff( array_keys( $_GET ), array( 'sa-visual-warm' ) ) ) {
		return;
	}
	if ( get_post_meta( $id, '_sa_canvas_hash', true ) === $hash ) {
		return;
	}
	$calculator = 'body' === $scope;
	$source = sa_visual_model( $main, $calculator );
	if ( empty( $source['defaults'] ) || ! $source['markup'] ) {
		return;
	}
	// Keep theme-owned CSS in the Gutenberg iframe, never copy plugin scripts or global admin styles.
	preg_match_all( '~<style\s*>([\s\S]*?)</style>~i', $calculator ? $html : $main, $styles );
	$css = array_filter( $styles[1], static function ( $style ) use ( $calculator ) {
		return ( $calculator || preg_match( '~\.(?:sa-study|oz-projects|service-intro|calc-jump|calc-layout|sa-|svc-|cs-)~', $style ) )
			&& ! preg_match( '~@import\b|expression\s*\(|</|javascript\s*:~i', $style );
	} );
	$source['extraCss'] = implode( "\n", $css );
	$source['bodyClasses'] = array();
	if ( preg_match( '~<body\b[^>]*\sclass=["\x27]([^"\x27]*)~i', $html, $m ) ) {
		$source['bodyClasses'] = preg_split( '/\s+/', trim( $m[1] ) );
	}
	$source['journal'] = false !== strpos( $html, '/assets/css/journal.css' );
	$source['hash'] = $hash;
	update_option( 'stateart_visual_canvas_' . $id, $source, false );
	update_post_meta( $id, '_sa_canvas_hash', $hash );
}

function sa_visual_load( $id, $path ) {
	$data = get_option( 'stateart_visual_canvas_' . $id );
	if ( empty( $data['markup'] ) || $data['hash'] !== get_post_meta( $id, '_stateart_editor_source_hash', true ) ) {
		// Only the known canonical route on this site can supply a model.
		if ( 'publish' === get_post_status( $id ) && preg_match( '~^/(?:[a-z0-9-]+/)*$~D', $path ) ) {
			wp_safe_remote_get( add_query_arg( 'sa-visual-warm', wp_rand(), home_url( $path ) ), array(
				'timeout' => 10, 'redirection' => 0, 'headers' => array( 'Cache-Control' => 'no-cache' ),
			) );
			wp_cache_delete( $id, 'post_meta' );
			wp_cache_delete( 'stateart_visual_canvas_' . $id, 'options' );
			wp_cache_delete( 'notoptions', 'options' );
			$data = get_option( 'stateart_visual_canvas_' . $id );
		}
	}
	return is_array( $data ) && ! empty( $data['markup'] ) ? $data : null;
}
