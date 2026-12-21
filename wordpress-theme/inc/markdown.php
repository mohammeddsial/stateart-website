<?php
/**
 * Markdown for AI agents: a page asked for with "Accept: text/markdown" is sent as Markdown.
 * The home page uses the /llms.txt summary; other pages are converted from their own <main>.
 *
 * Page caches store one HTML copy per address and ignore the Accept header, so a small
 * .htaccess rule lets these requests past the LiteSpeed cache.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** True when an Accept header prefers Markdown to HTML. */
function stateart_accepts_markdown( $accept ) {
	$quality = array( 'text/markdown' => 0.0, 'text/html' => 0.0 );
	foreach ( explode( ',', strtolower( (string) $accept ) ) as $part ) {
		$bits = array_map( 'trim', explode( ';', $part ) );
		if ( ! isset( $quality[ $bits[0] ] ) ) {
			continue;
		}
		$q = 1.0;
		foreach ( array_slice( $bits, 1 ) as $param ) {
			if ( 0 === strpos( $param, 'q=' ) ) {
				$q = (float) substr( $param, 2 );
			}
		}
		$quality[ $bits[0] ] = $q;
	}
	return $quality['text/markdown'] > 0 && $quality['text/markdown'] >= $quality['text/html'];
}

add_action(
	'template_redirect',
	function () {
		if ( is_feed() || is_robots() || is_favicon() || get_query_var( 'sitemap' ) || get_query_var( 'sitemap-stylesheet' ) ) {
			return;
		}
		header( 'Vary: Accept', false );
		$accept = isset( $_SERVER['HTTP_ACCEPT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT'] ) ) : '';
		if ( ! stateart_accepts_markdown( $accept ) || ! class_exists( 'DOMDocument' ) ) {
			return;
		}
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		do_action( 'litespeed_control_set_nocache', 'markdown' );
		header( 'Content-Type: text/markdown; charset=utf-8' );
		header( 'Cache-Control: private, no-store' );
		header( 'X-LiteSpeed-Cache-Control: no-cache' );
		if ( is_front_page() ) {
			echo stateart_llms_txt(); // phpcs:ignore WordPress.Security.EscapeOutput
			exit;
		}
		ob_start( 'stateart_html_to_markdown' );
	},
	1
);

/** Markdown of a full HTML page: its address and the <main> content. */
function stateart_html_to_markdown( $html ) {
	if ( '' === trim( $html ) ) {
		return $html;
	}
	$doc  = new DOMDocument();
	$prev = libxml_use_internal_errors( true );
	$doc->loadHTML( '<?xml encoding="utf-8"?>' . $html );
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	$main = $doc->getElementsByTagName( 'main' )->item( 0 );
	if ( ! $main ) {
		$main = $doc->getElementsByTagName( 'body' )->item( 0 );
	}
	if ( ! $main ) {
		return '';
	}
	$source = '';
	foreach ( $doc->getElementsByTagName( 'link' ) as $link ) {
		if ( 'canonical' === $link->getAttribute( 'rel' ) ) {
			$source = 'Source: ' . $link->getAttribute( 'href' ) . "\n\n";
			break;
		}
	}
	$text = stateart_md_node( $main );
	$text = preg_replace( '/[ \t]*\n[ \t]*/', "\n", $text );
	$text = preg_replace( '/\n{3,}/', "\n\n", $text );
	$text = preg_replace( '/(\*\*[^*\n]+\*\*)(?=\p{L})/u', '$1 ', $text ); // Labels that CSS puts on their own line.
	$text = str_replace( ':: ', ': ', $text );
	return $source . trim( $text ) . "\n";
}

/** Markdown of the children of one element. */
function stateart_md_children( $node ) {
	$out = '';
	foreach ( $node->childNodes as $child ) {
		$out .= stateart_md_node( $child );
	}
	return $out;
}

/** Markdown of one node. */
function stateart_md_node( $node ) {
	if ( XML_TEXT_NODE === $node->nodeType ) {
		return preg_replace( '/\s+/u', ' ', $node->nodeValue );
	}
	if ( XML_ELEMENT_NODE !== $node->nodeType || 'true' === $node->getAttribute( 'aria-hidden' ) ) {
		return '';
	}
	$tag = strtolower( $node->nodeName );
	if ( in_array( $tag, array( 'script', 'style', 'noscript', 'template', 'svg', 'form', 'dialog', 'nav', 'button', 'input', 'video', 'audio', 'iframe' ), true ) ) {
		return '';
	}
	if ( 'br' === $tag ) {
		return "\n";
	}
	if ( 'img' === $tag ) {
		$alt = trim( $node->getAttribute( 'alt' ) );
		return $alt ? '![' . $alt . '](' . $node->getAttribute( 'src' ) . ')' : '';
	}
	if ( 'table' === $tag ) {
		return stateart_md_table( $node );
	}
	return stateart_md_element( $node, $tag, stateart_md_children( $node ) );
}

/** Markdown of one element, given the Markdown of what is inside it. */
function stateart_md_element( $node, $tag, $inner ) {
	$line = trim( preg_replace( '/\s+/u', ' ', $inner ) );
	if ( '' === $line ) {
		return '' === $inner ? '' : ' ';
	}
	if ( preg_match( '/^h([1-6])$/', $tag, $m ) ) {
		return "\n\n" . str_repeat( '#', (int) $m[1] ) . ' ' . $line . "\n\n";
	}
	switch ( $tag ) {
		case 'a':
			$href = $node->getAttribute( 'href' );
			return '' !== $href && '#' !== $href[0] ? '[' . $line . '](' . $href . ')' : $line;
		case 'strong':
		case 'b':
			return '**' . $line . '**';
		case 'em':
		case 'i':
			return '*' . $line . '*';
		case 'li':
		case 'dt':
			return "\n- " . $line;
		case 'dd':
			return ': ' . $line;
		case 'span':
		case 'small':
		case 'time':
		case 'sup':
		case 'sub':
		case 'code':
		case 'abbr':
			return $inner;
		case 'blockquote':
			return "\n\n> " . $line . "\n\n";
	}
	return "\n\n" . $inner . "\n\n";
}

/** Markdown of a table, with its first row as the header. */
function stateart_md_table( $table ) {
	$rows = array();
	foreach ( $table->getElementsByTagName( 'tr' ) as $tr ) {
		$cells = array();
		foreach ( $tr->childNodes as $cell ) {
			if ( in_array( strtolower( $cell->nodeName ), array( 'th', 'td' ), true ) ) {
				$cells[] = str_replace( '|', '\|', trim( preg_replace( '/\s+/u', ' ', stateart_md_children( $cell ) ) ) );
			}
		}
		if ( $cells ) {
			$rows[] = '| ' . implode( ' | ', $cells ) . ' |';
			if ( 1 === count( $rows ) ) {
				$rows[] = '|' . str_repeat( ' --- |', count( $cells ) );
			}
		}
	}
	return $rows ? "\n\n" . implode( "\n", $rows ) . "\n\n" : '';
}

/* ---------- LiteSpeed cache rule ---------- */

define( 'STATEART_HTACCESS_RULE', "# BEGIN Stateart markdown\n<IfModule LiteSpeed>\nRewriteEngine On\nRewriteCond %{HTTP_ACCEPT} text/markdown [NC]\nRewriteRule .* - [E=Cache-Control:no-cache]\n</IfModule>\n# END Stateart markdown\n" );

/**
 * .htaccess text with the rule on top: the WordPress rules below it end processing with [L].
 * Returns '' when the result would lose anything from the original.
 */
function stateart_htaccess_with_rule( $old ) {
	$rest = preg_replace( '/# BEGIN Stateart markdown.*?# END Stateart markdown\s*/s', '', $old );
	if ( ! is_string( $rest ) || '' === trim( $rest ) || ( false !== strpos( $old, '# END WordPress' ) && false === strpos( $rest, '# END WordPress' ) ) ) {
		return '';
	}
	return STATEART_HTACCESS_RULE . "\n" . ltrim( $rest );
}

/** Adds the rule to a file. The new text is swapped in whole, so no request sees half a file. */
function stateart_htaccess_install( $file ) {
	$old = is_file( $file ) && is_writable( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( false !== strpos( $old, STATEART_HTACCESS_RULE ) ) {
		return true;
	}
	$new = '' === $old ? '' : stateart_htaccess_with_rule( $old );
	if ( '' === $new ) {
		return false;
	}
	update_option( 'stateart_htaccess_backup', $old, false );
	$temp = $file . '.stateart-' . wp_generate_password( 8, false );
	if ( strlen( $new ) !== file_put_contents( $temp, $new ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
		@unlink( $temp ); // phpcs:ignore
		return false;
	}
	chmod( $temp, fileperms( $file ) & 0777 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! rename( $temp, $file ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
		unlink( $temp ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		return false;
	}
	return true;
}

/* Runs once per theme version, on LiteSpeed only. */
add_action(
	'init',
	function () {
		$server = isset( $_SERVER['SERVER_SOFTWARE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['SERVER_SOFTWARE'] ) ) : '';
		if ( get_option( 'stateart_htaccess_ver' ) === STATEART_VERSION || false === stripos( $server, 'litespeed' ) ) {
			return;
		}
		update_option( 'stateart_htaccess_ver', STATEART_VERSION );
		if ( ! stateart_htaccess_install( ABSPATH . '.htaccess' ) ) {
			error_log( 'Stateart: could not add the Markdown rule to .htaccess' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		}
	},
	98
);
