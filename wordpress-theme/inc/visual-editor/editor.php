<?php
/** Project generated page regions into the native editor. Existing post_content is retained. */
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/model.php';

function sa_visual_path( $post ) {
	if ( ! $post || ! in_array( $post->post_type, array( 'post', 'page' ), true )
		|| $post->post_password || 'publish' !== $post->post_status ) {
		return '';
	}
	$path = get_post_meta( $post->ID, '_stateart_editor_path', true );
	return $path && (int) ( stateart_editor_registry()[$path] ?? 0 ) === $post->ID ? $path : '';
}

function sa_visual_styles( $data, $calculator ) {
	$fonts = 'https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500&family=Jost:wght@300;400&display=swap';
	$css = array();
	if ( $calculator ) {
		$css[] = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap';
	} else {
		$css[] = $fonts;
		$names = ! empty( $data['journal'] ) ? array( 'site', 'journal', 'urdu' ) : array( 'site', 'urdu' );
		foreach ( $names as $name ) {
			$path = '/assets/css/' . $name . '.css';
			$css[] = get_template_directory_uri() . $path . '?ver=' . filemtime( get_template_directory() . $path );
		}
	}
	$css[] = get_template_directory_uri() . '/inc/visual-editor/editor.css?ver=' . substr( hash_file( 'sha256', __DIR__ . '/editor.css' ), 0, 12 );
	return $css;
}

function sa_visual_admin_config( $post ) {
	static $config = array();
	if ( ! $post || empty( $post->ID ) || isset( $_GET['sa-native'] ) || ! is_admin() || ! current_user_can( 'edit_post', $post->ID ) ) {
		return null;
	}
	$id = $post->ID;
	if ( array_key_exists( $id, $config ) ) {
		return $config[$id];
	}
	$path = sa_visual_path( $post );
	if ( ! $path ) {
		return null;
	}
	$data = sa_visual_load( $id, $path );
	if ( ! $data ) {
		return $config[$id] = null;
	}
	$calc = '/calculator/' === $path;
	$config[$id] = array_merge( $data, array(
		'id' => $id,
		'path' => $path,
		'postType' => $post->post_type,
		'restBase' => 'post' === $post->post_type ? 'posts' : 'pages',
		'calculator' => $calc,
		'assetBase' => home_url( $calc ? '/estimator/' : $path ),
		'nativeLink' => add_query_arg( 'sa-native', '1', get_edit_post_link( $id, 'raw' ) ),
		'block' => wp_json_file_decode( __DIR__ . '/block.json', array( 'associative' => true ) ),
		'styles' => sa_visual_styles( $data, $calc ),
	) );
	return $config[$id];
}

// WP normally removes editor support on the designated posts index. Only its
// admin edit screen needs the generated blog layout. The reader route stays native.
add_action( 'load-post.php', static function () {
	$id = absint( $_GET['post'] ?? 0 );
	if ( ! $id || isset( $_GET['sa-native'] ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	if ( $id === (int) get_option( 'page_for_posts' ) && '/blog/' === sa_visual_path( get_post( $id ) ) ) {
		add_filter( 'pre_option_page_for_posts', '__return_zero' );
	}
} );

add_action( 'enqueue_block_editor_assets', static function () {
	global $post;
	$config = sa_visual_admin_config( $post );
	if ( ! $config ) {
		return;
	}
	// The legacy form would post stale hidden fields on Gutenberg's second save.
	remove_meta_box( 'stateart-content-editor', $post->post_type, 'normal' );
	wp_dequeue_script( 'stateart-page-editor' );
	wp_enqueue_media();
	$base = get_template_directory_uri() . '/inc/visual-editor/';
	wp_enqueue_script( 'sa-visual-editor', $base . 'editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-data', 'wp-rich-text' ),
		substr( hash_file( 'sha256', __DIR__ . '/editor.js' ), 0, 12 ), true );
	wp_add_inline_script( 'sa-visual-editor', 'window.saVisualEditor=' . wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE ) . ';', 'before' );
	wp_enqueue_script( 'sa-visual-bridge', $base . 'bridge.js',
		array( 'sa-visual-editor', 'wp-api-fetch', 'wp-editor', 'wp-plugins' ),
		substr( hash_file( 'sha256', __DIR__ . '/bridge.js' ), 0, 12 ), true );
} );

add_action( 'add_meta_boxes', static function ( $type, $post ) {
	if ( get_current_screen() && get_current_screen()->is_block_editor() && sa_visual_admin_config( $post ) ) {
		remove_meta_box( 'stateart-content-editor', $type, 'normal' );
	}
}, 90, 2 );

add_filter( 'block_editor_settings_all', static function ( $settings, $context ) {
	if ( ! empty( $context->post ) && sa_visual_admin_config( $context->post ) ) {
		$settings['templateLock'] = 'all';
		$settings['canLockBlocks'] = false;
		$settings['codeEditingEnabled'] = false;
		$settings['allowedBlockTypes'] = array( 'stateart/visual-section' );
	}
	return $settings;
}, 30, 2 );

// The virtual block list must never replace native page data, including autosaves,
// revisions, and clients that bypass the JS request adapter.
add_filter( 'wp_insert_post_data', static function ( $data, $input ) {
	if ( false === strpos( $data['post_content'] ?? '', 'wp:stateart/visual-section' ) ) {
		return $data;
	}
	$id = 'revision' === $data['post_type'] ? (int) $data['post_parent'] : (int) ( $input['ID'] ?? 0 );
	$data['post_content'] = $id && current_user_can( 'edit_post', $id ) ? wp_slash( get_post_field( 'post_content', $id, 'raw' ) ) : '';
	return $data;
}, 99, 2 );

add_action( 'before_delete_post', static function ( $id ) {
	if ( get_post_meta( $id, '_sa_canvas_hash', true ) ) {
		delete_option( 'stateart_visual_canvas_' . $id );
	}
} );

// Use the canonical English record for the Urdu home alias, as on the public site.
add_action( 'load-post.php', static function () {
	$id = absint( $_GET['post'] ?? 0 );
	if ( ! $id || 'edit' !== ( $_GET['action'] ?? '' ) || isset( $_GET['sa-native'] ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	$front = (int) ( stateart_editor_registry()['/'] ?? 0 );
	if ( $front && $front !== $id && 'urdu' === get_page_uri( $id ) && current_user_can( 'edit_post', $front ) ) {
		wp_safe_redirect( get_edit_post_link( $front, 'raw' ) );
		exit;
	}
} );
