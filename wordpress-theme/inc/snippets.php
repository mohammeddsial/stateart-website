<?php
/** Search snippet helpers shared by the English and Urdu pages. */

/** Keep whole sentences where possible, otherwise cut at a word boundary. */
function stateart_snippet_cut( $text, $len = 158, $min = 90 ) {
	$text = trim( preg_replace( '/\s+/u', ' ', (string) $text ) );
	if ( mb_strlen( $text ) <= $len ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $len );
	// The next character shows whether the last full stop really ends a sentence.
	if ( preg_match( '/^(.*[.!?۔؟])(?=\s)/su', mb_substr( $text, 0, $len + 1 ), $whole ) && mb_strlen( $whole[1] ) >= $min ) {
		return $whole[1];
	}
	$cut = preg_replace( '/\s+\S*$/u', '', mb_substr( $cut, 0, $len - 1 ) );
	return preg_replace( '/[\s,;:\-،]+$/u', '', $cut ) . '…';
}

/** WordPress titles contain HTML codes such as &#8211;. Structured data needs the plain characters. */
function stateart_plain_title( $title ) {
	return html_entity_decode( (string) $title, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
}

/** True when most letters are Urdu. An English sentence may quote an Urdu word. */
function stateart_mostly_urdu( $text ) {
	return preg_match_all( '/\p{Arabic}/u', $text ) > preg_match_all( '/[a-z]/i', $text );
}

/** Urdu title and description for a case study, built like the English version. */
function stateart_ur_case_snippet( $html, $lead ) {
	if ( ! preg_match( '~<h1\b[^>]*>(?:\s*<span class="k">(.*?)</span>)?(.*?)</h1>~is', $html, $heading ) ) {
		return array( '', '' );
	}
	$plain = static function ( $value ) {
		$value = html_entity_decode( strip_tags( str_replace( '<br>', ' ', $value ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		// trim() works on bytes and would damage Urdu letters.
		return preg_replace( array( '/\s+/u', '/^[\s،۔]+|[\s،۔]+$/u' ), array( ' ', '' ), $value );
	};
	$client = $plain( $heading[1] );
	$rest   = $plain( $heading[2] );
	// The English description always starts with the client and the type of work.
	$label = '';
	if ( preg_match( '~<meta\s+name="description"\s+content="[^"]*?: ([^":]+?) by Stateart, Lahore\.~i', $html, $work ) ) {
		$english = html_entity_decode( $work[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		foreach ( array( $english, ucfirst( $english ) ) as $key ) {
			$urdu = stateart_ur_text( $key );
			if ( preg_match( '/\p{Arabic}/u', $urdu ) ) {
				$label = $urdu;
				break;
			}
		}
	}
	$title = $client && $rest ? $client . ': ' . $rest : $client . $rest;
	if ( $client && $label && mb_strlen( $title . ' | اسٹیٹ آرٹ' ) > 65 ) {
		$title = $client . ': ' . $label;
	}
	$intro = $label ? ( $client ? $client . ': ' : '' ) . $label . '، اسٹیٹ آرٹ لاہور۔ ' : '';
	return array( $title, stateart_snippet_cut( $intro . $lead, 160 ) );
}

/** Use the page's Urdu title and description in its structured data too. */
function stateart_ur_schema( $html, $swap, $name ) {
	return preg_replace_callback( '~(<script\b[^>]*application/ld\+json[^>]*>)(.*?)(</script>)~is', static function ( $m ) use ( $swap, $name ) {
		$data = json_decode( $m[2], true );
		if ( empty( $data['@graph'] ) || ! is_array( $data['@graph'] ) ) {
			return $m[0];
		}
		foreach ( $data['@graph'] as $i => $item ) {
			foreach ( array( 'name', 'headline', 'description' ) as $field ) {
				if ( isset( $item[ $field ] ) && is_string( $item[ $field ] ) && isset( $swap[ $item[ $field ] ] ) ) {
					$data['@graph'][ $i ][ $field ] = $swap[ $item[ $field ] ];
				}
			}
			if ( $name && 'CreativeWork' === ( $item['@type'] ?? '' ) && isset( $item['name'] ) ) {
				$data['@graph'][ $i ]['name'] = $name;
			}
		}
		return $m[1] . json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . $m[3];
	}, $html );
}
