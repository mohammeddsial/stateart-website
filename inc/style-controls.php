<?php
/**
 * Appearance → Customize → Stateart Style Guide.
 * Every control starts at the current design; only changed values are printed.
 *
 * @package stateart
 */

function stateart_style_palette() {
	return array(
		'navy'    => array( 'Primary (headings, buttons)', '#451638' ),
		'ink'     => array( 'Body text', '#451638' ),
		'paper'   => array( 'Page background', '#FFF8EF' ),
		'soft'    => array( 'Soft background', '#F6EDE6' ),
		'yellow'  => array( 'Yellow accent', '#ffe600' ),
		'cyan'    => array( 'Cyan accent', '#00aeef' ),
		'magenta' => array( 'Magenta accent', '#ec008c' ),
		'ink-2'   => array( 'Dark shade', '#592D4D' ),
		'mute'    => array( 'Muted text', '#76566B' ),
		'line'    => array( 'Lines and borders', '#DFCDC9' ),
	);
}

function stateart_style_levels() {
	return array(
		'h1' => 'Heading 1',
		'h2' => 'Heading 2',
		'h3' => 'Heading 3',
		'h4' => 'Heading 4',
		'p'  => 'Paragraph text',
	);
}

function stateart_style_size( $value ) {
	$size = is_numeric( $value ) ? (int) $value : 0;
	return $size >= 10 && $size <= 160 ? $size : 0;
}

/** Build the override CSS from saved values keyed like "navy" or "h1_color". */
function stateart_style_css( array $mods ) {
	$vars = '';
	foreach ( stateart_style_palette() as $name => $row ) {
		$color = sanitize_hex_color( $mods[ $name ] ?? '' );
		if ( $color && 0 !== strcasecmp( $color, $row[1] ) ) {
			$vars .= ( $vars ? ';' : '' ) . "--$name:$color";
		}
	}
	$css = $vars ? ":root{{$vars}}" : '';

	foreach ( array_keys( stateart_style_levels() ) as $tag ) {
		// The unused id lifts specificity above the theme's class rules.
		$sel   = "body :is($tag,#sa-x)";
		$color = sanitize_hex_color( $mods[ "{$tag}_color" ] ?? '' );
		$bg    = sanitize_hex_color( $mods[ "{$tag}_bg" ] ?? '' );
		$rules = array();
		if ( $color ) {
			$rules[] = "color:$color!important";
		}
		if ( $bg ) {
			$rules[] = "background-color:$bg!important";
			$rules[] = 'padding-inline:.2em';
		}
		if ( $rules ) {
			$css .= $sel . '{' . implode( ';', $rules ) . '}';
		}
		if ( $color ) {
			$css .= "$sel span{color:inherit!important}";
		}
		$mobile  = stateart_style_size( $mods[ "{$tag}_size_mobile" ] ?? '' );
		$desktop = stateart_style_size( $mods[ "{$tag}_size" ] ?? '' );
		if ( $mobile ) {
			$css .= "@media(max-width:781px){{$sel}{font-size:{$mobile}px!important}}";
		}
		if ( $desktop ) {
			$css .= "@media(min-width:782px){{$sel}{font-size:{$desktop}px!important}}";
		}
	}
	return $css;
}

function stateart_style_inject( $html, $css ) {
	return $css ? str_replace( '</head>', '<style id="stateart-style">' . $css . '</style></head>', $html ) : $html;
}

function stateart_style_current() {
	$mods = array();
	$keys = array_keys( stateart_style_palette() );
	foreach ( array_keys( stateart_style_levels() ) as $tag ) {
		array_push( $keys, "{$tag}_color", "{$tag}_bg", "{$tag}_size", "{$tag}_size_mobile" );
	}
	foreach ( $keys as $key ) {
		$mods[ $key ] = get_theme_mod( "sa_style_$key", '' );
	}
	return stateart_style_css( $mods );
}

add_action(
	'wp_head',
	function () {
		$css = stateart_style_current();
		if ( $css ) {
			echo '<style id="stateart-style">' . $css . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- built from validated colours and integers.
		}
	},
	200
);

function stateart_style_color_control( $wp_customize, $key, $label, $section, $default = '' ) {
	$wp_customize->add_setting( "sa_style_$key", array( 'default' => $default, 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, "sa_style_$key", array( 'label' => $label, 'section' => $section ) ) );
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_panel(
			'stateart_style',
			array(
				'title'       => 'Stateart Style Guide',
				'description' => 'Leave a control empty to keep the current design.',
				'priority'    => 31,
			)
		);
		$wp_customize->add_section( 'sa_style_colors', array( 'title' => 'Brand colours', 'panel' => 'stateart_style' ) );
		foreach ( stateart_style_palette() as $name => $row ) {
			stateart_style_color_control( $wp_customize, $name, $row[0], 'sa_style_colors', $row[1] );
		}
		foreach ( stateart_style_levels() as $tag => $title ) {
			$section = "sa_style_$tag";
			$wp_customize->add_section( $section, array( 'title' => $title, 'panel' => 'stateart_style' ) );
			stateart_style_color_control( $wp_customize, "{$tag}_color", 'Font colour', $section );
			stateart_style_color_control( $wp_customize, "{$tag}_bg", 'Background colour', $section );
			foreach ( array( 'size' => 'Size on desktop (px)', 'size_mobile' => 'Size on mobile (px)' ) as $suffix => $label ) {
				$id = "sa_style_{$tag}_{$suffix}";
				$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => function ( $v ) { return stateart_style_size( $v ) ?: ''; } ) );
				$wp_customize->add_control( $id, array( 'label' => $label, 'section' => $section, 'type' => 'number', 'input_attrs' => array( 'min' => 10, 'max' => 160 ) ) );
			}
		}
	}
);

add_action(
	'customize_save_after',
	function () {
		do_action( 'litespeed_purge_all' );
	}
);
