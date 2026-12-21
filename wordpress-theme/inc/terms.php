<?php
/**
 * Terms of use page (/terms/).
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Create the page once. A later edit or deletion by the owner is respected. */
add_action(
	'init',
	function () {
		// add_option fails when the row exists, so two visitors arriving together cannot both run this.
		if ( get_option( 'stateart_terms_ver' ) || ! get_option( 'permalink_structure' ) || ! add_option( 'stateart_terms_ver', '1' ) ) {
			return;
		}
		stateart_ensure_page( 'terms', __( 'Terms of use', 'stateart' ), 0, 'page-terms.php' );
	},
	50
);

/** Address of the terms page, or '' when there is none. */
function stateart_terms_url() {
	return stateart_page_url( 'terms', '' );
}

/** Sections of the terms page: heading => paragraphs. */
function stateart_terms_sections() {
	return array(
		'About these terms'          => array(
			'This website is run by Stateart, a print, signage and advertising company in Lahore, Pakistan. By using the website you accept these terms. They cover the website only: each project is governed by the quote or agreement we make with you.',
		),
		'Information and prices'     => array(
			'We work to keep the website accurate, but services, materials and availability change. Guides and price information are general. They are not an offer.',
			'A price is confirmed only in a written quote for your project. Production starts after you approve the design, materials and quote.',
		),
		'Project images'             => array(
			'Some images show finished work and others are design concepts or AI mockups. Concepts and mockups are labelled. Real colours and finishes can differ from what your screen shows.',
		),
		'Copyright and trademarks'   => array(
			'Stateart or its licensors own the website design, text and images. Client names, logos and trademarks belong to their owners and appear only to describe our work.',
			'You may link to the website and quote short passages with credit. Please ask us before you reuse images, artwork or longer text.',
		),
		'Files and details you send' => array(
			'When you send a brief, we store your name, contact details and message and use them to reply and prepare your quote. Send only logos, photos and artwork you have the right to use.',
		),
		'Fair use'                   => array(
			'Do not try to break into the website, disrupt it, send spam through its forms or present yourself as someone else.',
		),
		'Links and liability'        => array(
			'We link to other websites, such as social networks, and are not responsible for their content. As far as the law allows, we are not liable for loss caused by relying on general information on this website or by the website being unavailable.',
		),
		'Law and changes'            => array(
			'The laws of Pakistan apply to these terms. We may update this page, and the date at the top shows the latest change.',
		),
	);
}
