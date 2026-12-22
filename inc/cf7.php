<?php
/**
 * Contact Form 7 link for the brief drawer.
 * The drawer keeps its own design; it posts to Contact Form 7, which sends the mail.
 * The theme creates a "Stateart brief" form in Contact > Contact Forms the first time.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The Contact Form 7 form id the drawer uses (0 = none). */
function stateart_cf7_id() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return 0;
	}
	$id = (int) get_option( 'stateart_cf7_form' );
	if ( $id && 'wpcf7_contact_form' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) {
		return $id;
	}
	return 0;
}

/** Create the "Stateart brief" form once. */
function stateart_cf7_create() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) || stateart_cf7_id() ) {
		return;
	}
	$to   = stateart_notify_email();
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$host = preg_replace( '/^www\./', '', (string) $host );
	$from = stateart_mod( 'email' );
	$form = WPCF7_ContactForm::get_template( array( 'title' => 'Stateart brief (used by the theme drawer)' ) );
	$form->set_properties(
		array(
			'form' => stateart_cf7_form_markup(),
			'mail' => array(
				'active'             => true,
				'subject'            => 'New project brief — [your-name]',
				'sender'             => 'Stateart website <' . ( false !== strpos( (string) $from, '@' . $host ) ? $from : 'wordpress@' . $host ) . '>',
				'recipient'          => $to,
				'body'               => stateart_email_cf7_body(),
				'additional_headers' => 'Reply-To: [your-email]',
				'attachments'        => '',
				'use_html'           => true,
				'exclude_blank'      => false,
			),
			'mail_2' => stateart_cf7_mail2( $host, $from ),
		)
	);
	$form->save();
	if ( $form->id() ) {
		update_option( 'stateart_cf7_form', (int) $form->id() );
		update_option( 'stateart_cf7_to', $to );
		update_option( 'stateart_cf7_tpl', STATEART_EMAIL_TPL );
	}
}

/** Where brief emails go: the private notify address, else the public one. */
function stateart_notify_email() {
	$to = trim( (string) stateart_mod( 'notify_email' ) );
	if ( ! is_email( $to ) ) {
		$to = stateart_mod( 'email' );
	}
	return is_email( $to ) ? $to : get_option( 'admin_email' );
}

/** When the notify address changes in Customize, update the Contact Form 7 recipient too. */
function stateart_cf7_sync_recipient() {
	$id = stateart_cf7_id();
	if ( ! $id ) {
		return;
	}
	$to = stateart_notify_email();
	if ( get_option( 'stateart_cf7_to' ) === $to && STATEART_EMAIL_TPL === get_option( 'stateart_cf7_tpl' ) ) {
		return;
	}
	$form = WPCF7_ContactForm::get_instance( $id );
	if ( $form ) {
		$mail              = $form->prop( 'mail' );
		$mail['recipient'] = $to;
		if ( STATEART_EMAIL_TPL !== get_option( 'stateart_cf7_tpl' ) ) {
			$mail['subject']  = 'New project brief — [your-name]';
			$mail['body']     = stateart_email_cf7_body();
			$mail['use_html'] = true;
		}
		$props = array( 'mail' => $mail );
		if ( STATEART_EMAIL_TPL !== get_option( 'stateart_cf7_tpl' ) ) {
			$host            = preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
			$props['mail_2'] = stateart_cf7_mail2( $host, stateart_mod( 'email' ) );
			$props['form']   = stateart_cf7_form_markup();
		}
		$form->set_properties( $props );
		$form->save();
		update_option( 'stateart_cf7_to', $to );
		update_option( 'stateart_cf7_tpl', STATEART_EMAIL_TPL );
	}
}
add_action( 'admin_init', 'stateart_cf7_sync_recipient', 20 );
add_action( 'admin_init', 'stateart_cf7_create' );
// Keep the form's recipient and template current without waiting for a wp-admin visit.
add_action( 'wp_loaded', 'stateart_cf7_sync_recipient' );

/* Save every brief that Contact Form 7 sends from the theme form in Briefs too. */
add_action(
	'wpcf7_mail_sent',
	function ( $form ) {
		if ( (int) $form->id() !== stateart_cf7_id() || ! class_exists( 'WPCF7_Submission' ) ) {
			return;
		}
		$sub = WPCF7_Submission::get_instance();
		if ( ! $sub ) {
			return;
		}
		$d        = $sub->get_posted_data();
		$name     = sanitize_text_field( (string) ( $d['your-name'] ?? '' ) );
		$email    = sanitize_email( (string) ( $d['your-email'] ?? '' ) );
		$services = sanitize_text_field( (string) ( $d['your-services'] ?? '' ) );
		$message  = sanitize_textarea_field( (string) ( $d['your-message'] ?? '' ) );
		if ( ! empty( $sub->uploaded_files()['gift-design'] ) ) {
			$message .= "\nDesign file attached to Stateart’s enquiry email.";
		}
		$phone    = sanitize_text_field( (string) ( $d['your-phone'] ?? '' ) );
		$city     = sanitize_text_field( (string) ( $d['your-city'] ?? '' ) );
		$services = $services ? $services : 'Not specified';
		$id       = wp_insert_post(
			array(
				'post_type'    => 'sa_brief',
				'post_status'  => 'private',
				'post_title'   => ( $name ? $name : $email ) . ' — ' . $services,
				'post_content' => "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nProject city: {$city}\nServices: {$services}\n\n{$message}",
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'sa_brief_email', $email );
			update_post_meta( $id, 'sa_brief_name', $name );
			update_post_meta( $id, 'sa_brief_services', $services );
			update_post_meta( $id, 'sa_brief_mailed', 'yes' );
			stateart_quote_notice( $id, stateart_quote_kind( $services ) );
			update_post_meta( $id, 'sa_brief_phone', $phone );
			update_post_meta( $id, 'sa_brief_city', $city );
			stateart_email_opt_in( $id, wp_unslash( $_POST['sa_email_updates'] ?? '' ) );
			stateart_wa_finish_quote( $id, wp_unslash( $_POST['sa_wa_ref'] ?? '' ), wp_unslash( $_POST['sa_wa_phone_ref'] ?? '' ) );
		}
	}
);

/** Contact Form 7 "Mail (2)": the confirmation the client receives. */
function stateart_cf7_mail2( $host, $from ) {
	$from = (string) $from;
	return array(
		'active'             => true,
		'subject'            => 'We have your brief — Stateart',
		'sender'             => 'Stateart Pakistan <' . ( false !== strpos( $from, '@' . $host ) ? $from : 'wordpress@' . $host ) . '>',
		'recipient'          => '[your-email]',
		'body'               => stateart_email_cf7_client_body(),
		'additional_headers' => is_email( $from ) ? 'Reply-To: ' . $from : '',
		'attachments'        => '',
		'use_html'           => true,
		'exclude_blank'      => false,
	);
}

/* CAPTCHA (Cloudflare Turnstile) for Contact Form 7 submissions from the drawer. */
add_filter(
	'wpcf7_spam',
	function ( $spam, $submission = null ) {
		if ( $spam || ! stateart_turnstile_secret() ) {
			return $spam;
		}
		$token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( ! stateart_turnstile_ok( $token ) ) {
			if ( $submission && method_exists( $submission, 'add_spam_log' ) ) {
				$submission->add_spam_log( array( 'agent' => 'stateart-turnstile', 'reason' => 'CAPTCHA failed' ) );
			}
			return true;
		}
		return false;
	},
	10,
	2
);

/** Fields of the CF7 form (must match the drawer's remapped names). */
function stateart_cf7_form_markup() {
	return "<label>Full name [text* your-name]</label>\n<label>E-mail [email* your-email]</label>\n<label>Phone [tel* your-phone]</label>\n<label>Project city [text your-city]</label>\n<label>Services [text your-services]</label>\n<label>Goal, budget and timeline [textarea* your-message]</label>\n[submit \"Send request\"]";
}
