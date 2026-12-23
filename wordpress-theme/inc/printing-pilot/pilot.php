<?php
/** One non-publishable Gutenberg test page. No public route or original template changes. */
defined( 'ABSPATH' ) || exit;

function sa_printing_pilot_id() {
	return (int) get_option( 'sa_printing_pilot_id', 0 );
}

/** The trusted template is an immutable copy of the original, separate from block values. */
function sa_printing_parts( $main ) {
	if ( ! preg_match( '~^<main id="main">([\s\S]*)</main>$~D', $main, $match ) ) {
		return array();
	}
	preg_match_all( '~\s*<section\b[^>]*>[\s\S]*?</section>\s*~', $match[1], $parts );
	return implode( '', $parts[0] ) === $match[1] ? $parts[0] : array();
}

function sa_printing_snapshot() {
	static $parts = null;
	if ( null === $parts ) {
		$source = get_post_meta( sa_printing_pilot_id(), '_sa_printing_snapshot', true );
		// Only accept the fixed, reviewed markup. Edits can never supply a new template.
		$parts = is_string( $source ) && '016d1b023698ec0d6dd535603dd5da1600deb5179bbe916805196eec563d4c8b' === hash( 'sha256', $source )
			? sa_printing_parts( $source ) : array();
	}
	return $parts;
}

/** Associate each gallery image with its own link and alternative text. */
function sa_printing_photos( $fields ) {
	$photos = array();
	foreach ( $fields as $i => $item ) {
		if ( 'image' === $item['type'] && 'Href · a' === ( $fields[$i-1]['label'] ?? '' ) && 'Alt · img' === ( $fields[$i+1]['label'] ?? '' ) ) {
			$photos[$item['id']] = array( 'link' => $fields[$i-1]['id'], 'alt' => $fields[$i+1]['id'] );
		}
	}
	return $photos;
}

/** Annotate only the editor's copy. The saved page uses native block attributes. */
function sa_printing_model( $html ) {
	$fields = stateart_editor_fields( $html );
	$defaults = array();
	$tags = array();
	foreach ( $fields as $field ) {
		$key = $field['id'];
		$defaults[$key] = $field['default'];
		if ( isset( $field['prefix'] ) ) {
			$content = $field['prefix'] . '<span data-run="' . $key . '"></span>' . $field['suffix'];
			$tags[] = array( $field['offset'], $field['length'], $content );
		} else {
			// Annotate after the closing quote, leaving the original attributes intact.
			$name = array( 'image' => 'image', 'text' => 'alt', 'url' => 'link' )[$field['type']];
			$tags[] = array( $field['offset'] + $field['length'] + 1, 0, ' data-' . $name . '="' . $key . '"' );
		}
	}
	foreach ( array_reverse( $tags ) as $change ) {
		$html = substr_replace( $html, $change[2], $change[0], $change[1] );
	}
	return array( 'markup' => $html, 'defaults' => $defaults, 'photos' => sa_printing_photos( $fields ) );
}

function sa_printing_render_part( $html, $attrs ) {
	$fields = stateart_editor_fields( $html );
	$values = stateart_editor_clean_values( $attrs['values'] ?? array() );
	foreach ( sa_printing_photos( $fields ) as $key => $pair ) {
		// Resolve replacements from actual Media Library IDs only, including the lightbox.
		unset( $values[$key], $values[$pair['link']] );
		$id = $attrs['media'][$key] ?? 0;
		if ( is_int( $id ) && $id > 0 && wp_attachment_is_image( $id ) ) {
			$url = wp_get_attachment_image_url( $id, 'full' );
			if ( $url ) {
				$values[$key] = $url;
				$values[$pair['link']] = $url;
			}
		}
	}
	return stateart_editor_replace( $html, $fields, $values );
}

function sa_printing_render_block( $attrs ) {
	$id = sa_printing_pilot_id();
	if ( ! $id || get_the_ID() !== $id || ! current_user_can( 'edit_post', $id ) ) {
		return '';
	}
	$part = sa_printing_snapshot()[ $attrs['part'] ?? -1 ] ?? '';
	return $part ? sa_printing_render_part( $part, $attrs ) : '';
}

add_action( 'init', static function () {
	if ( ! is_user_logged_in() ) {
		return;
	}
	$id = sa_printing_pilot_id();
	if ( $id && current_user_can( 'edit_post', $id ) ) {
		register_block_type( __DIR__, array( 'render_callback' => 'sa_printing_render_block' ) );
	}
} );

add_filter( 'block_editor_settings_all', static function ( $settings, $context ) {
	if ( ! empty( $context->post->ID ) && $context->post->ID === sa_printing_pilot_id() ) {
		$settings['templateLock'] = 'all';
		$settings['canLockBlocks'] = false;
		$settings['codeEditingEnabled'] = false;
	}
	return $settings;
}, 20, 2 );

add_action( 'enqueue_block_editor_assets', static function () {
	global $post;
	if ( ! $post || $post->ID !== sa_printing_pilot_id() || ! current_user_can( 'edit_post', $post->ID ) ) {
		return;
	}
	$url = get_template_directory_uri();
	$handle = 'sa-printing-test';
	wp_enqueue_media();
	wp_enqueue_script( $handle, $url . '/inc/printing-pilot/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-data', 'wp-html-entities', 'wp-rich-text' ),
		substr( hash_file( 'sha256', __DIR__ . '/editor.js' ), 0, 12 ), true );
	$config = array(
		'parts' => array_map( 'sa_printing_model', sa_printing_snapshot() ),
		'block' => wp_json_file_decode( __DIR__ . '/block.json', array( 'associative' => true ) ),
		'styles' => array(
			'https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500&family=Jost:wght@300;400&display=swap',
			$url . '/assets/css/site.css?ver=' . filemtime( get_template_directory() . '/assets/css/site.css' ),
			$url . '/inc/printing-pilot/editor.css?ver=' . substr( hash_file( 'sha256', __DIR__ . '/editor.css' ), 0, 12 ),
		),
	);
	wp_add_inline_script( $handle, 'window.saPrintDraft=' . wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP ) . ';', 'before' );
} );

// Block publication even if a user presses Publish or Quick Edit.
add_filter( 'rest_pre_insert_page', static function ( $prepared, $request ) {
	if ( ! empty( $request['id'] ) && (int) $request['id'] === sa_printing_pilot_id()
		&& isset( $prepared->post_status ) && ! in_array( $prepared->post_status, array( 'draft', 'trash' ), true ) ) {
		return new WP_Error( 'printing_test_only', 'This is a test copy. Use Save draft.', array( 'status' => 403 ) );
	}
	return $prepared;
}, 10, 2 );

add_filter( 'wp_insert_post_data', static function ( $data, $postarr ) {
	if ( 'page' === $data['post_type'] && ! empty( $postarr['ID'] ) && (int) $postarr['ID'] === sa_printing_pilot_id()
		&& 'trash' !== $data['post_status'] ) {
		$data['post_status'] = 'draft';
	}
	return $data;
}, 20, 2 );

function sa_printing_is_preview() {
	return is_preview() && is_page() && get_queried_object_id() && get_queried_object_id() === sa_printing_pilot_id()
		&& current_user_can( 'edit_post', get_queried_object_id() );
}

// A draft preview has "/" as its path. Keep the path-based legacy editor from
// attaching the home page's controls or recording the preview as home content.
add_action( 'template_redirect', static function () {
	if ( sa_printing_is_preview() ) {
		add_filter( 'option_stateart_editor_pages', '__return_empty_array' );
	}
}, 0 );

add_filter( 'template_include', static function ( $path ) {
	if ( sa_printing_is_preview() ) {
		nocache_headers();
		add_filter( 'body_class', static function ( $classes ) {
			return array_merge( $classes, array( 'inner', 'service-page' ) );
		} );
		return __DIR__ . '/preview.php';
	}
	return $path;
}, 1000 );
