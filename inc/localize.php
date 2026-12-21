<?php
/**
 * The theme and preview exporter share these pure functions. Only public labels
 * are translated. Never change form values, keys, script code or visitor data.
 */
function stateart_ur_key( $text ) {
	return strtr( trim( preg_replace( '/\s+/u', ' ', $text ) ), array(
		'’' => "'", '‘' => "'", '“' => '"', '”' => '"', '–' => '-', '—' => '-', '…' => '...',
	) );
}

function stateart_ur_text( $text ) {
	static $dict;
	if ( null === $dict ) {
		$dict = json_decode( file_get_contents( __DIR__ . '/../assets/data/urdu.json' ), true ) ?: array();
	}
	$key = stateart_ur_key( $text );
	if ( isset( $dict[ $key ] ) ) {
		return $dict[ $key ];
	}
	if ( preg_match( '/^(.+?)\s*(↗|→|↓)$/u', $key, $bits ) ) {
		return stateart_ur_text( $bits[1] ) . ' ' . strtr( $bits[2], array( '↗' => '↖', '→' => '←' ) );
	}
	return $text;
}

/** Only navigate to the Urdu equivalent for site pages. Leave assets, external sites and APIs alone. */
function stateart_ur_url( $url, $origin ) {
	$path = $url;
	$prefix = '';
	foreach ( array_unique( array( $origin, 'https://stateart.pk' ) ) as $host ) {
		if ( $host && 0 === strpos( $path, $host . '/' ) ) {
			$path = substr( $path, strlen( $host ) );
			$prefix = $host;
			break;
		}
	}
	if ( preg_match( '~^/(?:[a-z0-9-]+/){0,2}(?:[?#].*)?$~D', $path ) && ! preg_match( '~^/(?:urdu|wp-json|wp-admin|wp-content|assets|feed|glass-preview)/~', $path ) ) {
		return $prefix . '/urdu' . $path;
	}
	return $url;
}

function stateart_ur_data( $data, $origin ) {
	foreach ( $data as $k => $v ) {
		if ( is_array( $v ) ) {
			$data[ $k ] = stateart_ur_data( $v, $origin );
		} elseif ( is_string( $v ) ) {
			if ( in_array( $k, array( 'url', 'u', 'item', '@id', 'mainEntityOfPage' ), true ) ) {
				if ( ! preg_match( '~/#(?:organization|website|logo)$~', $v ) ) {
					$data[ $k ] = stateart_ur_url( $v, $origin );
				}
			} elseif ( 'inLanguage' === $k ) {
				$data[ $k ] = 'ur-PK';
			} elseif ( is_int( $k ) || in_array( $k, array( 'sector','location','s','d','title','desc','text','description','headline','name' ), true ) ) {
				$data[ $k ] = stateart_ur_text( $v );
			}
		}
	}
	if ( isset( $data['t'], $data['box'] ) ) {
		$data['label'] = stateart_ur_text( $data['t'] );
	}
	return $data;
}

function stateart_ur_escape( $s ) {
	return htmlspecialchars( $s, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8' );
}

function stateart_ur_markup( $token, $origin ) {
	if ( 0 === strpos( $token, '<!' ) || 0 === strpos( $token, '</' ) || 0 === stripos( $token, '<style' ) ) {
		return $token;
	}
	if ( '<' !== $token[0] ) {
		$text = html_entity_decode( $token, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$value = stateart_ur_text( $text );
		if ( $text === $value ) {
			return $token;
		}
		return ( preg_match( '/^\s/u', $text ) ? ' ' : '' ) . stateart_ur_escape( $value ) . ( preg_match( '/\s$/u', $text ) ? ' ' : '' );
	}
	if ( 0 === stripos( $token, '<script' ) ) {
		if ( preg_match( '~^(<script\b[^>]*>)(.*)(</script>)$~is', $token, $parts ) ) {
			$json = false !== strpos( $parts[1], 'application/ld+json' );
			$start = $json ? 0 : strpos( $parts[2], 'window.STATEART=' );
			if ( false !== $start ) {
				$start += $json ? 0 : strlen( 'window.STATEART=' );
				$end = strrpos( $parts[2], '}' );
				$data = json_decode( substr( $parts[2], $start, $end - $start + 1 ), true );
				if ( is_array( $data ) ) {
					$encoded = json_encode( stateart_ur_data( $data, $origin ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP );
					return $parts[1] . substr( $parts[2], 0, $start ) . $encoded . substr( $parts[2], $end + 1 ) . $parts[3];
				}
			}
		}
		return $token;
	}
	if ( 0 === stripos( $token, '<html ' ) ) {
		return '<html lang="ur" dir="rtl">';
	}
	if ( false !== strpos( $token, 'lang-home' ) || false !== stripos( $token, 'hreflang=' ) ) {
		return $token;
	}
	$nav = preg_match( '~^<(?:a|iframe)\b~i', $token ) || preg_match( '~^<link\b[^>]*rel=["\']canonical~i', $token );
	$meta = preg_match( '~^<meta\b[^>]*(?:name|property)=["\'](?:description|og:(?:locale|title|description|url)|twitter:(?:title|description))["\']~i', $token );
	return preg_replace_callback( '~(\s)(href|src|aria-label|placeholder|title|alt|data-cursor|content|data-thanks)=(["\'])(.*?)\3~is', static function ( $m ) use ( $origin, $nav, $meta, $token ) {
		$key = $m[2];
		$old = html_entity_decode( $m[4], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		if ( 'href' === $key || 'src' === $key ) {
			$new = $nav ? stateart_ur_url( $old, $origin ) : $old;
		} elseif ( 'content' === $key ) {
			$new = ! $meta ? $old : ( false !== strpos( $token, 'og:locale' ) ? 'ur_PK' : stateart_ur_text( stateart_ur_url( $old, $origin ) ) );
		} else {
			$new = stateart_ur_text( $old );
		}
		return $old === $new ? $m[0] : $m[1] . $key . '="' . stateart_ur_escape( $new ) . '"';
	}, $token );
}

function stateart_render_urdu( $html, $path, $origin, $assets ) {
	if ( false !== strpos( $html, 'id="calcLocale"' ) ) {
		$css = stateart_ur_escape( $assets . '/css/urdu.css?v=' . filemtime( __DIR__ . '/../assets/css/urdu.css' ) );
		$font = stateart_ur_escape( $assets . '/fonts/noto-nastaliq-urdu-v1.woff2' );
		$html = str_replace( '</head>', '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . $font . '"><link rel="stylesheet" href="' . $css . '"></head>', $html );
		$html = str_replace( 'href="/urdu/calculator/" lang="ur" dir="rtl">اردو</a>', 'href="/calculator/" lang="en" dir="ltr">English</a>', $html );
	}
	// Existing English pages retain their expandable Urdu stories. The Urdu
	// variant displays those translations in-place without duplicating them.
	$html = preg_replace( '~<details\b[^>]*lang=["\']ur["\'][^>]*>.*?</details>~is', '', $html );
	$html = preg_replace_callback( '~<!--.*?-->|<(script|style)\b[^>]*>.*?</\1>|<(?:[^<>"\']++|"[^"]*"|\'[^\']*\')++>|[^<]+~is', static function ( $match ) use ( $origin ) {
		return stateart_ur_markup( $match[0], $origin );
	}, $html );
	return $html;
}
