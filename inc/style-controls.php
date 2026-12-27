<?php
/**
 * Appearance → Customize → Stateart Style Guide.
 * Every control starts at the current design; only changed values are printed.
 *
 * @package stateart
 */

const STATEART_STYLE_BRAND = '#1f6f9f';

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

/** WCAG contrast between two six-digit hex colours. */
function stateart_style_contrast( $a, $b ) {
	$light = array();
	foreach ( array( $a, $b ) as $hex ) {
		$rgb = array();
		foreach ( str_split( substr( $hex, 1 ), 2 ) as $part ) {
			$v     = hexdec( $part ) / 255;
			$rgb[] = $v <= .04045 ? $v / 12.92 : pow( ( $v + .055 ) / 1.055, 2.4 );
		}
		$light[] = .2126 * $rgb[0] + .7152 * $rgb[1] + .0722 * $rgb[2];
	}
	return ( max( $light ) + .05 ) / ( min( $light ) + .05 );
}

/**
 * Eleven shades of one colour, 50 (lightest) to 950 (darkest), at even steps to the eye.
 * Works in OKLCH: the hue stays, the lightness is set per step, and the strength is lowered until the screen can show it.
 */
function stateart_style_scale( $hex ) {
	if ( 4 === strlen( $hex ) ) {
		$hex = '#' . $hex[1] . $hex[1] . $hex[2] . $hex[2] . $hex[3] . $hex[3];
	}
	$c = array();
	foreach ( str_split( substr( $hex, 1 ), 2 ) as $part ) {
		$v   = hexdec( $part ) / 255;
		$c[] = $v <= .04045 ? $v / 12.92 : pow( ( $v + .055 ) / 1.055, 2.4 );
	}
	$l = pow( .4122214708 * $c[0] + .5363325363 * $c[1] + .0514459929 * $c[2], 1 / 3 );
	$m = pow( .2119034982 * $c[0] + .6806995451 * $c[1] + .1073969566 * $c[2], 1 / 3 );
	$s = pow( .0883024619 * $c[0] + .2817188376 * $c[1] + .6299787005 * $c[2], 1 / 3 );
	$a = 1.9779984951 * $l - 2.4285922050 * $m + .4505937099 * $s;
	$b = .0259040371 * $l + .7827717662 * $m - .8086757660 * $s;

	// Step => lightness, share of the colour's strength.
	$steps = array(
		50 => array( .975, .12 ), 100 => array( .95, .22 ), 200 => array( .895, .45 ), 300 => array( .82, .7 ), 400 => array( .72, .9 ),
		500 => array( .63, 1 ), 600 => array( .53, 1 ), 700 => array( .45, .9 ), 800 => array( .37, .75 ), 900 => array( .3, .62 ), 950 => array( .22, .5 ),
	);
	$scale = array();
	foreach ( $steps as $step => $row ) {
		for ( $k = $row[1]; ; $k -= .02 ) {
			$k   = max( 0, $k );
			$l   = pow( $row[0] + .3963377774 * $a * $k + .2158037573 * $b * $k, 3 );
			$m   = pow( $row[0] - .1055613458 * $a * $k - .0638541728 * $b * $k, 3 );
			$s   = pow( $row[0] - .0894841775 * $a * $k - 1.2914855480 * $b * $k, 3 );
			$rgb = array(
				4.0767416621 * $l - 3.3077115913 * $m + .2309699292 * $s,
				-1.2684380046 * $l + 2.6097574011 * $m - .3413193965 * $s,
				-.0041960863 * $l - .7034186147 * $m + 1.7076147010 * $s,
			);
			if ( ! $k || ( min( $rgb ) >= -.0005 && max( $rgb ) <= 1.0005 ) ) {
				break;
			}
		}
		$out = '#';
		foreach ( $rgb as $v ) {
			$v    = min( 1, max( 0, $v ) );
			$v    = $v <= .0031308 ? 12.92 * $v : 1.055 * pow( $v, 1 / 2.4 ) - .055;
			$out .= sprintf( '%02x', (int) round( $v * 255 ) );
		}
		$scale[ $step ] = $out;
	}
	return $scale;
}

/** Ready-made palettes. "current" is the design as shipped; "custom" is built from one main colour. */
function stateart_style_palettes( $brand = '' ) {
	$own  = stateart_style_scale( sanitize_hex_color( $brand ) ?: STATEART_STYLE_BRAND );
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
		'charcoal'   => $make( 'Charcoal and amber', '#1f2328', '#1f2328', '#faf8f4', '#f0ece4', '#ffb000', '#343a42', '#4b535d', '#5f656c', '#ddd7cc' ),
		'terracotta' => $make( 'Terracotta and cream', '#5a2218', '#5a2218', '#fff6f0', '#f7e9e0', '#ffc933', '#743024', '#95493a', '#855f55', '#e6d0c6' ),
		// Built on Buttery White #FFFCEB. Their section backgrounds are in stateart_style_sections().
		'butter'         => $make( 'Buttery White 1: All butter', '#1f2328', '#1f2328', '#fffceb', '#fff6cf', '#ffb000', '#343a42', '#4b535d', '#5f6266', '#e8dcae' ),
		'butter-ink'     => $make( 'Buttery White 2: Butter and ink', '#1f2328', '#1f2328', '#fffceb', '#f5efd8', '#ffb000', '#343a42', '#4b535d', '#5f6266', '#e0d8ba' ),
		'butter-sky'     => $make( 'Buttery White 3: Butter and sky', '#0c3149', '#0c3149', '#fffceb', '#e4f4fa', '#ffb000', '#174a6a', '#2a6488', '#4d6472', '#c6dde6' ),
		'butter-magenta' => $make( 'Buttery White 4: Butter and magenta', '#47102f', '#47102f', '#fffceb', '#fce8f0', '#d1007a', '#661c46', '#87305f', '#77505f', '#ecc9d7' ),
		'butter-olive'   => $make( 'Buttery White 5: Butter and olive', '#2b3520', '#2b3520', '#fffceb', '#f0f1d8', '#ffb000', '#3f4d30', '#586943', '#5d6550', '#d5d9b4' ),
		// Sahil's colour study: cream, oat, espresso, olive buttons, honey highlights, soft clay blocks.
		'butter-oat'     => $make( 'Buttery White 6: Olive, honey and clay', '#26251e', '#26251e', '#fffceb', '#eae4d2', '#414f34', '#3a382e', '#414f34', '#58564a', '#d8d1bb' ),
		'custom'         => $make( 'My own colour', $own[900], $own[900], '#fffceb', $own[100], '#ffb000', $own[800], $own[700], $own[700], $own[200] ),
	);
}

/**
 * Section colours that follow a palette; the stylesheets fix these.
 * Logo colours and photos stay the same in every palette.
 */
function stateart_style_sections( $slug, $brand = '', $accent = '' ) {
	$strong = array(
		'current'        => '#f3d9ea',
		'charcoal'       => '#f7dfae',
		'original'       => '#d3dcf5',
		'emerald'        => '#bfe3d3',
		'terracotta'     => '#f4cfbc',
		'butter'         => '#ffefb0',
		'butter-ink'     => '#ffe9a3',
		'butter-sky'     => '#bde6f6',
		'butter-magenta' => '#f8c9dd',
		'butter-olive'   => '#dce3ae',
		'butter-oat'     => '#e7b4a1',
	);
	$dark_accent = in_array( $slug, array( 'butter-magenta', 'butter-oat' ), true );
	if ( 'custom' === $slug ) {
		$own              = stateart_style_scale( sanitize_hex_color( $brand ) ?: STATEART_STYLE_BRAND );
		$strong['custom'] = $own[200];
		$dark_accent      = $accent && stateart_style_contrast( $own[900], $accent ) < stateart_style_contrast( '#ffffff', $accent );
	}
	if ( ! isset( $strong[ $slug ] ) ) {
		return '';
	}
	// --dk, --dk-3 and --ac are read at the root, so sections that turn light keep the palette's own dark and accent.
	$css = ":root{--strong:{$strong[$slug]};--dk:var(--ink);--dk-3:var(--ink-3);--ac:var(--yellow)}"
		. '.hero,.svc-slide,.tour-tip,.tour-tip::before{background-color:var(--dk)}'
		. '.rise-title,.ev-screen,.deck-screen.light{color:var(--dk)}'
		. '.arc .proof-steps::before{--tint:var(--ac)}'
		. '.arc .proof-steps li:nth-child(odd)::before{background:var(--dk-3);color:#fff}'
		. '.arc .proof-steps li:nth-child(even)::before{background:var(--ac);color:var(--dk)}'
		. '.pop>:nth-child(n){--tile:var(--strong)}'
		. '.home .rise-field:not(.quote-field),.events{background:var(--strong)}'
		. '.rise-squares i,.events .ev-strips i{background:color-mix(in srgb,#fff 38%,transparent)}'
		. '.home .quote-field,.case-field,.case-screen,.cta,.home .clients.over-intro{background:var(--soft)}'
		. '.home .quote-back.cross i.up,.home .quote-back b{background:var(--strong)}'
		. '.case-screen i{background:color-mix(in srgb,var(--strong) 70%,transparent)}'
		. '.case-screen i:nth-child(even){background:color-mix(in srgb,var(--strong) 40%,transparent)}'
		. '.top-screen{background:linear-gradient(135deg,var(--paper),var(--soft) 52%,var(--strong))}'
		. '.rise-boxes{display:none}.cta{border-image:linear-gradient(var(--soft),var(--soft)) fill 0//0 100vmax}'
		. '.rise-window>i:nth-child(1){background:color-mix(in srgb,var(--cyan) 45%,#fff)}'
		. '.rise-window>i:nth-child(2){background:#ffb000}'
		. '.rise-window>i:nth-child(3){background:color-mix(in srgb,var(--magenta) 45%,#fff)}'
		. '.services.stage,.svc-full{background:var(--ink)}'
		. '.services.stage .svc-back{opacity:.16}';

	if ( 'butter' === $slug ) {
		// Services, How we work and the footer turn light, so their text turns dark.
		$css .= '.services.stage,.dark,.foot,.cs-next{--paper:#1f2328;--line:#4b4a40;--mute:#5a5848;--yellow:#7a4e00}'
			. '.services.stage{--ink:#fffceb;color:var(--paper)}.dark{--ink:#fffceb;--ink-2:#fff6cf;--ink-3:#ffefb0}.foot,.cs-next{--ink:#ffefb0}'
			. '.services.stage .svc-back{display:none}'
			. '.stage .svc a{background:#1f2328;color:#fffceb}'
			. '.stage .svc:hover a,.stage .svc.trail a{background:#4b4a40;color:#fffceb}'
			. '.stage .svc a:hover,.stage .svc a.on{background:#ffb000;color:#1f2328}'
			. '.svc-lines i{background:#1f232826}.svc-lines b{background:#1f2328}'
			. '.dark .deck-rows,.dark .deck-rows>div,.dark .deck-cols,.dark .deck-cols li{border-color:#1f232830!important}'
			. '.deck-art.lines i,.deck-art.lines b{background:#1f23281c}'
			. ':is(.stage,.dark,.foot) :is(.btn,.view-all):not(:hover){background-color:#ffb000;color:#1f2328}'
			. '.stage .view-all:hover{background-color:#1f2328;color:#fffceb}'
			. '.svc-full{background:#1f2328}';
	}
	if ( $dark_accent ) {
		// The accent is dark here: white text on it, and a pale accent on dark backgrounds.
		$css .= ':is(.btn,.submit,.cta-dot,.view-all,.cs-more-btn):not(:hover),.svc-tag,.cp-btn:hover,.tour-steps li.on button::before,'
			. '.sa-intro :is(.primary,.install-tool button):not(:hover),.res .hl,.res .hl span,.social a:is(:hover,:focus-visible),.nav-brief:hover .arrow-circle{color:#fff}'
			. ':root{--on-accent:#fff}#calculator .pp-table button[aria-pressed=true]{color:#fff!important}'
			. '.arc .proof-steps li:nth-child(even)::before{color:#fff}'
			. '.hero,.ticker,.menu,.stage,.svc-full,.dark,.foot,.book,.cs-next,.tour-tip{--yellow:var(--strong)}'
			. ':is(.stage,.dark,.foot,.book) :is(.btn,.view-all):not(:hover),.foot .social a:is(:hover,:focus-visible){color:var(--ink)}'
			// These two are set outside the rules above: the ticker's own items and the Projects button.
			. '.ticker{--lime:var(--yellow)}.home .work .work-more a.view-all:not(:hover){color:#fff}';
	}
	if ( 'butter' !== $slug && ! $dark_accent ) {
		return $css;
	}
	$amber = '#ffb000';
	if ( 'butter-oat' === $slug ) {
		// Honey is this palette's highlight: on dark backgrounds, in the hero window and the colour line.
		$amber = '#f2cb68';
		// The shade over the hero pictures is navy in the stylesheet.
		$css  .= '.hero-media::after{background:linear-gradient(180deg,color-mix(in srgb,var(--dk) 55%,transparent),color-mix(in srgb,var(--dk) 12%,transparent) 38%,color-mix(in srgb,var(--dk) 12%,transparent) 62%,color-mix(in srgb,var(--dk) 60%,transparent))}';
		$css  .= '.hero,.ticker,.menu,.stage,.svc-full,.dark,.foot,.book,.cs-next,.tour-tip{--yellow:#f2cb68}.rise-window>i:nth-child(2){background:#f2cb68}';
	}
	// These change the accent, so the logo's colour line gets its amber third back.
	return $css . ':is(.rise-title,.rise-name,.deck-title,.events h2,.arc-load,.cp-photo,.bd-mark)::after,.faq-categories p::before,'
		. '.brand-bar i,.nav-cmy i{--yellow:' . $amber . '}';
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

function stateart_style_hex6( $value ) {
	$hex = (string) sanitize_hex_color( $value );
	return 4 === strlen( $hex ) ? '#' . $hex[1] . $hex[1] . $hex[2] . $hex[2] . $hex[3] . $hex[3] : $hex;
}

/** Build the override CSS from saved values keyed like "navy" or "h1_color". */
function stateart_style_css( array $mods ) {
	$palettes = stateart_style_palettes( $mods['brand'] ?? '' );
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
	$css  = $vars ? ":root{{$vars}}" : '';
	$css .= stateart_style_sections( $mods['palette'] ?? '', $mods['brand'] ?? '', stateart_style_hex6( $mods['yellow'] ?? '' ) );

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
	$keys = array_merge( array( 'palette', 'brand' ), array_keys( stateart_style_palette() ) );
	foreach ( array_keys( stateart_style_levels() ) as $tag ) {
		array_push( $keys, "{$tag}_color", "{$tag}_bg", "{$tag}_size", "{$tag}_size_mobile" );
	}
	foreach ( $keys as $key ) {
		$mods[ $key ] = get_theme_mod( "sa_style_$key", '' );
	}
	return stateart_style_css( $mods );
}

/** Main colour in use, for the browser's address bar on phones. */
function stateart_style_main_color() {
	$picked   = sanitize_hex_color( get_theme_mod( 'sa_style_navy', '' ) );
	$palettes = stateart_style_palettes( get_theme_mod( 'sa_style_brand', '' ) );
	return $picked ? $picked : ( $palettes[ get_theme_mod( 'sa_style_palette', 'current' ) ] ?? $palettes['current'] )['colors']['navy'];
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
		stateart_style_color_control( $wp_customize, 'brand', 'Main colour for "My own colour"', 'sa_style_palette' );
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
function stateart_style_switcher_html( array $palettes, $customize_url, $brand = '' ) {
	$sets     = array();
	$sections = array();
	$buttons  = '';
	foreach ( $palettes as $slug => $palette ) {
		foreach ( $palette['colors'] as $name => $color ) {
			$sets[ $slug ][ "--$name" ] = $color;
		}
		$sections[ $slug ] = stateart_style_sections( $slug, $brand );
		$c        = $palette['colors'];
		$buttons .= '<button type="button" data-palette="' . $slug . '"><i style="background:linear-gradient(90deg,' . $c['navy'] . ' 50%,' . $c['paper'] . ' 50% 75%,' . $c['yellow'] . ' 75%)"></i>' . htmlspecialchars( $palette['label'] ) . '</button>';
	}
	return '<details id="sa-try" dir="ltr" lang="en"><summary>Try colours</summary><p>Only you see this. Nothing is saved.</p>' . $buttons
		. '<button type="button" data-palette="">Reset</button><a href="' . htmlspecialchars( $customize_url ) . '">Save one for everyone</a></details>'
		. '<style>#sa-try{position:fixed;left:12px;bottom:12px;z-index:9000;max-width:290px;max-height:calc(100vh - 24px);overflow:auto;background:#fff;color:#111;border:1px solid #ccc;border-radius:10px;padding:10px 14px;font:14px/1.4 Arial,sans-serif;box-shadow:0 6px 24px #0003}'
		. '#sa-try summary{cursor:pointer;font-weight:700}#sa-try p{margin:8px 0;font-size:12px}#sa-try button{display:flex;gap:8px;align-items:center;width:100%;margin:4px 0;padding:7px 8px;background:#fff;color:#111;border:1px solid #ddd;border-radius:6px;cursor:pointer;font:inherit;text-align:left}'
		. '#sa-try button[aria-pressed="true"]{border:2px solid #111}#sa-try i{width:36px;height:16px;border:1px solid #0002;flex:none}#sa-try a{display:block;margin-top:8px;color:#111;text-decoration:underline}</style>'
		. '<script>(function(){var sets=' . json_encode( $sets ) . ',css=' . json_encode( $sections ) . ',saved=document.getElementById("stateart-style"),own=saved?saved.textContent:"",extra=document.head.appendChild(document.createElement("style")),box=document.getElementById("sa-try"),root=document.documentElement.style,key="saTryPalette";'
		. 'function use(n){Object.keys(sets.current).forEach(function(v){n&&sets[n]?root.setProperty(v,sets[n][v]):root.removeProperty(v)});'
		// A tried palette replaces the saved palette's section backgrounds, and the pinned "How we work" screens follow.
		. 'if(saved){var t=own;n&&Object.keys(css).forEach(function(k){if(css[k])t=t.replace(css[k],"")});saved.textContent=t}extra.textContent=n&&css[n]||"";'
		. 'var deck=document.querySelector(".dark.deck");if(deck)deck.style.setProperty("--deck",getComputedStyle(deck).backgroundColor);box.querySelectorAll("button").forEach(function(b){b.setAttribute("aria-pressed",!!n&&b.dataset.palette===n)});n?sessionStorage.setItem(key,n):sessionStorage.removeItem(key)}'
		. 'box.addEventListener("click",function(e){var b=e.target.closest("button");if(b)use(b.dataset.palette)});var s=sessionStorage.getItem(key);if(s){use(s);box.open=true}})();</script>';
}

// Shown to signed-in administrators, and to everyone on a local copy of the site.
add_action(
	'wp_footer',
	function () {
		if ( is_customize_preview() || ( ! current_user_can( 'edit_theme_options' ) && 'local' !== wp_get_environment_type() ) ) {
			return;
		}
		$brand = get_theme_mod( 'sa_style_brand', '' );
		echo stateart_style_switcher_html( stateart_style_palettes( $brand ), admin_url( 'customize.php?autofocus[panel]=stateart_style' ), $brand ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from fixed palettes, escaped link.
	}
);
