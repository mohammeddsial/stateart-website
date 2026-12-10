<?php
/**
 * Projects, Clients and Packages menus, with simple field boxes.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Field definitions per post type: key => array( label, type, options ). */
function stateart_meta_fields() {
	return array(
		'sa_project' => array(
			'sa_size'        => array( __( 'Card shape', 'stateart' ), 'select', array( 'short' => __( 'Short', 'stateart' ), 'tall' => __( 'Tall', 'stateart' ), 'wide' => __( 'Wide (full row)', 'stateart' ) ) ),
			'sa_label'       => array( __( 'Small label, e.g. Branding', 'stateart' ), 'text' ),
			'sa_name'        => array( __( 'Client or service name, e.g. Wasl Properties', 'stateart' ), 'text' ),
			'sa_kind'        => array( __( 'Pop-up kicker, e.g. Branding · Real estate', 'stateart' ), 'text' ),
			'sa_popup_title' => array( __( 'Pop-up title (empty = client name)', 'stateart' ), 'text' ),
			'sa_slug'        => array( __( 'CASE STUDY PAGE — page address, e.g. wasl (gives /case-studies/wasl/)', 'stateart' ), 'text' ),
			'sa_group'       => array( __( 'Filter on the case studies page', 'stateart' ), 'select', array( 'branding' => __( 'Branding', 'stateart' ), 'campaigns' => __( 'Campaigns', 'stateart' ), 'services' => __( 'Services', 'stateart' ) ) ),
			'sa_title_k'     => array( __( 'Page headline: dark words, e.g. Wasl,', 'stateart' ), 'text' ),
			'sa_title'       => array( __( 'Page headline: grey words', 'stateart' ), 'text' ),
			'sa_tags'        => array( __( 'Tags, comma separated', 'stateart' ), 'text' ),
			'sa_cover'       => array( __( 'Big cover image URL (empty = featured image)', 'stateart' ), 'url' ),
			'sa_statement'   => array( __( 'Big statement under the cover', 'stateart' ), 'textarea' ),
			'sa_lead'        => array( __( 'Short text under the statement', 'stateart' ), 'textarea' ),
			'sa_facts'       => array( __( 'Facts, one per line: Label: value', 'stateart' ), 'textarea' ),
			'sa_s1_title'    => array( __( 'Section 1 title (e.g. The challenge)', 'stateart' ), 'text' ),
			'sa_s1_text'     => array( __( 'Section 1 text', 'stateart' ), 'textarea' ),
			'sa_s2_title'    => array( __( 'Section 2 title (e.g. Our approach)', 'stateart' ), 'text' ),
			'sa_s2_text'     => array( __( 'Section 2 text', 'stateart' ), 'textarea' ),
			'sa_s3_title'    => array( __( 'Section 3 title', 'stateart' ), 'text' ),
			'sa_s3_text'     => array( __( 'Section 3 text', 'stateart' ), 'textarea' ),
			'sa_s4_title'    => array( __( 'Section 4 title', 'stateart' ), 'text' ),
			'sa_s4_text'     => array( __( 'Section 4 text', 'stateart' ), 'textarea' ),
			'sa_images'      => array( __( 'Page images, 4 URLs one per line: wide, pair left, pair right, full width', 'stateart' ), 'textarea' ),
			'sa_outcome'     => array( __( 'Outcome text', 'stateart' ), 'textarea' ),
			'sa_stats'       => array( __( 'Numbers, one per line: 40+ | stationery items', 'stateart' ), 'textarea' ),
			'sa_credits'     => array( __( 'Credits, one per line: Role: Name', 'stateart' ), 'textarea' ),
		),
		'sa_client'  => array(
			'sa_in_index'    => array( __( 'Show in the big client list', 'stateart' ), 'checkbox' ),
			'sa_index_name'  => array( __( 'Short name for the big list (optional)', 'stateart' ), 'text' ),
			'sa_index_order' => array( __( 'Position in the big list (1, 2, 3…)', 'stateart' ), 'number' ),
			'sa_sector'      => array( __( 'Sector, e.g. Brand / Real estate', 'stateart' ), 'text' ),
			'sa_location'    => array( __( 'Location, e.g. Dubai, UAE', 'stateart' ), 'text' ),
			'sa_hover'       => array( __( 'Hover image URL (empty = logo). Copy it from the Media Library.', 'stateart' ), 'url' ),
		),
		'sa_package' => array(
			'sa_group'       => array( __( 'Tab', 'stateart' ), 'select', array( 'brand' => __( 'Brand', 'stateart' ), 'campaigns' => __( 'Campaigns', 'stateart' ), 'production' => __( 'Production', 'stateart' ) ) ),
			'sa_icon'        => array( __( 'Icon', 'stateart' ), 'select', array( 'a' => __( 'Circle', 'stateart' ), 'b' => __( 'Cube', 'stateart' ), 'c' => __( 'Square', 'stateart' ) ) ),
			'sa_sub'         => array( __( 'Grey words after the title', 'stateart' ), 'text' ),
			'sa_description' => array( __( 'Short description', 'stateart' ), 'textarea' ),
			'sa_box'         => array( __( 'What’s in the box, one per line', 'stateart' ), 'textarea' ),
			'sa_steps'       => array( __( 'How we work, one per line', 'stateart' ), 'textarea' ),
		),
	);
}

add_action(
	'init',
	function () {
		$types = array(
			'sa_project' => array( __( 'Projects', 'stateart' ), __( 'Project', 'stateart' ), 'dashicons-portfolio', array( 'title', 'editor', 'thumbnail', 'page-attributes' ) ),
			'sa_client'  => array( __( 'Clients', 'stateart' ), __( 'Client', 'stateart' ), 'dashicons-groups', array( 'title', 'thumbnail', 'page-attributes' ) ),
			'sa_package' => array( __( 'Packages', 'stateart' ), __( 'Package', 'stateart' ), 'dashicons-screenoptions', array( 'title', 'page-attributes' ) ),
		);
		$pos = 21;
		foreach ( $types as $type => $t ) {
			register_post_type(
				$type,
				array(
					'labels'        => array(
						'name'          => $t[0],
						'singular_name' => $t[1],
						/* translators: %s: item type */
						'add_new_item'  => sprintf( __( 'Add %s', 'stateart' ), $t[1] ),
						/* translators: %s: item type */
						'edit_item'     => sprintf( __( 'Edit %s', 'stateart' ), $t[1] ),
					),
					'public'        => false,
					'show_ui'       => true,
					'show_in_menu'  => true,
					'menu_position' => $pos++,
					'menu_icon'     => $t[2],
					'supports'      => $t[3],
				)
			);
		}
	}
);

add_filter(
	'enter_title_here',
	function ( $text, $post ) {
		$map = array(
			'sa_project' => __( 'Card headline, e.g. Branding a leading real estate name in Dubai.', 'stateart' ),
			'sa_client'  => __( 'Client name', 'stateart' ),
			'sa_package' => __( 'Package title, e.g. Brand experience', 'stateart' ),
		);
		return $map[ $post->post_type ] ?? $text;
	},
	10,
	2
);

add_action(
	'add_meta_boxes',
	function () {
		foreach ( array_keys( stateart_meta_fields() ) as $type ) {
			add_meta_box( 'stateart_fields', __( 'Details', 'stateart' ), 'stateart_meta_box', $type, 'normal', 'high' );
		}
	}
);

function stateart_meta_box( $post ) {
	$fields = stateart_meta_fields()[ $post->post_type ];
	wp_nonce_field( 'stateart_meta', 'stateart_meta_nonce' );
	$notes = array(
		'sa_project' => __( 'Featured image = card picture. Main text = the Introduction on the case study page. Order = card position. Empty case study fields use the theme’s sample text.', 'stateart' ),
		'sa_client'  => __( 'Featured image = logo (shown in the scrolling logo rows). Order = logo position.', 'stateart' ),
		'sa_package' => __( 'Order = position within its tab.', 'stateart' ),
	);
	echo '<p><em>' . esc_html( $notes[ $post->post_type ] ) . '</em></p><table class="form-table" role="presentation">';
	foreach ( $fields as $key => $f ) {
		$val = get_post_meta( $post->ID, $key, true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		switch ( $f[1] ) {
			case 'select':
				echo '<select id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">';
				foreach ( $f[2] as $k => $label ) {
					echo '<option value="' . esc_attr( $k ) . '"' . selected( $val, $k, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select>';
				break;
			case 'checkbox':
				echo '<input type="checkbox" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="1"' . checked( $val, '1', false ) . '>';
				break;
			case 'textarea':
				echo '<textarea class="large-text" rows="5" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $val ) . '</textarea>';
				break;
			default:
				echo '<input class="regular-text" type="' . esc_attr( $f[1] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

add_action(
	'save_post',
	function ( $post_id, $post ) {
		$all = stateart_meta_fields();
		if ( ! isset( $all[ $post->post_type ] ) || ! isset( $_POST['stateart_meta_nonce'] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['stateart_meta_nonce'] ) ), 'stateart_meta' ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( $all[ $post->post_type ] as $key => $f ) {
			$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			switch ( $f[1] ) {
				case 'checkbox':
					$val = $raw ? '1' : '';
					break;
				case 'textarea':
					$val = sanitize_textarea_field( $raw );
					break;
				case 'url':
					$val = esc_url_raw( $raw );
					break;
				case 'number':
					$val = '' === $raw ? '' : (string) intval( $raw );
					break;
				case 'select':
					$val = array_key_exists( $raw, $f[2] ) ? $raw : (string) array_key_first( $f[2] );
					break;
				default:
					$val = sanitize_text_field( $raw );
			}
			update_post_meta( $post_id, $key, $val );
		}
	},
	10,
	2
);
