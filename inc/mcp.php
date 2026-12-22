<?php
/**
 * Read-only tools for AI agents, offered in two ways:
 * - MCP server (Streamable HTTP, stateless): /wp-json/stateart/v1/mcp
 * - WebMCP in the visitor's browser: assets/js/webmcp.js registers the same tools on page load.
 * Every answer comes from content already public on the site. Nothing here writes or sends.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STATEART_MCP_PROTOCOLS', array( '2025-11-25', '2025-06-18', '2025-03-26' ) );
define( 'STATEART_MCP_QUERY_MAX', 200 );
define( 'STATEART_MCP_RESULTS', 10 );

/** Address of the MCP endpoint. */
function stateart_mcp_url() {
	return rest_url( 'stateart/v1/mcp' );
}

/**
 * Read only plain text overrides for the exact, published source page. A
 * repeated label is ambiguous here, so never apply it to an unrelated field.
 */
function stateart_agent_edits( $id ) {
	if ( ! $id || 'publish' !== get_post_status( $id ) || get_post_field( 'post_password', $id, 'raw' ) ) {
		return array();
	}
	$values = get_post_meta( $id, '_stateart_editor_values', true );
	if ( ! is_array( $values ) || ! $values ) {
		return array();
	}
	$edits = $seen = array();
	foreach ( (array) get_post_meta( $id, '_stateart_editor_fields', true ) as $field ) {
		if ( 'text' !== ( $field['type'] ?? '' ) ) {
			continue;
		}
		$original = $field['default'];
		if ( isset( $seen[ $original ] ) ) {
			unset( $edits[ $original ] );
		} elseif ( isset( $values[ $field['id'] ] ) ) {
			$edits[ $original ] = stateart_agent_text( $values[ $field['id'] ] );
		}
		$seen[ $original ] = true;
	}
	return $edits;
}

function stateart_agent_faq_rows( $rows, $edits ) {
	$out = array();
	foreach ( $rows as $qa ) {
		$q = $edits[ $qa[0] ] ?? $qa[0];
		$a = $edits[ $qa[1] ] ?? $qa[1];
		if ( '' !== trim( $q ) && '' !== trim( $a ) ) {
			$out[] = array( $q, $a );
		}
	}
	return $out;
}

/** Same published service URLs for the tool schema, MCP responses and /llms.txt. */
function stateart_agent_services( $with_edits = true ) {
	$services = stateart_services();
	$parent   = stateart_services_page();
	if ( ! $parent ) {
		return $services; // Legacy virtual routes with no Services page.
	}
	$pages = get_posts( array(
		'post_type'              => 'page',
		'post_parent'            => $parent->ID,
		'post_status'            => 'publish',
		'has_password'           => false,
		'numberposts'            => -1,
		'update_post_meta_cache' => $with_edits,
		'update_post_term_cache' => false,
	) );
	$ids = array_column( $pages, 'ID', 'post_name' );
	$services = array_intersect_key( $services, $ids );
	foreach ( array_intersect_key( stateart_topics(), $ids ) as $slug => $topic ) {
		$services[ $slug ] = array(
			'slug' => $slug,
			'name' => preg_replace( '/ in Lahore$/', '', $topic['title'] ),
			'desc' => $topic['lead'],
			'url'  => home_url( '/services/' . $slug . '/' ),
		);
	}
	if ( ! $with_edits ) {
		return $services;
	}
	foreach ( $services as $slug => $service ) {
		$edits = stateart_agent_edits( $ids[ $slug ] );
		if ( ! $edits ) {
			continue;
		}
		$service['name'] = $edits[ $service['name'] ] ?? $service['name'];
		$lead = $service['lead'] ?? $service['desc'];
		$service['desc'] = $edits[ $lead ] ?? $service['desc'];
		$service['faq'] = stateart_agent_faq_rows( $service['faq'] ?? array(), $edits );
		foreach ( $service['items'] ?? array() as $i => $item ) {
			$service['items'][ $i ] = $edits[ $item ] ?? $item;
		}
		$services[ $slug ] = $service;
	}
	return $services;
}

/** Tool definitions: name, title, description, inputSchema, annotations. */
function stateart_agent_tools() {
	$query = array(
		'type'        => 'string',
		'description' => 'Words to look for, for example "3D sign board" or "restaurant".',
		'maxLength'   => STATEART_MCP_QUERY_MAX,
	);
	$tools = array(
		array( 'list_services', 'List services', 'List every service Stateart offers in Lahore, Pakistan, with a short description and page address.', array(), array() ),
		array(
			'get_service',
			'Get one service',
			'Get what one Stateart service includes, with its questions and answers.',
			array( 'service' => array( 'type' => 'string', 'description' => 'Service to look up.', 'enum' => array_keys( stateart_agent_services( false ) ) ) ),
			array( 'service' ),
		),
		array( 'search_projects', 'Search projects', 'Search Stateart case studies by client, industry or type of work. Design concepts are labelled as concepts.', array( 'query' => $query ), array( 'query' ) ),
		array( 'search_faqs', 'Search FAQs', 'Search answers about printing, signage and advertising in Lahore: what affects prices, what to send for a quote, approvals and installation.', array( 'query' => $query ), array( 'query' ) ),
		array( 'get_contact', 'Get contact details', 'Get the Stateart address, phone, email, opening hours and how to request a quote.', array(), array() ),
	);
	return array_map(
		function ( $t ) {
			$schema = array( 'type' => 'object', 'properties' => (object) $t[3], 'additionalProperties' => false );
			if ( $t[4] ) {
				$schema['required'] = $t[4];
			}
			return array(
				'name'        => $t[0],
				'title'       => $t[1],
				'description' => $t[2],
				'inputSchema' => $schema,
				'annotations' => array( 'readOnlyHint' => true, 'openWorldHint' => false ),
			);
		},
		$tools
	);
}

/** Plain one-line text. */
function stateart_agent_text( $text ) {
	return trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' ) ) );
}

/** Items whose text contains every word of the query, at most STATEART_MCP_RESULTS. */
function stateart_agent_search( $query, $items, $text_of ) {
	$words = preg_split( '/[^\p{L}\p{N}]+/u', mb_strtolower( $query ), -1, PREG_SPLIT_NO_EMPTY );
	if ( ! $words ) {
		return array();
	}
	$hits = array_filter(
		$items,
		function ( $item ) use ( $words, $text_of ) {
			$text = mb_strtolower( $text_of( $item ) );
			foreach ( $words as $word ) {
				if ( false === mb_strpos( $text, $word ) ) {
					return false;
				}
			}
			return true;
		}
	);
	return array_slice( array_values( $hits ), 0, STATEART_MCP_RESULTS );
}

/** Markdown for "get_service". */
function stateart_agent_service( $s ) {
	$out = '# ' . $s['name'] . "\n\n" . stateart_agent_text( $s['desc'] ) . "\n\nPage: " . $s['url'] . "\n";
	if ( ! empty( $s['items'] ) ) {
		$out .= "\n## Includes\n\n- " . implode( "\n- ", array_map( 'stateart_agent_text', $s['items'] ) ) . "\n";
	}
	$questions = '';
	foreach ( (array) ( $s['faq'] ?? array() ) as $qa ) {
		if ( ! empty( $qa[0] ) && ! empty( $qa[1] ) ) {
			$questions .= "\n### " . stateart_agent_text( $qa[0] ) . "\n" . stateart_agent_text( $qa[1] ) . "\n";
		}
	}
	return $questions ? $out . "\n## Questions\n" . $questions : $out;
}

/** Markdown for "search_projects". */
function stateart_agent_projects( $query ) {
	$hits  = stateart_agent_search(
		$query,
		stateart_cases(),
		function ( $c ) {
			return stateart_agent_text( implode( ' ', array( $c['name'], $c['label'], $c['kind'], $c['headline'], $c['lead'] ?? '', $c['intro'] ?? '', implode( ' ', (array) $c['tags'] ) ) ) );
		}
	);
	$lines = array_map(
		function ( $c ) {
			$kind = stateart_agent_text( $c['kind'] ? $c['kind'] : $c['label'] );
			return '- [' . stateart_agent_text( $c['name'] ) . '](' . $c['url'] . ')' . ( $kind ? ' (' . $kind . ')' : '' ) . ': ' . stateart_agent_text( $c['headline'] );
		},
		$hits
	);
	return $lines ? implode( "\n", $lines ) : 'No matching projects. All case studies: ' . stateart_cases_url();
}

/** Markdown for "search_faqs". */
function stateart_agent_faqs( $query ) {
	$all = array();
	$directory = stateart_page( 'faq' );
	if ( $directory && ! $directory->post_password ) {
		$edits = stateart_agent_edits( $directory->ID );
		$url = get_permalink( $directory );
		foreach ( stateart_faq_groups() as $slug => $group ) {
			foreach ( stateart_agent_faq_rows( $group['faq'], $edits ) as $qa ) {
				$all[] = array( $group['name'], stateart_agent_text( $qa[0] ), stateart_agent_text( $qa[1] ), $url . '#faq-' . $slug );
			}
		}
	}
	foreach ( stateart_areas() as $slug => $area ) {
		$page = stateart_page( 'areas/' . $slug );
		if ( ! $page || $page->post_password ) {
			continue;
		}
		$url = get_permalink( $page );
		foreach ( stateart_agent_faq_rows( $area['faq'], stateart_agent_edits( $page->ID ) ) as $qa ) {
			$all[] = array( $area['name'], stateart_agent_text( $qa[0] ), stateart_agent_text( $qa[1] ), $url );
		}
	}
	$hits  = stateart_agent_search(
		$query,
		$all,
		function ( $qa ) {
			return $qa[0] . ' ' . $qa[1] . ' ' . $qa[2];
		}
	);
	$parts = array_map(
		function ( $qa ) {
			return '### ' . $qa[1] . "\n" . $qa[2] . "\n\nSource: " . $qa[3];
		},
		$hits
	);
	return $parts ? implode( "\n\n", $parts ) : 'No matching questions. All FAQs: ' . ( stateart_faq_url() ? stateart_faq_url() : home_url( '/' ) );
}

/** Markdown for "get_contact". */
function stateart_agent_contact() {
	$rows = array(
		'Office'        => implode( ', ', stateart_lines( stateart_mod( 'office' ) ) ),
		'Phone'         => stateart_mod( 'seo_phone' ),
		'Email'         => stateart_mod( 'email' ),
		'Opening hours' => stateart_mod( 'seo_hours' ),
		'Contact page'  => stateart_page_url( 'contact', home_url( '/#contact' ) ),
	);
	$out  = '';
	foreach ( $rows as $label => $value ) {
		if ( trim( (string) $value ) ) {
			$out .= '- ' . $label . ': ' . stateart_agent_text( $value ) . "\n";
		}
	}
	return $out . "\nTo request a quote, send the size or quantity, project city, budget and deadline using the form on the contact page.";
}

/**
 * Runs one tool.
 *
 * @return array|null array( text, is error ), or null when there is no such tool.
 */
function stateart_agent_call( $name, $args ) {
	switch ( $name ) {
		case 'list_services':
			$lines = array_map(
				function ( $s ) {
					return '- [' . $s['name'] . '](' . $s['url'] . ') (' . $s['slug'] . '): ' . stateart_agent_text( $s['desc'] );
				},
				stateart_agent_services()
			);
			return array( implode( "\n", $lines ), false );
		case 'get_service':
			$services = stateart_agent_services();
			$slug     = isset( $args['service'] ) && is_string( $args['service'] ) ? $args['service'] : '';
			return isset( $services[ $slug ] )
				? array( stateart_agent_service( $services[ $slug ] ), false )
				: array( 'Unknown service. Use one of: ' . implode( ', ', array_keys( $services ) ), true );
		case 'search_projects':
		case 'search_faqs':
			$query = isset( $args['query'] ) && is_string( $args['query'] ) ? trim( $args['query'] ) : '';
			if ( '' === $query || mb_strlen( $query ) > STATEART_MCP_QUERY_MAX ) {
				return array( 'Give a "query" of 1 to ' . STATEART_MCP_QUERY_MAX . ' characters.', true );
			}
			return array( 'search_faqs' === $name ? stateart_agent_faqs( $query ) : stateart_agent_projects( $query ), false );
		case 'get_contact':
			return array( stateart_agent_contact(), false );
	}
	return null;
}

/* ---------- MCP server ---------- */

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'stateart/v1',
			'/mcp',
			array(
				array(
					'methods'             => 'POST',
					'permission_callback' => '__return_true', // Public, read-only content.
					'callback'            => 'stateart_mcp_handle',
				),
				array(
					'methods'             => 'GET, DELETE', // No server-sent stream and no sessions.
					'permission_callback' => '__return_true',
					'callback'            => function () {
						$res = new WP_REST_Response( stateart_mcp_error( null, -32000, 'Method not allowed. Send JSON-RPC with POST.' ), 405 );
						$res->header( 'Allow', 'POST' );
						return $res;
					},
				),
			)
		);
	}
);

add_filter(
	'rest_allowed_cors_headers',
	function ( $headers ) {
		return array_merge( $headers, array( 'Mcp-Protocol-Version', 'Mcp-Session-Id' ) );
	}
);

/** JSON-RPC error envelope. */
function stateart_mcp_error( $id, $code, $message ) {
	return array( 'jsonrpc' => '2.0', 'id' => $id, 'error' => array( 'code' => $code, 'message' => $message ) );
}

/** Name, title and version of this server. */
function stateart_mcp_info() {
	return array( 'name' => 'stateart', 'title' => 'Stateart', 'version' => STATEART_VERSION );
}

/**
 * Answers one JSON-RPC message.
 *
 * @param WP_REST_Request $req Request.
 */
function stateart_mcp_handle( $req ) {
	$msg = $req->get_json_params();
	if ( ! is_array( $msg ) || '2.0' !== ( $msg['jsonrpc'] ?? '' ) || ! is_string( $msg['method'] ?? null ) ) {
		return new WP_REST_Response( stateart_mcp_error( null, -32600, 'Invalid request: send one JSON-RPC 2.0 message as application/json.' ), 400 );
	}
	if ( ! array_key_exists( 'id', $msg ) ) {
		return new WP_REST_Response( null, 202 ); // Notification: nothing to answer.
	}
	$id = $msg['id'];
	if ( ! is_string( $id ) && ! is_int( $id ) ) {
		return new WP_REST_Response( stateart_mcp_error( null, -32600, 'Invalid request id.' ), 400 );
	}
	$params = is_array( $msg['params'] ?? null ) ? $msg['params'] : array();
	switch ( $msg['method'] ) {
		case 'initialize':
			$asked  = $params['protocolVersion'] ?? '';
			$result = array(
				'protocolVersion' => in_array( $asked, STATEART_MCP_PROTOCOLS, true ) ? $asked : STATEART_MCP_PROTOCOLS[0],
				'capabilities'    => array( 'tools' => array( 'listChanged' => false ) ),
				'serverInfo'      => stateart_mcp_info(),
				'instructions'    => 'Read-only information about Stateart, a print, signage and advertising company in Lahore, Pakistan.',
			);
			break;
		case 'ping':
			$result = (object) array();
			break;
		case 'tools/list':
			$result = array( 'tools' => stateart_agent_tools() );
			break;
		case 'tools/call':
			$name = is_string( $params['name'] ?? null ) ? $params['name'] : '';
			$out  = stateart_agent_call( $name, is_array( $params['arguments'] ?? null ) ? $params['arguments'] : array() );
			if ( null === $out ) {
				return new WP_REST_Response( stateart_mcp_error( $id, -32602, 'Unknown tool.' ), 200 );
			}
			$result = array( 'content' => array( array( 'type' => 'text', 'text' => $out[0] ) ), 'isError' => $out[1] );
			break;
		default:
			return new WP_REST_Response( stateart_mcp_error( $id, -32601, 'Method not found.' ), 200 );
	}
	return new WP_REST_Response( array( 'jsonrpc' => '2.0', 'id' => $id, 'result' => $result ), 200 );
}

/** The server card published at /.well-known/mcp/server-card.json (SEP-1649). */
function stateart_mcp_card() {
	$info = stateart_mcp_info();
	return array(
		'$schema'          => 'https://static.modelcontextprotocol.io/schemas/mcp-server-card/v1.json',
		'name'             => $info['name'],
		'title'            => $info['title'],
		'version'          => $info['version'],
		'description'      => 'Read-only information about Stateart, a print, signage and advertising company in Lahore, Pakistan: services, case studies, FAQs and contact details.',
		'protocolVersion'  => STATEART_MCP_PROTOCOLS[0],
		'serverInfo'       => $info,
		'iconUrl'          => stateart_asset( 'img/stateart-site-icon-512.png' ),
		'documentationUrl' => home_url( '/llms.txt' ),
		'endpoint'         => stateart_mcp_url(),
		'transport'        => array( 'type' => 'streamable-http', 'endpoint' => stateart_mcp_url() ),
		'authentication'   => array( 'required' => false, 'schemes' => array() ),
		'capabilities'     => array( 'tools' => array( 'listChanged' => false ) ),
		'tools'            => stateart_agent_tools(),
	);
}

add_action(
	'init',
	function () {
		$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		if ( rtrim( $base, '/' ) . '/.well-known/mcp/server-card.json' !== $path ) {
			return;
		}
		status_header( 200 );
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Access-Control-Allow-Origin: *' );
		header( 'Cache-Control: public, max-age=3600' );
		echo wp_json_encode( stateart_mcp_card(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	},
	20
);

/* ---------- WebMCP ---------- */

/* Tool list for webmcp.js. It is data, so page-speed plugins leave it alone. */
add_action(
	'wp_head',
	function () {
		$data = array( 'endpoint' => stateart_mcp_url(), 'tools' => stateart_agent_tools() );
		echo '<script type="application/json" id="stateart-agent-tools">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	},
	4
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$js = '/assets/js/webmcp.js';
		wp_enqueue_script( 'stateart-webmcp', get_template_directory_uri() . $js, array(), filemtime( get_template_directory() . $js ), array( 'strategy' => 'defer', 'in_footer' => false ) );
	}
);

/* Agents look for tools on page load, so LiteSpeed must not hold this script back until a click. */
add_filter(
	'script_loader_tag',
	function ( $tag, $handle ) {
		return 'stateart-webmcp' === $handle && false === strpos( $tag, 'data-no-defer' ) ? str_replace( '<script ', '<script data-no-defer="1" data-no-optimize="1" ', $tag ) : $tag;
	},
	30,
	2
);
