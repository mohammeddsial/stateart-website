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
			'form' => "<label>Full name [text* your-name]</label>\n<label>E-mail [email* your-email]</label>\n<label>Services [text your-services]</label>\n<label>Goal, budget and timeline [textarea* your-message]</label>\n[submit \"Send request\"]",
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
		$form->set_properties( array( 'mail' => $mail ) );
		$form->save();
		update_option( 'stateart_cf7_to', $to );
		update_option( 'stateart_cf7_tpl', STATEART_EMAIL_TPL );
	}
}
add_action( 'admin_init', 'stateart_cf7_sync_recipient', 20 );
add_action( 'admin_init', 'stateart_cf7_create' );
