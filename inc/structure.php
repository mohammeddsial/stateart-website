<?php
/**
 * Site structure: real WordPress pages and menus.
 *
 * - Menu locations (Appearance > Menus): Main menu, Footer: Services, Footer: Company.
 * - One-time setup creates the pages (Home, Services + one child page per service, How we work,
 *   About, Contact) and the three menus, then sets Home as the static front page.
 *   Pages or menus the owner already has are never overwritten, and a page deleted later is not re-created.
 * - When no menu is assigned to a location, the header and footer show sensible default links.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bump this to run the one-time setup again (it only adds what is missing). */
define( 'STATEART_STRUCTURE_VER', '5' ); // Register trophies, lights and flags.

add_action(
	'after_setup_theme',
	function () {
		register_nav_menus(
			array(
				'primary'         => __( 'Main menu (header and phone menu)', 'stateart' ),
				'footer_services' => __( 'Footer: Services', 'stateart' ),
				'footer_company'  => __( 'Footer: Company', 'stateart' ),
			)
		);
		add_theme_support( 'menus' );
	}
);

/** Pages the theme creates: slug => title, template. */
function stateart_structure_pages() {
	return array(
		'home'        => array( __( 'Home', 'stateart' ), '' ),
		'services'    => array( __( 'Services', 'stateart' ), '' ),
		'how-we-work' => array( __( 'How we work', 'stateart' ), 'page-how-we-work.php' ),
		'about'       => array( __( 'About', 'stateart' ), 'page-about.php' ),
		'contact'     => array( __( 'Contact', 'stateart' ), 'page-contact.php' ),
	);
}

/** A published page by its path (e.g. "about" or "services/printing"), or null. */
function stateart_page( $path ) {
	$p = get_page_by_path( $path );
	return ( $p && 'publish' === $p->post_status ) ? $p : null;
}

/** Address of a theme page: the real page when it exists, otherwise $fallback. */
function stateart_page_url( $path, $fallback ) {
	$p = stateart_page( $path );
	return $p ? get_permalink( $p ) : $fallback;
}

/** The real "Services" page, or null. */
function stateart_services_page() {
	static $page = false;
	if ( false === $page ) {
		$page = get_option( 'permalink_structure' ) ? stateart_page( 'services' ) : null;
	}
	return $page;
}

/*
 * One-time setup. Runs at init priority 1, before the virtual /services/ rewrite rules (priority 5),
 * so they can step aside for the real pages; rewrite rules are flushed at the end of the request.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'stateart_structure_ver' ) === STATEART_STRUCTURE_VER ) {
			return;
		}
		if ( ! get_option( 'permalink_structure' ) ) {
			return; // Pretty links are needed for /services/<name>/; wait until they are on.
		}
		update_option( 'stateart_structure_ver', STATEART_STRUCTURE_VER, false );
		stateart_structure_setup();
		update_option( 'stateart_flush_rules', 1, false );
	},
	1
);

add_action(
	'init',
	function () {
		if ( get_option( 'stateart_flush_rules' ) ) {
			delete_option( 'stateart_flush_rules' );
			flush_rewrite_rules( false );
		}
	},
	999
);

/** Creates the missing pages and menus. Safe to run more than once. */
function stateart_structure_setup() {
	$ids = array();
	foreach ( stateart_structure_pages() as $slug => $page ) {
		$ids[ $slug ] = stateart_ensure_page( $slug, $page[0], 0, $page[1] );
	}
	$order = 1;
	$added = array();
	foreach ( stateart_services() as $s ) {
		$path = 'services/' . $s['slug'];
		$had  = (bool) stateart_page( $path );
		$ids[ $path ] = stateart_ensure_page( $s['slug'], $s['name'], $ids['services'], '', $order++ );
		if ( ! $had && $ids[ $path ] ) {
			$added[ $ids[ $path ] ] = $s['name'];
		}
	}

	// Home as the static front page (the design still comes from the theme and the Customizer).
	if ( $ids['home'] && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$menus     = array(
		'primary'         => __( 'Main menu', 'stateart' ),
		'footer_services' => __( 'Footer services', 'stateart' ),
		'footer_company'  => __( 'Footer company', 'stateart' ),
	);
	foreach ( $menus as $loc => $name ) {
		if ( ! empty( $locations[ $loc ] ) && wp_get_nav_menu_object( $locations[ $loc ] ) ) {
			continue; // The owner already chose a menu here.
		}
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			$locations[ $loc ] = $menu->term_id;
			continue;
		}
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		foreach ( stateart_default_menu( $loc ) as $item ) {
			$parent = stateart_add_menu_item( $menu_id, $item, 0 );
			foreach ( $item['children'] as $child ) {
				stateart_add_menu_item( $menu_id, $child, $parent );
			}
		}
		$locations[ $loc ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	// Service pages made by this run also go into menus that already existed (updates from 1.13).
	if ( $added ) {
		stateart_menus_add_services( $locations, $added, $ids['services'] );
	}
}

/**
 * Adds new service pages to the main menu (under "Services") and the footer services menu,
 * unless the menu already links to them. $added = array( page ID => title ).
 */
function stateart_menus_add_services( $locations, $added, $services_id ) {
	foreach ( array( 'primary', 'footer_services' ) as $loc ) {
		if ( empty( $locations[ $loc ] ) ) {
			continue;
		}
		$items = wp_get_nav_menu_items( $locations[ $loc ], array( 'update_menu_item_cache' => false ) );
		if ( ! is_array( $items ) ) {
			continue;
		}
		$parent = 0;
		$have   = array();
		$urls   = array();
		foreach ( $items as $it ) {
			$urls[ untrailingslashit( $it->url ) ] = true;
			if ( 'page' === $it->object ) {
				$have[ (int) $it->object_id ] = true;
				if ( 'primary' === $loc && (int) $it->object_id === (int) $services_id && ! $it->menu_item_parent ) {
					$parent = (int) $it->ID;
				}
			}
		}
		if ( 'primary' === $loc && ! $parent ) {
			continue; // No "Services" item to hang them under: the owner changed the menu, leave it.
		}
		foreach ( $added as $page_id => $title ) {
			if ( empty( $have[ $page_id ] ) && ! isset( $urls[ untrailingslashit( get_permalink( $page_id ) ) ] ) ) {
				wp_update_nav_menu_item(
					$locations[ $loc ],
					0,
					array(
						'menu-item-title'     => $title,
						'menu-item-status'    => 'publish',
						'menu-item-parent-id' => $parent,
						'menu-item-object'    => 'page',
						'menu-item-object-id' => (int) $page_id,
						'menu-item-type'      => 'post_type',
					)
				);
			}
		}
	}
}

/** Use real WordPress page items. Preserve labels, positions and deliberate removals on later edits. */
function stateart_service_menu_label( $page ) {
	$title = wp_specialchars_decode( $page->post_title, ENT_QUOTES );
	return preg_replace( '/ in Lahore$/i', '', $title );
}

add_action(
	'wp_after_insert_post',
	static function ( $id, $page, $update, $before ) {
		if ( 'page' !== $page->post_type || 'publish' !== $page->post_status || ! $page->post_parent || $page->post_password ) {
			return;
		}
		if ( $before && 'publish' === $before->post_status && ! $before->post_password && (int) $before->post_parent === (int) $page->post_parent ) {
			return;
		}
		$root = stateart_services_page();
		if ( $root && (int) $page->post_parent === (int) $root->ID ) {
			stateart_menus_add_services( get_nav_menu_locations(), array( $id => stateart_service_menu_label( $page ) ), $root->ID );
		}
	},
	10,
	4
);

/** Include previously published child pages, including those using topic templates. */
function stateart_sync_service_menus() {
	$root = stateart_services_page();
	if ( ! $root ) return;
	$pages = get_pages( array( 'parent' => $root->ID, 'post_status' => 'publish', 'sort_column' => 'menu_order,post_title' ) );
	$links = array();
	foreach ( $pages as $page ) {
		if ( ! $page->post_password ) $links[ $page->ID ] = stateart_service_menu_label( $page );
	}
	stateart_menus_add_services( get_nav_menu_locations(), $links, $root->ID );
}

/** Creates a page unless one with this slug (under $parent) exists. Returns its ID (0 on failure). */
function stateart_ensure_page( $slug, $title, $parent = 0, $template = '', $order = 0 ) {
	$path = $slug;
	if ( $parent ) {
		$path = get_page_uri( $parent ) . '/' . $slug;
	}
	$found = get_page_by_path( $path );
	if ( $found ) {
		return (int) $found->ID;
	}
	if ( get_option( 'stateart_made_' . md5( $path ) ) ) {
		return 0; // Made once and deleted by the owner since: leave it deleted.
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_parent'  => (int) $parent,
			'menu_order'   => (int) $order,
			'post_content' => '',
		)
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	update_option( 'stateart_made_' . md5( $path ), 1, false );
	return (int) $id;
}

/** Adds one item to a menu: a page when it exists, otherwise a custom link. Returns the item ID. */
function stateart_add_menu_item( $menu_id, $item, $parent ) {
	$args = array(
		'menu-item-title'     => $item['title'],
		'menu-item-status'    => 'publish',
		'menu-item-parent-id' => (int) $parent,
	);
	$page = ! empty( $item['page'] ) ? stateart_page( $item['page'] ) : null;
	if ( $page ) {
		$args['menu-item-object']    = 'page';
		$args['menu-item-object-id'] = $page->ID;
		$args['menu-item-type']      = 'post_type';
	} else {
		$args['menu-item-type'] = 'custom';
		$args['menu-item-url']  = $item['url'];
	}
	$id = wp_update_nav_menu_item( $menu_id, 0, $args );
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/** The default links of a menu location, as a tree: title, url, page (path), children. */
function stateart_default_menu( $location ) {
	$link = function ( $title, $page, $fallback, $children = array() ) {
		return array(
			'title'    => $title,
			'page'     => $page,
			'url'      => $page ? stateart_page_url( $page, $fallback ) : $fallback,
			'children' => $children,
			'current'  => false,
		);
	};
	$services = array();
	foreach ( stateart_services() as $s ) {
		$services[] = $link( $s['name'], 'services/' . $s['slug'], $s['url'] );
	}
	$home = stateart_home();
	switch ( $location ) {
		case 'primary':
			return array(
				$link( __( 'Services', 'stateart' ), 'services', stateart_services_url(), $services ),
				$link( __( 'How we work', 'stateart' ), 'how-we-work', $home . '#proof' ),
				$link( __( 'Projects', 'stateart' ), '', stateart_cases_url() ),
				$link( __( 'About', 'stateart' ), 'about', $home . '#intro' ),
				$link( __( 'Contact', 'stateart' ), 'contact', $home . '#contact' ),
			);
		case 'footer_services':
			return $services;
		case 'footer_company':
			return array(
				$link( __( 'About', 'stateart' ), 'about', $home . '#intro' ),
				$link( __( 'How we work', 'stateart' ), 'how-we-work', $home . '#proof' ),
				$link( __( 'Projects', 'stateart' ), '', stateart_cases_url() ),
				$link( __( 'Contact', 'stateart' ), 'contact', $home . '#contact' ),
			);
	}
	return array();
}

/** Links of a menu location as a tree (the assigned WordPress menu, or the defaults). */
function stateart_menu_tree( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return stateart_mark_current( stateart_default_menu( $location ) );
	}
	$items = wp_get_nav_menu_items( $locations[ $location ], array( 'update_post_term_cache' => false ) );
	if ( ! $items ) {
		return array();
	}
	_wp_menu_item_classes_by_context( $items );
	$tree = array();
	$kids = array();
	foreach ( $items as $it ) {
		$node = array(
			'title'    => $it->title,
			'url'      => $it->url,
			'page'     => '',
			'children' => array(),
			'current'  => in_array( 'current-menu-item', (array) $it->classes, true ) || in_array( 'current-menu-ancestor', (array) $it->classes, true ),
			'target'   => $it->target,
		);
		if ( $it->menu_item_parent ) {
			$kids[ (int) $it->menu_item_parent ][] = $node;
		} else {
			$tree[ (int) $it->ID ] = $node;
		}
	}
	foreach ( $kids as $pid => $list ) {
		if ( isset( $tree[ $pid ] ) ) {
			$tree[ $pid ]['children'] = $list;
		}
	}
	return array_values( $tree );
}

/** Marks default links that point at the current address. */
function stateart_mark_current( $tree ) {
	$here = untrailingslashit( strtok( home_url( add_query_arg( array() ) ), '#' ) );
	foreach ( $tree as &$n ) {
		$n['children'] = stateart_mark_current( $n['children'] );
		$self          = untrailingslashit( (string) strtok( $n['url'], '#' ) ) === $here && false === strpos( $n['url'], '#' );
		$n['current']  = $self || (bool) array_filter( array_column( $n['children'], 'current' ) );
	}
	return $tree;
}

/** One link's extra attributes. */
function stateart_menu_attrs( $n ) {
	$o = $n['current'] ? ' aria-current="page"' : '';
	if ( ! empty( $n['target'] ) ) {
		$o .= ' target="' . esc_attr( $n['target'] ) . '" rel="noopener"';
	}
	return $o;
}

require_once __DIR__ . '/service-navigation.php';

/** Desktop header links (with a dropdown for items that have children). */
function stateart_primary_links() {
	$links = stateart_menu_tree( 'primary' );
	// Keep the directory and its assigned service pages together.
	$services_urls = array_map( 'untrailingslashit', array( stateart_services_url(), stateart_page_url( 'services', stateart_services_url() ) ) );
	foreach ( $links as &$link ) {
		if ( in_array( untrailingslashit( $link['url'] ), $services_urls, true ) ) {
			$link['url']         = stateart_page_url( 'services', stateart_services_url() );
			$link['current']     = is_page( 'services' );
			$link['departments'] = true;
		}
	}
	unset( $link );
	$url = stateart_faq_url();
	if ( $url && ! in_array( untrailingslashit( $url ), array_map( 'untrailingslashit', array_column( $links, 'url' ) ), true ) ) {
		$position = array_search( 'Contact', array_column( $links, 'title' ), true );
		array_splice( $links, false === $position ? count( $links ) : $position, 0, array(
			array( 'title' => 'FAQs', 'url' => $url, 'children' => array(), 'current' => is_page( 'faq' ) ),
		) );
	}
	return $links;
}
function stateart_nav_desktop() {
	foreach ( stateart_primary_links() as $i => $n ) {
		if ( ! $n['children'] ) {
			echo '<a class="u' . ( $n['current'] ? ' is-current' : '' ) . '" href="' . esc_url( $n['url'] ) . '"' . stateart_menu_attrs( $n ) . '>' . esc_html( stateart_ui_label( $n['title'] ) ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
			continue;
		}
		$id = 'sub-' . $i;
		echo ! empty( $n['departments'] ) ? '<div class="nav-drop sa-services">' : '<div class="nav-drop">';
		echo '<a class="u' . ( $n['current'] ? ' is-current' : '' ) . '" href="' . esc_url( $n['url'] ) . '"' . stateart_menu_attrs( $n ) . '>' . esc_html( stateart_ui_label( $n['title'] ) ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<button class="nav-drop-btn" type="button" aria-expanded="false" aria-controls="' . esc_attr( $id ) . '"><span class="vh">' . esc_html( sprintf( /* translators: %s: menu item */ __( 'Show %s', 'stateart' ), stateart_ui_label( $n['title'] ) ) ) . '</span><span aria-hidden="true">▾</span></button>';
		if ( ! empty( $n['departments'] ) ) {
			echo '<div class="nav-sub sa-panel" id="' . esc_attr( $id ) . '">';
			echo '<a class="sa-all" href="' . esc_url( $n['url'] ) . '">' . esc_html( stateart_ui_label( 'All services' ) ) . '<span aria-hidden="true">→</span></a>';
			stateart_department_links( $n['children'], 'desktop' );
			echo '</div></div>';
			continue;
		}
		echo '<ul class="nav-sub' . ( count( $n['children'] ) > 7 ? ' cols' : '' ) . '" id="' . esc_attr( $id ) . '">';
		foreach ( $n['children'] as $c ) {
			echo '<li><a href="' . esc_url( $c['url'] ) . '"' . stateart_menu_attrs( $c ) . '>' . esc_html( stateart_ui_label( $c['title'] ) ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul></div>';
	}
}

/** Phone and tablet menu links (children shown as a small list under their parent). */
function stateart_nav_mobile() {
	foreach ( stateart_primary_links() as $n ) {
		echo '<a href="' . esc_url( $n['url'] ) . '"' . stateart_menu_attrs( $n ) . '><span>' . esc_html( stateart_ui_label( $n['title'] ) ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( ! empty( $n['departments'] ) && $n['children'] ) {
			stateart_department_links( $n['children'], 'mobile' );
			continue;
		}
		if ( $n['children'] ) {
			echo '<ul class="menu-sub">';
			foreach ( $n['children'] as $c ) {
				echo '<li><a href="' . esc_url( $c['url'] ) . '"' . stateart_menu_attrs( $c ) . '>' . esc_html( stateart_ui_label( $c['title'] ) ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
	}
	if ( stateart_blog_url() ) {
		echo '<a href="' . esc_url( stateart_blog_url() ) . '"' . ( is_home() ? ' aria-current="page"' : '' ) . '><span>' . esc_html__( 'Blog', 'stateart' ) . '</span></a>';
	}
}

/** A footer column: heading and its links. */
function stateart_footer_column( $location, $title ) {
	$tree = stateart_menu_tree( $location );
	if ( ! $tree ) {
		return;
	}
	echo '<nav class="foot-col" aria-label="' . esc_attr( $title ) . '"><p class="foot-h">' . esc_html( $title ) . '</p>';
	if ( 'footer_services' === $location ) {
		$entries = array();
		foreach ( $tree as $item ) {
			$entries[] = $item;
			foreach ( $item['children'] as $child ) {
				$entries[] = $child;
			}
		}
		stateart_department_links( $entries, 'footer' );
		echo '</nav>';
		return;
	}
	echo '<ul>';
	foreach ( $tree as $n ) {
		echo '<li><a class="u" href="' . esc_url( $n['url'] ) . '"' . stateart_menu_attrs( $n ) . '>' . esc_html( stateart_ui_label( $n['title'] ) ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		foreach ( $n['children'] as $c ) {
			echo '<li><a class="u" href="' . esc_url( $c['url'] ) . '"' . stateart_menu_attrs( $c ) . '>' . esc_html( stateart_ui_label( $c['title'] ) ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
	if ( 'footer_company' === $location && stateart_faq_url() && ! in_array( stateart_faq_url(), array_column( $tree, 'url' ), true ) ) {
		echo '<li><a class="u" href="' . esc_url( stateart_faq_url() ) . '">' . esc_html__( 'FAQs', 'stateart' ) . '</a></li>';
	}
	if ( 'footer_company' === $location && stateart_blog_url() && ! in_array( stateart_blog_url(), array_column( $tree, 'url' ), true ) ) {
		echo '<li><a class="u" href="' . esc_url( stateart_blog_url() ) . '">' . esc_html__( 'Blog', 'stateart' ) . '</a></li>';
	}
	if ( 'footer_company' === $location && stateart_reviews_ready() && ! in_array( home_url( '/reviews/' ), array_column( $tree, 'url' ), true ) ) {
		echo '<li><a class="u" href="' . esc_url( home_url( '/reviews/' ) ) . '">' . ( stateart_is_urdu() ? 'اپنی رائے دیں' : 'Leave a review' ) . '</a></li>';
	}
	if ( 'footer_company' === $location ) {
		$quotation_terms = stateart_page_url( 'quotation-terms', '' );
		if ( $quotation_terms && ! in_array( $quotation_terms, array_column( $tree, 'url' ), true ) ) {
			echo '<li><a class="u" href="' . esc_url( $quotation_terms ) . '">' . esc_html__( 'Quotation terms', 'stateart' ) . '</a></li>';
		}
	}
	if ( 'footer_company' === $location && stateart_terms_url() && ! in_array( stateart_terms_url(), array_column( $tree, 'url' ), true ) ) {
		echo '<li><a class="u" href="' . esc_url( stateart_terms_url() ) . '">' . esc_html__( 'Terms', 'stateart' ) . '</a></li>';
	}
	if ( 'footer_company' === $location && get_privacy_policy_url() && ! in_array( get_privacy_policy_url(), array_column( $tree, 'url' ), true ) ) {
		echo '<li><a class="u" href="' . esc_url( get_privacy_policy_url() ) . '">' . esc_html__( 'Privacy policy', 'stateart' ) . '</a></li>';
	}
	echo '</ul></nav>';
}

/** Page hero used by About, How we work and Contact: dark words + grey words. */
function stateart_page_hero( $dark, $grey, $lead = '' ) {
	?>
<section class="cs-hero page-hero pad">
  <h1 class="cs-title"><?php if ( '' !== (string) $dark ) : ?><span class="k"><?php echo esc_html( $dark ); ?></span> <?php endif; ?><?php echo esc_html( $grey ); ?></h1>
	<?php if ( $lead ) : ?><p class="cs-lead rv"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
</section>
	<?php
}

/** The page's own editor content, when the owner has written some. */
function stateart_page_body() {
	if ( ! is_singular() || ! have_posts() ) {
		return;
	}
	the_post();
	if ( '' === trim( (string) get_post_field( 'post_content', get_the_ID() ) ) ) {
		return;
	}
	echo '<section class="cs-row pad page-body"><div></div><div class="cs-body page-content">';
	the_content();
	echo '</div></section>';
}

/** The dark "How we work" section (process, numbers, values) with industries, shared by inner pages. */
/** Portfolio and values share the same editable content across all pages. */
function stateart_proof_feature( $i, $items, $img ) {
 if ( 1 === (int) $i ) {
 ?>
 <article class="proof-feature proof-process">
   <div class="proof-feature-head"><p class="proof-eyebrow"><?php echo esc_html( ( is_front_page() ? 'Campaign planning' : 'Example campaign' ) ); ?></p><h3><?php echo esc_html( rtrim( stateart_mod( 'proof_1_title' ), ':' ) ); ?><span>.</span></h3><p class="proof-summary"><?php echo esc_html( ( is_front_page() ? 'We start with who you want to reach and what you want them to do.' : 'Suppose a retailer wants people nearby to visit a new shop on opening day. Here’s one way to plan it.' ) ); ?></p></div>
   <ol class="proof-steps">
   <?php foreach ( $items as $it ) : ?>
     <li><h4><?php echo esc_html( preg_replace( '/^\d+\s*/', '', $it[0] ) ); ?></h4><p><?php echo esc_html( $it[1] ); ?></p></li>
   <?php endforeach; ?>
   </ol>
 </article>
 <?php
 return;
 }
 $portfolio = 2 === (int) $i;
 ?>
 <article class="proof-feature <?php echo $portfolio ? 'proof-portfolio' : 'proof-values'; ?>">
   <div class="proof-feature-head">
     <p class="proof-eyebrow"><?php echo $portfolio ? ( is_page( 'how-we-work' ) ? 'The media mix' : ( is_page( 'about' ) ? '01 / Our roots' : '01 / From design to delivery' ) ) : ( is_page( 'about' ) ? '02 / Your project' : '02 / What we stand for' ); ?></p>
     <h3><?php echo esc_html( rtrim( stateart_mod( "proof_{$i}_title" ), ':' ) ); ?><span>.</span></h3>
     <p class="proof-summary"><?php echo $portfolio ? ( is_page( 'how-we-work' ) ? 'Each placement gives people the next detail they need to find the shop and decide to visit.' : ( is_page( 'about' ) ? 'Our studio is in Gulberg. We print and build displays at our workshop on McLeod Road.' : 'Design, print, fabrication and installation with one team.' ) ) : ( is_front_page() ? 'You approve the scope, costs and artwork before production starts.' : 'From the first estimate to the final site photos, you know what to review and when.' ); ?></p>
     <a class="proof-link" href="<?php echo esc_url( $portfolio ? stateart_cases_url() : stateart_page_url( 'contact', '#contact' ) ); ?>"><?php echo $portfolio ? ( is_front_page() ? 'Explore Our Work' : 'See our work' ) : ( is_front_page() ? 'Get an Estimate' : 'Get a quote' ); ?> <span aria-hidden="true">↗</span></a>
   </div>
   <?php if ( $portfolio ) : ?>
   <dl class="proof-metrics">
   <?php foreach ( $items as $it ) : ?>
     <div><dt><?php echo esc_html( $it[0] ); ?></dt><dd><?php echo esc_html( $it[1] ); ?></dd></div>
   <?php endforeach; ?>
   </dl>
   <?php else : ?>
   <ol class="proof-principles">
   <?php foreach ( $items as $it ) : ?>
     <li><h4><?php echo esc_html( $it[1] ); ?></h4><p><?php echo esc_html( $it[0] ); ?></p></li>
   <?php endforeach; ?>
   </ol>
   <?php endif; ?>
 </article>
 <?php
}

function stateart_proof_section( $rows = array( 1, 2, 3 ), $industries = true ) {
	?>
<section class="dark pad" data-nav="dark">
  <h2 class="fill on-dark"><?php echo stateart_br( stateart_mod( 'proof_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
  <div class="proof-rows">
	<?php foreach ( $rows as $i ) : $items = stateart_pairs( stateart_mod( "proof_{$i}_items" ) ); if ( ! $items ) { continue; } $img = stateart_mod( "proof_{$i}_img" ); ?>
    <?php if ( in_array( (int) $i, array( 1, 2, 3 ), true ) ) { stateart_proof_feature( $i, $items, $img ); continue; } ?>
    <article class="row in">
      <div class="row-img"><?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy"><?php endif; ?></div>
      <h3><?php echo esc_html( stateart_mod( "proof_{$i}_title" ) ); ?></h3>
      <ul>
		<?php foreach ( $items as $it ) : ?>
        <li><?php echo esc_html( $it[0] ); ?><b><?php echo esc_html( $it[1] ); ?></b></li>
		<?php endforeach; ?>
      </ul>
    </article>
	<?php endforeach; ?>
  </div>
	<?php $inds = $industries ? stateart_lines( stateart_mod( 'industries' ) ) : array(); if ( $inds ) : ?>
  <p class="dark-kicker"><?php echo esc_html( stateart_mod( 'industries_title' ) ); ?></p>
  <ul class="tiles"><?php foreach ( $inds as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
	<?php endif; ?>
</section>
	<?php
}

/* Dropdown button for keyboard and touch: toggles the submenu; Escape and outside clicks close it. */
add_action(
	'wp_footer',
	function () {
		?>
<script>
(() => {
  const drop = document.querySelector('.nav-drop.sa-services');
  if (drop) {
    const button = drop.querySelector('.nav-drop-btn');
    const panel = drop.querySelector('.sa-panel');
    let hoverTimer, pinned = false;
    function show(open) {
      clearTimeout(hoverTimer);
      drop.classList.toggle('open', open);
      button.setAttribute('aria-expanded', String(open));
      panel.inert = !open;
      if (!open) { pinned = false; panel.scrollTop = 0; }
    }
    show(false);
    button.addEventListener('click', () => {
      pinned = !drop.classList.contains('open');
      show(pinned);
    });
    drop.addEventListener('pointerenter', event => {
      if (event.pointerType === 'mouse') hoverTimer = setTimeout(() => show(true), 170);
    });
    drop.addEventListener('pointerleave', () => {
      clearTimeout(hoverTimer);
      if (!pinned && !panel.contains(document.activeElement)) show(false);
    });
    drop.addEventListener('focusout', event => {
      if (!drop.contains(event.relatedTarget)) show(false);
    });
    document.addEventListener('click', event => {
      if (!drop.contains(event.target) || event.target.closest('a')) show(false);
    });
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && drop.classList.contains('open')) {
        if (drop.contains(document.activeElement)) button.focus();
        show(false);
      }
    });
    window.matchMedia('(max-width:900px)').addEventListener('change', () => show(false));
  }
  const menu = document.getElementById('menu');
  if (menu) menu.addEventListener('keydown', event => {
    if (event.key !== 'Tab' || !menu.classList.contains('open')) return;
    const items = Array.from(menu.querySelectorAll('a[href],button:not([disabled]),summary')).filter(el => el.getClientRects().length);
    const first = items[0], last = items[items.length - 1];
    if (event.shiftKey && event.target === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && event.target === last) {
      event.preventDefault();
      first.focus();
    }
  });
})();

(function(){var d=document.querySelectorAll('.nav-drop:not(.sa-services)');if(!d.length)return;function shut(x){x.classList.remove('open');var b=x.querySelector('.nav-drop-btn');if(b)b.setAttribute('aria-expanded','false')}d.forEach(function(x){var b=x.querySelector('.nav-drop-btn');b.addEventListener('click',function(e){e.stopPropagation();var o=!x.classList.contains('open');d.forEach(shut);if(o){x.classList.add('open');b.setAttribute('aria-expanded','true')}})});document.addEventListener('click',function(e){d.forEach(function(x){if(!x.contains(e.target))shut(x)})});document.addEventListener('keydown',function(e){if(e.key==='Escape')d.forEach(shut)})})();</script>
		<?php
	},
	50
);
