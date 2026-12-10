<?php
/**
 * One-click import of the theme's Stateart content into the
 * Projects, Clients and Packages menus, so every item can be edited.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function stateart_has_items() {
	foreach ( array( 'sa_project', 'sa_client', 'sa_package' ) as $type ) {
		$c = wp_count_posts( $type );
		if ( $c && ( $c->publish + $c->draft ) > 0 ) {
			return true;
		}
	}
	return false;
}

add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( isset( $_GET['stateart_imported'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Stateart content imported. Edit it under Projects, Clients and Packages, and in Appearance > Customize > Stateart homepage.', 'stateart' ) . '</p></div>';
			return;
		}
		if ( stateart_has_items() || get_option( 'stateart_import_dismissed' ) ) {
			return;
		}
		$url  = wp_nonce_url( admin_url( 'admin-post.php?action=stateart_import' ), 'stateart_import' );
		$skip = wp_nonce_url( admin_url( 'admin-post.php?action=stateart_import_dismiss' ), 'stateart_import' );
		echo '<div class="notice notice-info"><p><strong>' . esc_html__( 'Stateart theme', 'stateart' ) . ':</strong> ' . esc_html__( 'Import the Stateart projects, client logos and packages so you can edit them here. Until then the home page shows them from the theme.', 'stateart' ) . '</p><p><a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Import Stateart content', 'stateart' ) . '</a> <a class="button" href="' . esc_url( $skip ) . '">' . esc_html__( 'No thanks', 'stateart' ) . '</a></p></div>';
	}
);

add_action(
	'admin_post_stateart_import_dismiss',
	function () {
		check_admin_referer( 'stateart_import' );
		if ( current_user_can( 'manage_options' ) ) {
			update_option( 'stateart_import_dismissed', 1 );
		}
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
		exit;
	}
);

/** Copy a theme image into the Media Library once; returns attachment id. */
function stateart_import_image( $path, $title ) {
	static $done = array();
	if ( ! $path ) {
		return 0;
	}
	if ( isset( $done[ $path ] ) ) {
		return $done[ $path ];
	}
	$file = get_template_directory() . '/assets/' . $path;
	if ( ! file_exists( $file ) ) {
		return 0;
	}
	$name   = 'stateart-' . str_replace( '/', '-', $path );
	$upload = wp_upload_bits( $name, null, file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( $id && ! is_wp_error( $id ) ) {
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
		$done[ $path ] = $id;
		return $id;
	}
	return 0;
}

add_action(
	'admin_post_stateart_import',
	function () {
		check_admin_referer( 'stateart_import' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'stateart' ) );
		}
		if ( stateart_has_items() ) {
			wp_safe_redirect( admin_url( 'edit.php?post_type=sa_project' ) );
			exit;
		}
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 300 );
		}
		$d = stateart_defaults();

		foreach ( $d['projects'] as $i => $p ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'sa_project',
					'post_status'  => 'publish',
					'post_title'   => $p['headline'],
					'post_content' => $p['description'],
					'menu_order'   => $i + 1,
				)
			);
			foreach ( array( 'size', 'label', 'name', 'kind', 'popup_title', 'slug', 'group' ) as $k ) {
				update_post_meta( $id, 'sa_' . $k, $p[ $k ] ?? '' );
			}
			if ( ! empty( $p['case'] ) ) {
				$cs = $p['case'];
				$ln = function ( $rows, $sep ) {
					return implode( "\n", array_map( function ( $r ) use ( $sep ) { return implode( $sep, $r ); }, $rows ) );
				};
				$meta = array(
					'sa_title_k'   => $cs['title_k'],
					'sa_title'     => $cs['title'],
					'sa_tags'      => implode( ', ', $cs['tags'] ),
					'sa_cover'     => stateart_asset( $cs['cover'] ),
					'sa_statement' => $cs['statement'],
					'sa_lead'      => $cs['lead'],
					'sa_facts'     => $ln( $cs['facts'], ': ' ),
					'sa_images'    => implode( "\n", array_map( 'stateart_asset', array( $cs['wide1'], $cs['pair'][0], $cs['pair'][1], $cs['wide2'] ) ) ),
					'sa_outcome'   => $cs['outcome'],
					'sa_stats'     => implode( "\n", array_map( function ( $r ) { return $r[0] . $r[1] . ' | ' . $r[2]; }, $cs['stats'] ) ),
					'sa_credits'   => $ln( $cs['credits'], ': ' ),
				);
				foreach ( $cs['sections'] as $n => $sec ) {
					$meta[ 'sa_s' . ( $n + 1 ) . '_title' ] = $sec['h'];
					$meta[ 'sa_s' . ( $n + 1 ) . '_text' ]  = $sec['p'];
				}
				foreach ( $meta as $mk => $mv ) {
					update_post_meta( $id, $mk, $mv );
				}
				wp_update_post( array( 'ID' => $id, 'post_content' => $cs['intro'] ) );
			}
			$img = stateart_import_image( $p['image'], $p['name'] );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
		}

		$client_ids = array();
		foreach ( $d['clients'] as $i => $c ) {
			$id = wp_insert_post(
				array(
					'post_type'   => 'sa_client',
					'post_status' => 'publish',
					'post_title'  => $c['name'],
					'menu_order'  => $i + 1,
				)
			);
			$img = stateart_import_image( $c['logo'], $c['name'] . ' logo' );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
			$client_ids[] = array( $id, $c );
		}
		foreach ( $d['index'] as $i => $x ) {
			$match = 0;
			foreach ( $client_ids as $pair ) {
				if ( $pair[1]['logo'] === $x['image'] || 0 === stripos( $pair[1]['name'], $x['name'] ) ) {
					$match = $pair[0];
					break;
				}
			}
			if ( ! $match ) {
				$match = wp_insert_post( array( 'post_type' => 'sa_client', 'post_status' => 'publish', 'post_title' => $x['name'], 'menu_order' => 999 ) );
			}
			update_post_meta( $match, 'sa_in_index', '1' );
			update_post_meta( $match, 'sa_index_name', $x['name'] );
			update_post_meta( $match, 'sa_index_order', (string) ( $i + 1 ) );
			update_post_meta( $match, 'sa_sector', $x['sector'] );
			update_post_meta( $match, 'sa_location', $x['location'] );
			if ( 0 !== strpos( $x['image'], 'img/logos/' ) ) {
				$img = stateart_import_image( $x['image'], $x['name'] );
				if ( $img ) {
					update_post_meta( $match, 'sa_hover', wp_get_attachment_image_url( $img, 'large' ) );
				}
			}
		}

		foreach ( $d['packages'] as $i => $p ) {
			$id = wp_insert_post(
				array(
					'post_type'   => 'sa_package',
					'post_status' => 'publish',
					'post_title'  => $p['title'],
					'menu_order'  => $i + 1,
				)
			);
			foreach ( array( 'group', 'icon', 'sub', 'description', 'box', 'steps' ) as $k ) {
				update_post_meta( $id, 'sa_' . $k, $p[ $k ] );
			}
		}

		wp_safe_redirect( admin_url( 'edit.php?post_type=sa_project&stateart_imported=1' ) );
		exit;
	}
);

/* Always-available page: Appearance > Stateart import. */
add_action(
	'admin_menu',
	function () {
		add_theme_page(
			__( 'Import Stateart content', 'stateart' ),
			__( 'Stateart import', 'stateart' ),
			'manage_options',
			'stateart-import',
			function () {
				$url  = wp_nonce_url( admin_url( 'admin-post.php?action=stateart_import' ), 'stateart_import' );
				$done = stateart_has_items();
				echo '<div class="wrap"><h1>' . esc_html__( 'Import Stateart content', 'stateart' ) . '</h1>';
				echo '<p>' . esc_html__( 'Adds the Stateart projects (with case study pages), client logos and packages as editable posts. If content already exists, nothing is added twice.', 'stateart' ) . '</p>';
				if ( $done ) {
					echo '<p><strong>' . esc_html__( 'Content is already imported.', 'stateart' ) . '</strong> ' . esc_html__( 'Edit it under Projects, Clients and Packages.', 'stateart' ) . '</p>';
				}
				echo '<p><a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Import Stateart content', 'stateart' ) . '</a></p></div>';
			}
		);
	}
);
