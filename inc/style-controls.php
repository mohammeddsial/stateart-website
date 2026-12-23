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

/** Ready-made palettes. "current" is the design as shipped. */
function stateart_style_palettes() {
	$make = function ( $label, $navy, $ink, $paper, $soft, $yellow, $ink2, $ink3, $mute, $line ) {
		return array(
			'label'  => $label,
			'colors' => array(
				'navy' => $navy, 'ink' => $ink, 'paper' => $paper, 'soft' => $soft, 'yellow' => $yellow,
				'cyan' => '#00aeef', 'magenta' => '#ec008c', 'ink-2' => $ink2, 'ink-3' => $ink3, 'mute' => $mute, 'line' => $line,
			),
		);
	};
	return array(
		'current'    => $make( 'Aubergine and ivory (current)', '#451638', '#451638', '#fff8ef', '#f6ede6', '#ffe600', '#592d4d', '#784f6b', '#76566b', '#dfcdc9' ),
		'original'   => $make( 'Original navy and white', '#1a2a5e', '#0f1a36', '#ffffff', '#f6f6f6', '#ffe600', '#18244a', '#26335e', '#5d6784', '#e6e6e6' ),
		'emerald'    => $make( 'Emerald and mint', '#0f3d33', '#0f3d33', '#f5faf7', '#e8f1ec', '#ffd447', '#1b5546', '#2f7260', '#56706a', '#cbddd5' ),
		'charcoal'   => $make( 'Charcoal and amber', '#1f2328', '#1f2328', '#faf8f4', '#f0ece4', '#ffb000', '#343a42', '#4b535d', '#676d74', '#ddd7cc' ),
		'terracotta' => $make( 'Terracotta and cream', '#5a2218', '#5a2218', '#fff6f0', '#f7e9e0', '#ffc933', '#743024', '#95493a', '#855f55', '#e6d0c6' ),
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
	$palettes = stateart_style_palettes();
	$current  = $palettes['current']['colors'];
	$chosen   = $palettes[ $mods['palette'] ?? '' ]['colors'] ?? $current;
	$vars     = '';
	foreach ( $current as $name => $shipped ) {
		$picked = sanitize_hex_color( $mods[ $name ] ?? '' );
		$color  = $picked ? $picked : $chosen[ $name ];
		if ( 0 !== strcasecmp( $color, $shipped ) ) {
			$vars .= ( $vars ? ';' : '' ) . "--$name:$color";
		}
	}
	// The Estimator keeps two panel shades of its own; they follow the soft background.
	if ( preg_match( '/--soft:(#[0-9a-f]+)/i', $vars, $soft ) ) {
		$vars .= ";--panel:{$soft[1]};--tint:{$soft[1]}";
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
	$keys = array_merge( array( 'palette' ), array_keys( stateart_style_palette() ) );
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

function stateart_style_color_control( $wp_customize, $key, $label, $section ) {
	$wp_customize->add_setting( "sa_style_$key", array( 'default' => '', 'sanitize_callback' => 'sanitize_hex_color' ) );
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
		$choices = array_map( function ( $p ) { return $p['label']; }, stateart_style_palettes() );
		$wp_customize->add_section( 'sa_style_palette', array( 'title' => 'Colour palette', 'panel' => 'stateart_style' ) );
		$wp_customize->add_setting(
			'sa_style_palette',
			array(
				'default'           => 'current',
				'sanitize_callback' => function ( $v ) { return isset( stateart_style_palettes()[ $v ] ) ? $v : 'current'; },
			)
		);
		$wp_customize->add_control( 'sa_style_palette', array( 'label' => 'Choose a palette', 'section' => 'sa_style_palette', 'type' => 'radio', 'choices' => $choices ) );
		$wp_customize->add_section( 'sa_style_colors', array( 'title' => 'Fine-tune single colours', 'description' => 'A colour picked here replaces that colour of the palette. Clear it to use the palette again.', 'panel' => 'stateart_style' ) );
		foreach ( stateart_style_palette() as $name => $row ) {
			stateart_style_color_control( $wp_customize, $name, $row[0], 'sa_style_colors' );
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

/** Floating panel to try palettes on any page. Saves nothing on the server. */
function stateart_style_switcher_html( array $palettes, $customize_url ) {
	$sets    = array();
	$buttons = '';
	foreach ( $palettes as $slug => $palette ) {
		foreach ( $palette['colors'] as $name => $color ) {
			$sets[ $slug ][ "--$name" ] = $color;
		}
		$c        = $palette['colors'];
		$buttons .= '<button type="button" data-palette="' . $slug . '"><i style="background:linear-gradient(90deg,' . $c['navy'] . ' 50%,' . $c['paper'] . ' 50% 75%,' . $c['yellow'] . ' 75%)"></i>' . htmlspecialchars( $palette['label'] ) . '</button>';
	}
	return '<details id="sa-try" dir="ltr" lang="en"><summary>Try colours</summary><p>Only you see this. Nothing is saved.</p>' . $buttons
		. '<button type="button" data-palette="">Reset</button><a href="' . htmlspecialchars( $customize_url ) . '">Save one for everyone</a></details>'
		. '<style>#sa-try{position:fixed;left:12px;bottom:12px;z-index:9000;max-width:270px;background:#fff;color:#111;border:1px solid #ccc;border-radius:10px;padding:10px 14px;font:14px/1.4 Arial,sans-serif;box-shadow:0 6px 24px #0003}'
		. '#sa-try summary{cursor:pointer;font-weight:700}#sa-try p{margin:8px 0;font-size:12px}#sa-try button{display:flex;gap:8px;align-items:center;width:100%;margin:4px 0;padding:7px 8px;background:#fff;color:#111;border:1px solid #ddd;border-radius:6px;cursor:pointer;font:inherit;text-align:left}'
		. '#sa-try button[aria-pressed="true"]{border:2px solid #111}#sa-try i{width:36px;height:16px;border:1px solid #0002;flex:none}#sa-try a{display:block;margin-top:8px;color:#111;text-decoration:underline}</style>'
		. '<script>(function(){var sets=' . json_encode( $sets ) . ',box=document.getElementById("sa-try"),root=document.documentElement.style,key="saTryPalette";'
		. 'function use(n){Object.keys(sets.current).forEach(function(v){n&&sets[n]?root.setProperty(v,sets[n][v]):root.removeProperty(v)});box.querySelectorAll("button").forEach(function(b){b.setAttribute("aria-pressed",!!n&&b.dataset.palette===n)});n?sessionStorage.setItem(key,n):sessionStorage.removeItem(key)}'
		. 'box.addEventListener("click",function(e){var b=e.target.closest("button");if(b)use(b.dataset.palette)});var s=sessionStorage.getItem(key);if(s){use(s);box.open=true}})();</script>';
}

add_action(
	'wp_footer',
	function () {
		if ( is_customize_preview() || ( ! current_user_can( 'edit_theme_options' ) && 'local' !== wp_get_environment_type() ) ) {
			return;
		}
		echo stateart_style_switcher_html( stateart_style_palettes(), admin_url( 'customize.php?autofocus[panel]=stateart_style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from fixed palettes, escaped link.
	}
);
