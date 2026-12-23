<?php
/**
 * Brief form backend: saves every brief in the dashboard (Briefs) and emails it.
 * Free, no outside service. Formspree is used only if a Formspree ID is set.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
require_once __DIR__ . '/subscribers.php';

add_action(
	'init',
	function () {
		register_post_type(
			'sa_brief',
			array(
				'labels'          => array(
					'name'          => __( 'Briefs', 'stateart' ),
					'singular_name' => __( 'Brief', 'stateart' ),
					'all_items'     => __( 'All briefs', 'stateart' ),
					'edit_item'     => __( 'Brief', 'stateart' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 26,
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'stateart/v1',
			'/brief',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => 'stateart_brief_submit',
			)
		);
	}
);

/** Where the brief form posts. */
function stateart_brief_endpoint() {
	return rest_url( 'stateart/v1/brief' );
}

/**
 * Handle one brief.
 *
 * @param WP_REST_Request $req Request.
 */
function stateart_brief_submit( $req ) {
	if ( '' !== trim( (string) $req->get_param( '_gotcha' ) ) ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 ); // Bot: pretend success.
	}
	$name     = sanitize_text_field( (string) $req->get_param( 'name' ) );
	$email    = sanitize_email( (string) $req->get_param( 'email' ) );
	$message  = sanitize_textarea_field( (string) $req->get_param( 'message' ) );
	$services = sanitize_text_field( (string) $req->get_param( 'services' ) );
	$phone    = sanitize_text_field( (string) $req->get_param( 'phone' ) );
	$city     = sanitize_text_field( (string) $req->get_param( 'city' ) );
	if ( ! is_email( $email ) || mb_strlen( $name ) < 2 || mb_strlen( $message ) < 10 || strlen( preg_replace( '/\D/', '', $phone ) ) < 7 ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'Please add your name, a valid email, a phone number and a short message.' ), 400 );
	}
	if ( ! stateart_turnstile_ok( (string) $req->get_param( 'cf-turnstile-response' ) ) ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'captcha' ), 403 );
	}

	// At most 5 briefs per visitor every 10 minutes.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'sa_brief_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'Too many briefs. Please try again later.' ), 429 );
	}
	set_transient( $key, $n + 1, 10 * MINUTE_IN_SECONDS );

	$design = stateart_gift_attachment( $req->get_file_params(), $services );
	if ( is_wp_error( $design ) ) {
		return $design;
	}
	$services = $services ? $services : 'Not specified';
	$body     = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nProject city: {$city}\nServices: {$services}\n\n{$message}";
	$id       = wp_insert_post(
		array(
			'post_type'    => 'sa_brief',
			'post_status'  => 'private',
			'post_title'   => ( $name ? $name : $email ) . ' — ' . $services,
			'post_content' => $body,
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, 'sa_brief_email', $email );
		update_post_meta( $id, 'sa_brief_name', $name );
		update_post_meta( $id, 'sa_brief_services', $services );
		update_post_meta( $id, 'sa_brief_phone', $phone );
		update_post_meta( $id, 'sa_brief_city', $city );
		stateart_email_opt_in( $id, $req->get_body_params()['sa_email_updates'] ?? '' );
	}

	$to   = stateart_notify_email();
	$from = stateart_mod( 'email' );
	$host = preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$html = stateart_email_html(
		array(
			'name'     => esc_html( $name ? $name : $email ),
			'email'    => esc_html( $email ),
			'phone'    => esc_html( $phone ),
			'city'     => esc_html( $city ),
			'services' => array_map( 'esc_html', array_filter( array_map( 'trim', explode( ',', $services ) ) ) ),
			'message'  => nl2br( esc_html( $message ), false ),
			'reply'    => esc_attr( 'mailto:' . $email . '?subject=' . rawurlencode( 'Re: your project brief — Stateart' ) ),
			'admin'    => admin_url( 'edit.php?post_type=sa_brief' ),
		)
	);
	$headers = array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . ( $name ? $name . ' ' : '' ) . '<' . $email . '>' );
	if ( is_email( $from ) && false !== strpos( $from, '@' . $host ) ) {
		$headers[] = 'From: Stateart website <' . $from . '>';
	}
	$sent = wp_mail( $to, 'New project brief — ' . ( $name ? $name : $email ), $html, $headers, $design );
	if ( $design && ! $sent ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'Design file was not sent.' ), 500 );
	}
	// Confirmation for the client.
	$client_headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( is_email( $from ) ) {
		$client_headers[] = 'Reply-To: ' . $from;
		if ( false !== strpos( $from, '@' . $host ) ) {
			$client_headers[] = 'From: Stateart Pakistan <' . $from . '>';
		}
	}
	wp_mail(
		$email,
		'We have your brief — Stateart',
		stateart_email_client_html(
			array(
				'name'     => esc_html( $name ),
				'services' => esc_html( $services ),
				'message'  => nl2br( esc_html( $message ), false ),
			)
		),
		$client_headers
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, 'sa_brief_mailed', $sent ? 'yes' : 'no' );
		stateart_wa_finish_quote( $id, $req->get_param( 'sa_wa_ref' ), $req->get_param( 'sa_wa_phone_ref' ) );
	}
	if ( ! $id && ! $sent ) {
		return new WP_REST_Response( array( 'ok' => false ), 500 );
	}
	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

/* Columns in Briefs list. */
add_filter(
	'manage_sa_brief_posts_columns',
	function ( $c ) {
		return array(
			'cb'       => $c['cb'],
			'title'    => __( 'Brief', 'stateart' ),
			'sa_email' => __( 'Email', 'stateart' ),
			'sa_mail'  => __( 'Emailed', 'stateart' ),
			'date'     => $c['date'],
		);
	}
);
add_action(
	'manage_sa_brief_posts_custom_column',
	function ( $col, $id ) {
		if ( 'sa_email' === $col ) {
			$e = get_post_meta( $id, 'sa_brief_email', true );
			echo '<a href="mailto:' . esc_attr( $e ) . '">' . esc_html( $e ) . '</a>';
		} elseif ( 'sa_mail' === $col ) {
			echo 'yes' === get_post_meta( $id, 'sa_brief_mailed', true ) ? '✓' : esc_html__( 'not sent', 'stateart' );
		}
	},
	10,
	2
);

/** Use Cloudflare's public test pair only on our LocalWP installation. */
function stateart_turnstile_is_local() {
	return 'local' === wp_get_environment_type()
		&& 'stateart.local' === strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
}

add_filter(
	'theme_mod_sa_turnstile_site',
	static function ( $site_key ) {
		return stateart_turnstile_is_local() ? '1x00000000000000000000AA' : $site_key;
	}
);

/** Turnstile secret key (Customize > 14. Footer). */
function stateart_turnstile_secret() {
	if ( stateart_turnstile_is_local() ) {
		return '1x0000000000000000000000000000000AA';
	}
	return trim( (string) stateart_mod( 'turnstile_secret' ) );
}

/** Check a Turnstile token. Always true while no secret key is set. */
function stateart_turnstile_ok( $token ) {
	$secret = stateart_turnstile_secret();
	if ( ! $secret ) {
		return true;
	}
	$token = trim( (string) $token );
	if ( '' === $token || strlen( $token ) > 2048 ) {
		return false;
	}
	$res = wp_remote_post(
		'https://challenges.cloudflare.com/turnstile/v0/siteverify',
		array(
			'timeout' => 10,
			'body'    => array(
				'secret'   => $secret,
				'response' => $token,
				'remoteip' => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
			),
		)
	);
	if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		return false;
	}
	$body = json_decode( (string) wp_remote_retrieve_body( $res ), true );
	if ( empty( $body['success'] ) ) {
		return false;
	}
	// Cloudflare's test response uses a placeholder hostname and action.
	$test_result = ! empty( $body['metadata']['result_with_testing_key'] );
	if ( stateart_turnstile_is_local() ) {
		return $test_result;
	}
	if ( $test_result || ( isset( $body['action'] ) && 'brief' !== $body['action'] ) ) {
		return false;
	}
	return in_array( strtolower( (string) ( $body['hostname'] ?? '' ) ), stateart_turnstile_hosts(), true );
}

/** Hostnames allowed to send briefs (the site itself and the Vercel copy). */
function stateart_turnstile_hosts() {
	$host = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$bare = preg_replace( '/^www\./', '', $host );
	return array_values( array_unique( array( $host, $bare, 'www.' . $bare, 'stateart-website.vercel.app' ) ) );
}
