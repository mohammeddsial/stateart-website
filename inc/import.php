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


/** One project (from defaults.json) as a Projects post with its case study fields; returns the post id. */
function stateart_insert_project( $p, $i ) {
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
	return $id;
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
			stateart_insert_project( $p, $i );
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

/*
 * One-time logo refresh (owner's "Updated Logos", 2026-12-14): sharper logos for clients that
 * were already imported as Client posts. Only the logo (featured image) changes; a client the
 * owner has deleted stays deleted. Runs once per STATEART_LOGOS_VER.
 */
define( 'STATEART_LOGOS_VER', '1' );

/** Old client name => array( new name, theme logo path ). */
function stateart_logo_updates() {
	return array(
		'Savour Foods' => array( 'Savour Foods', 'img/logos/v2/02.webp' ),
		'OZ Developers' => array( 'OZ Developers', 'img/logos/v2/06.webp' ),
		'Onic' => array( 'Onic', 'img/logos/v2/27.webp' ),
		'Wise Market' => array( 'Wise Market', 'img/logos/v2/32.webp' ),
		'Government of Punjab' => array( 'Government of Punjab', 'img/logos/v2/33.webp' ),
		'GetGroup' => array( 'GetGroup', 'img/logos/v2/34.webp' ),
		'Technoor' => array( 'Technoor', 'img/logos/v2/39.webp' ),
		'Kingdom Group' => array( 'Kingdom Group', 'img/logos/v2/41.webp' ),
		'Team 9' => array( 'Team 9', 'img/logos/v2/40.webp' ),
		'Pearl-Continental' => array( 'Pearl-Continental', 'img/logos/v2/48.webp' ),
		'Munafiz City' => array( 'Muhafiz City', 'img/logos/v2/49.webp' ),
		'School crest' => array( 'School crest', 'img/logos/v2/50.webp' ),
		'Socioon' => array( 'Socioon', 'img/logos/v2/51.webp' ),
		'Victoria’s' => array( 'Victoria’s', 'img/logos/v2/52.webp' ),
		'Al Asal Developers' => array( 'Al Asal Developers', 'img/logos/v2/53.webp' ),
	);
}

add_action(
	'init',
	function () {
		if ( get_option( 'stateart_logos_ver' ) === STATEART_LOGOS_VER || ! post_type_exists( 'sa_client' ) ) {
			return;
		}
		update_option( 'stateart_logos_ver', STATEART_LOGOS_VER, false );
		require_once ABSPATH . 'wp-admin/includes/image.php';
		foreach ( stateart_logo_updates() as $old => $new ) {
			$posts = get_posts(
				array(
					'post_type'   => 'sa_client',
					'post_status' => 'any',
					'title'       => $old,
					'numberposts' => 5,
				)
			);
			foreach ( $posts as $p ) {
				$img = stateart_import_image( $new[1], $new[0] . ' logo' );
				if ( $img ) {
					set_post_thumbnail( $p->ID, $img );
				}
				if ( $new[0] !== $old ) {
					wp_update_post( array( 'ID' => $p->ID, 'post_title' => $new[0] ) );
					if ( get_post_meta( $p->ID, 'sa_index_name', true ) === $old ) {
						update_post_meta( $p->ID, 'sa_index_name', $new[0] );
					}
				}
			}
		}
	},
	20
);

/*
 * One-time content swap (owner, 2026-12-14: "still showing old concept client data"). The agency
 * mock-up projects (Wasl, Al Masraf, RTA, PROW and the service cards) and the UAE client logos go
 * to the Trash, where they can still be restored; the real client projects from the work photos
 * are added as Projects, and the client index lists the real clients. Runs once per STATEART_CONTENT_VER.
 */
define( 'STATEART_CONTENT_VER', '1' );

/** Names of the old mock-up projects. */
function stateart_old_projects() {
	return array( 'Wasl Properties', 'Al Masraf', 'RTA', 'PROW IT', 'Media planning', 'Digital media marketing', 'TV production', 'Creative & design', 'PR services' );
}

/** Old client logos that are not Stateart's own work. */
function stateart_old_clients() {
	return array( 'Aesthetica Clinic', 'Al Masraf', 'Al-Futtaim Group', 'Aries Filmworks', 'Department of Economic Development', 'Department of Municipal Affairs', 'Doyle Dane Bernbach', 'Dubai Electricity & Water Authority', 'Emax', 'Emirates Global Aluminium', 'HTC', 'IDC', 'Intel', 'Landmark Retail', 'Leo Burnett', 'MRM', 'Microsoft', 'Mubadala', 'Nedaa', 'PROW', 'RTA Dubai', 'Simba Dickie Group', 'TDIC', 'Wasl', 'i-mate' );
}

add_action(
	'init',
	function () {
		if ( get_option( 'stateart_content_ver' ) === STATEART_CONTENT_VER || ! post_type_exists( 'sa_project' ) ) {
			return;
		}
		update_option( 'stateart_content_ver', STATEART_CONTENT_VER, false );
		if ( ! stateart_has_items() ) {
			return; // Nothing imported: the site already shows the new theme defaults.
		}
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$d   = stateart_defaults();
		$low = function ( $s ) {
			return strtolower( trim( html_entity_decode( (string) $s, ENT_QUOTES, 'UTF-8' ) ) );
		};

		// Projects: old mock-ups to the Trash, real client projects in.
		$old = array_map( $low, stateart_old_projects() );
		foreach ( get_posts( array( 'post_type' => 'sa_project', 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'numberposts' => 300 ) ) as $p ) {
			if ( in_array( $low( get_post_meta( $p->ID, 'sa_name', true ) ), $old, true ) ) {
				wp_trash_post( $p->ID );
			}
		}
		$have = array();
		foreach ( get_posts( array( 'post_type' => 'sa_project', 'post_status' => 'any', 'numberposts' => 300 ) ) as $p ) {
			$have[] = $low( get_post_meta( $p->ID, 'sa_name', true ) );
		}
		foreach ( $d['projects'] as $i => $p ) {
			if ( ! in_array( $low( $p['name'] ), $have, true ) ) {
				stateart_insert_project( $p, $i );
			}
		}

		// Clients: UAE / agency logos to the Trash; the index shows the real clients.
		$gone = array_map( $low, stateart_old_clients() );
		$all  = get_posts( array( 'post_type' => 'sa_client', 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'numberposts' => 500 ) );
		foreach ( $all as $p ) {
			if ( in_array( $low( $p->post_title ), $gone, true ) ) {
				wp_trash_post( $p->ID );
				continue;
			}
			delete_post_meta( $p->ID, 'sa_in_index' );
		}
		foreach ( $d['index'] as $i => $x ) {
			$match = 0;
			foreach ( $all as $p ) {
				if ( 'trash' !== get_post_status( $p->ID ) && $low( $p->post_title ) === $low( $x['name'] ) ) {
					$match = $p->ID;
					break;
				}
			}
			if ( ! $match ) {
				$match = wp_insert_post( array( 'post_type' => 'sa_client', 'post_status' => 'publish', 'post_title' => $x['name'], 'menu_order' => 900 + $i ) );
			}
			if ( ! $match || is_wp_error( $match ) ) {
				continue;
			}
			update_post_meta( $match, 'sa_in_index', '1' );
			update_post_meta( $match, 'sa_index_name', $x['name'] );
			update_post_meta( $match, 'sa_index_order', (string) ( $i + 1 ) );
			update_post_meta( $match, 'sa_sector', $x['sector'] );
			update_post_meta( $match, 'sa_location', $x['location'] );
			update_post_meta( $match, 'sa_hover', stateart_asset( $x['image'] ) );
		}
	},
	21
);
