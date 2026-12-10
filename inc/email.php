<?php
/**
 * Branded HTML email for brief form notifications.
 * Used by Contact Form 7 (with its [mail-tags]) and by the theme's own sender.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bump when the template changes so the Contact Form 7 form is updated. */
define( 'STATEART_EMAIL_TPL', '1' );

/**
 * Build the email. Values must already be safe HTML (escaped, or CF7 mail-tags).
 *
 * @param array $v name, email, services (array of chip labels or one string), message, reply (mailto href), admin (optional URL).
 */
function stateart_email_html( $v ) {
	$logo   = esc_url( get_template_directory_uri() . '/assets/img/email-logo.png' );
	$site   = esc_url( home_url( '/' ) );
	$host   = esc_html( preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) );
	$navy   = '#1a2a5e';
	$ink    = '#0f1a36';
	$font   = "font-family:'Jost','Helvetica Neue',Arial,sans-serif;";
	$chips  = is_array( $v['services'] ) ? '' : '<span style="font-size:16px;color:' . $ink . ';' . $font . '">' . $v['services'] . '</span>';
	foreach ( is_array( $v['services'] ) ? $v['services'] : array() as $s ) {
		$chips .= '<span style="display:inline-block;margin:0 6px 6px 0;padding:6px 14px;border:1px solid ' . $navy . ';border-radius:30px;font-size:13px;color:' . $navy . ';' . $font . '">' . $s . '</span>';
	}
	$row = function ( $label, $value ) use ( $font, $ink ) {
		return '<tr><td style="padding:14px 0;border-bottom:1px solid #e6e8ef;width:110px;vertical-align:top;font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:#8a90a6;' . $font . '">' . $label . '</td><td style="padding:14px 0;border-bottom:1px solid #e6e8ef;font-size:16px;color:' . $ink . ';' . $font . '">' . $value . '</td></tr>';
	};
	$admin = ! empty( $v['admin'] ) ? ' &nbsp;·&nbsp; <a href="' . esc_url( $v['admin'] ) . '" style="color:#8a90a6">All briefs</a>' : '';

	return '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>New project brief</title></head>'
	. '<body style="margin:0;padding:0;background:#eef0f5">'
	. '<div style="display:none;max-height:0;overflow:hidden">New brief from ' . $v['name'] . '</div>'
	. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef0f5"><tr><td align="center" style="padding:32px 12px">'
	. '<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff">'
	// Header.
	. '<tr><td style="background:' . $navy . ';padding:36px 40px 30px" align="left"><a href="' . $site . '"><img src="' . $logo . '" width="200" alt="STATEART · Print · Signage · Advertising" style="display:block;width:200px;height:auto;border:0;color:#ffffff;' . $font . 'font-size:22px;letter-spacing:.3em"></a></td></tr>'
	. '<tr><td style="font-size:0;line-height:0;height:5px"><table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td width="33.3%" height="5" style="background:#00aeef"></td><td width="33.3%" height="5" style="background:#ec008c"></td><td width="33.4%" height="5" style="background:#ffe600"></td></tr></table></td></tr>'
	// Title.
	. '<tr><td style="padding:40px 40px 8px;' . $font . '"><p style="margin:0 0 6px;font-size:12px;letter-spacing:.18em;text-transform:uppercase;color:#00aeef">New project brief</p>'
	. '<h1 style="margin:0;font-size:30px;line-height:1.2;font-weight:300;color:' . $ink . ';' . $font . '">' . $v['name'] . ' wants to work with Stateart</h1></td></tr>'
	// Details.
	. '<tr><td style="padding:24px 40px 0"><table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
	. $row( 'Name', $v['name'] )
	. $row( 'Email', '<a href="' . $v['reply'] . '" style="color:' . $navy . '">' . $v['email'] . '</a>' )
	. $row( 'Services', $chips )
	. '</table></td></tr>'
	// Message.
	. '<tr><td style="padding:28px 40px 0;' . $font . '"><p style="margin:0 0 10px;font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:#8a90a6">Goal, budget and timeline</p>'
	. '<div style="background:#f6f7fa;border-left:3px solid #ec008c;padding:18px 20px;font-size:16px;line-height:1.6;color:' . $ink . ';' . $font . '">' . $v['message'] . '</div></td></tr>'
	// Button.
	. '<tr><td style="padding:32px 40px 40px"><a href="' . $v['reply'] . '" style="display:inline-block;background:' . $navy . ';color:#ffffff;text-decoration:none;padding:15px 28px;font-size:15px;' . $font . '">Reply to ' . $v['name'] . ' &rarr;</a></td></tr>'
	// Footer.
	. '<tr><td style="background:' . $ink . ';padding:22px 40px;font-size:12px;line-height:1.6;color:#8a90a6;' . $font . '">Sent from the brief form on <a href="' . $site . '" style="color:#ffffff">' . $host . '</a>' . $admin . '<br>Stateart Pakistan &nbsp;·&nbsp; Print · Signage · Advertising</td></tr>'
	. '</table></td></tr></table></body></html>';
}

/** Same email with Contact Form 7 mail-tags (CF7 escapes the values). */
function stateart_email_cf7_body() {
	return stateart_email_html(
		array(
			'name'     => '[your-name]',
			'email'    => '[your-email]',
			'services' => '[your-services]',
			'message'  => '[your-message]',
			'reply'    => 'mailto:[your-email]',
		)
	);
}
