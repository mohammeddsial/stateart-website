<?php
/**
 * Appearance > Customize > Stateart homepage.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_panel(
			'stateart',
			array(
				'title'       => __( 'Stateart homepage', 'stateart' ),
				'description' => __( 'Texts and images for every section of the home page. Projects, Clients and Packages have their own menus in the dashboard.', 'stateart' ),
				'priority'    => 20,
			)
		);
		$sections = array(
			'hero'      => __( '1–2. Hero and slideshow', 'stateart' ),
			'intro'     => __( '4. Ticker and introduction', 'stateart' ),
			'services'  => __( '5. Services and hover images', 'stateart' ),
			'proof'     => __( '9. Dark section: numbers, values, industries', 'stateart' ),
			'clients'   => __( '10–11. Logos heading and slider', 'stateart' ),
			'solutions' => __( '12. Solutions headline and tabs', 'stateart' ),
			'cta'       => __( '13. Contact call to action', 'stateart' ),
			'footer'    => __( '14. Footer, contact details and brief form', 'stateart' ),
			'cases'     => __( '15. Case studies page', 'stateart' ),
			'seo'       => __( '16. SEO and AI search', 'stateart' ),
		);
		$p = 10;
		foreach ( $sections as $id => $title ) {
			$wp_customize->add_section( 'stateart_' . $id, array( 'title' => $title, 'panel' => 'stateart', 'priority' => $p++ ) );
		}
		foreach ( stateart_fields() as $key => $f ) {
			list( $section, $label, $type, $default ) = $f;
			$sanitize = array(
				'text'     => 'sanitize_text_field',
				'textarea' => 'sanitize_textarea_field',
				'email'    => 'sanitize_email',
				'image'    => 'esc_url_raw',
				'video'    => 'esc_url_raw',
			);
			$wp_customize->add_setting(
				'sa_' . $key,
				array(
					'default'           => $default,
					'sanitize_callback' => $sanitize[ $type ],
				)
			);
			$args = array(
				'label'   => $label,
				'section' => 'stateart_' . $section,
			);
			if ( 'video' === $type ) {
				$args['mime_type'] = 'video';
				$wp_customize->add_control( new WP_Customize_Upload_Control( $wp_customize, 'sa_' . $key, $args ) );
			} elseif ( 'image' === $type ) {
				$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'sa_' . $key, $args ) );
			} else {
				$args['type'] = $type;
				$wp_customize->add_control( 'sa_' . $key, $args );
			}
		}
	}
);
