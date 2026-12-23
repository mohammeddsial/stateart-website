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
		if ( defined( 'STATEART_URDU_PATH' ) && in_array( STATEART_URDU_PATH, array( '/about/', '/how-we-work/' ), true ) ) {
			$dict += json_decode( file_get_contents( __DIR__ . '/../assets/data/urdu-company.json' ), true ) ?: array();
		}
	}
	$key = stateart_ur_key( $text );
	if ( preg_match( '/^(\d{1,2}) ([A-Z][a-z]+) (\d{4})$/', $key, $date ) ) {
		$months = array( 'January' => 'جنوری', 'February' => 'فروری', 'March' => 'مارچ', 'April' => 'اپریل', 'May' => 'مئی', 'June' => 'جون', 'July' => 'جولائی', 'August' => 'اگست', 'September' => 'ستمبر', 'October' => 'اکتوبر', 'November' => 'نومبر', 'December' => 'دسمبر' );
		if ( isset( $months[ $date[2] ] ) ) {
			return $date[1] . ' ' . $months[ $date[2] ] . ' ' . $date[3];
		}
	}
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
			} elseif ( is_int( $k ) || in_array( $k, array( 'sector','location','s','d','title','desc','text','description','headline','name','alternateName','serviceType' ), true ) ) {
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
	return preg_replace_callback( '~(\s)(href|src|aria-label|placeholder|title|alt|data-cursor|content|data-thanks|data-unit|data-error)=(["\'])(.*?)\3~is', static function ( $m ) use ( $origin, $nav, $meta, $token ) {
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

/** Keep the animated title span, using the Urdu order for split headings. */
function stateart_ur_heading( $html, $path ) {
	$fixed = array(
		'/services/advertising-agency/' => array( 'لاہور میں', 'ایڈورٹائزنگ ایجنسی' ),
		'/about/'       => array( 'اسٹیٹ آرٹ', 'کا تعارف' ),
		'/contact/'     => array( 'اپنے منصوبے کے لیے', 'ہم سے رابطہ کریں' ),
		'/how-we-work/' => array( 'اسٹیٹ آرٹ', 'کا طریقۂ کار' ),
		'/blog/'        => array( 'سائن بورڈ اور پرنٹنگ', 'کے لیے رہنمائی' ),
	);
	return preg_replace_callback( '~(<h1\b[^>]*>)(<span class="k">)([^<]+)</span>\s*([^<]*)</h1>~u', static function ( $m ) use ( $path, $fixed ) {
		if ( isset( $fixed[ $path ] ) ) {
			list( $first, $rest ) = $fixed[ $path ];
		} elseif ( 0 === strpos( $path, '/services/' ) && preg_match( '/^(.*?)\s*(لاہور .+)$/u', trim( $m[4] ), $parts ) ) {
			$first = $parts[2];
			$rest  = trim( $m[3] . ' ' . $parts[1] );
		} else {
			return $m[0];
		}
		return $m[1] . $m[2] . $first . '</span> ' . $rest . '</h1>';
	}, $html, 1 );
}

/** Reuse the translated page title and lead in search and share previews. */
function stateart_ur_head( $html, $path ) {
	if ( ! preg_match( '~<h1\b[^>]*>(.*?)</h1>~is', $html, $heading ) ) {
		return $html;
	}
	$plain = static function ( $value ) {
		return trim( preg_replace( '/\s+/u', ' ', html_entity_decode( strip_tags( str_replace( '<br>', ' ', $value ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
	};
	$title = '/' === $path ? 'لاہور میں ایڈورٹائزنگ اور میڈیا ایجنسی' : $plain( $heading[1] );
	// On the home and About pages the first paragraph is a short section label.
	$agency_page = in_array( $path, array( '/', '/about/' ), true );
	// Campaign services have dedicated Urdu search copy in addition to the visible lead.
	$campaign = in_array( $path, array( '/services/billboard-advertising/', '/services/outdoor-advertising/', '/services/media-planning/' ), true )
		|| ( function_exists( 'stateart_topics' ) && 0 === strpos( $path, '/services/' )
			&& 'media-planning' === ( stateart_topics()[ basename( $path ) ]['parent'] ?? '' ) );
	if ( ( $agency_page || $campaign ) && preg_match( '~<title>([^<]*\p{Arabic}[^<]*)</title>~iu', $html, $translated ) ) {
		$title = $plain( $translated[1] );
	}
	if ( '/how-we-work/' === $path ) {
		$title = 'اسٹیٹ آرٹ اشتہاری مہم کیسے چلاتا ہے؟';
	}
	if ( false === strpos( $title, 'اسٹیٹ آرٹ' ) ) {
		$title .= ' | اسٹیٹ آرٹ';
	}
	$desc = $title;
	if ( ( $agency_page || $campaign ) && preg_match( '~<meta\s+name=["\']description["\']\s+content="([^"]*\p{Arabic}[^"]*)"~iu', $html, $lead ) ) {
		$desc = $plain( $lead[1] );
	} elseif ( $agency_page ) {
		$desc = 'اسٹیٹ آرٹ لاہور کی ایڈورٹائزنگ اور میڈیا ایجنسی ہے۔ ہماری ٹیم اشتہاری مہم کی منصوبہ بندی، ڈیزائن، پرنٹنگ اور تنصیب کا کام خود کرتی ہے۔';
	} elseif ( preg_match( '~<p\b[^>]*(?:class="[^"]*(?:cs-lead|jr-lead|page-lead)|data-t="intro)[^>]*>(.*?)</p>~is', $html, $lead ) ) {
		$desc = $plain( $lead[1] ) ?: $title;
	} elseif ( false !== strpos( $html, 'class="jr-body pad"' ) && preg_match( '~<meta\s+name=["\']description["\']\s+content="([^"]*\p{Arabic}[^"]*)"~iu', $html, $lead ) ) {
		// Use the translated post excerpt instead of the back link above the headline.
		$desc = $plain( $lead[1] ) ?: $title;
	} elseif ( preg_match( '~<main\b.*?<p\b[^>]*>(.{18,900}?)</p>~is', $html, $lead ) ) {
		$desc = $plain( $lead[1] ) ?: $title;
	}
	// Keep the translated service description in search and social previews.
	if ( function_exists( 'stateart_service_types' ) && 0 === strpos( $path, '/services/' ) ) {
		$group = stateart_service_types( basename( $path ) );
		if ( ! empty( $group['meta'] ) && false !== strpos( $html, stateart_ur_escape( stateart_ur_text( $group['meta'] ) ) ) ) {
			$desc = stateart_ur_text( $group['meta'] );
		}
	}
	$html = preg_replace_callback( '~<title>[^<]*</title>~i', static function () use ( $title ) {
		return '<title>' . stateart_ur_escape( $title ) . '</title>';
	}, $html, 1 );
	return preg_replace_callback( '~(<meta\s+(?:property|name)=["\']((?:og:|twitter:)?(?:description|title))["\']\s+content=)(["\'])(.*?)\3~is', static function ( $m ) use ( $title, $desc ) {
		return $m[1] . '"' . stateart_ur_escape( false === strpos( $m[2], 'description' ) ? $title : $desc ) . '"';
	}, $html );
}

/** Use the editable Urdu copy from these guides for the dedicated language URL.
 * The original figure stays in place, so changing its image updates both versions.
 */
function stateart_ur_guide_body( $html ) {
	if ( false === strpos( $html, 'data-guide-translation=' ) ) {
		return $html;
	}
	return preg_replace_callback( '~(<div class="jr-body pad">)(.*?)(</div>)~is', static function ( $section ) {
		if ( ! preg_match( '~<details\b[^>]*data-guide-translation="ur"[^>]*>.*?</summary>\s*<h3>.*?</h3>\s*(.*?)</details>~is', $section[2], $copy ) ) {
			return $section[0];
		}
		$body = str_replace( array( '<h4>', '</h4>' ), array( '<h2>', '</h2>' ), $copy[1] );
		if ( preg_match( '~<figure>\s*(<img\b[^>]*>)~i', $section[2], $figure ) ) {
			// The translation's second paragraph describes this same illustration.
			$body = preg_replace_callback( '~^(<p>.*?</p>)\s*<p>(.*?)</p>~is', static function ( $paragraphs ) use ( $figure ) {
				return $paragraphs[1] . "\n<figure>" . $figure[1] . '<figcaption>' . $paragraphs[2] . '</figcaption></figure>';
			}, $body, 1 );
		}
		return $section[1] . $body . $section[3];
	}, $html, 1 );
}


function stateart_render_urdu( $html, $path, $origin, $assets ) {
	$html = stateart_ur_guide_body( $html );
	if ( false !== strpos( $html, 'id="calcLocale"' ) ) {
		$css = stateart_ur_escape( $assets . '/css/urdu.css?v=' . filemtime( __DIR__ . '/../assets/css/urdu.css' ) );
		$font = stateart_ur_escape( $assets . '/fonts/noto-nastaliq-urdu-v1.woff2' );
		$html = str_replace( '</head>', '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . $font . '"><link rel="stylesheet" href="' . $css . '"></head>', $html );
		$html = str_replace( 'href="/urdu/estimator/" lang="ur" dir="rtl">اردو</a>', 'href="/estimator/" lang="en" dir="ltr">English</a>', $html );
	}
	// Existing English pages retain their expandable Urdu stories. The Urdu
	// variant displays those translations in-place without duplicating them.
	$html = preg_replace( '~<details\b[^>]*lang=["\']ur["\'][^>]*>.*?</details>~is', '', $html );
	$html = preg_replace_callback( '~<!--.*?-->|<(script|style)\b[^>]*>.*?</\1>|<(?:[^<>"\']++|"[^"]*"|\'[^\']*\')++>|[^<]+~is', static function ( $match ) use ( $origin ) {
		return stateart_ur_markup( $match[0], $origin );
	}, $html );
	return stateart_ur_head( stateart_ur_heading( $html, $path ), $path );
}
