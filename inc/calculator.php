<?php
/** Serve the standalone calculator with its own offline scope, without permalink changes. */
defined( 'ABSPATH' ) || exit;
add_action(
	'parse_request',
	static function ( $wp ) {
		if ( ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
			return;
		}
		$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
		$root = wp_parse_url( home_url( '/calculator/' ), PHP_URL_PATH );
		if ( $path === rtrim( $root, '/' ) ) {
			wp_safe_redirect( add_query_arg( wp_unslash( $_GET ), home_url( '/calculator/' ) ), 301 );
			exit;
		}
		if ( 0 !== strpos( (string) $path, $root ) ) {
			return;
		}
		$name = substr( $path, strlen( $root ) ) ?: 'index.html';
		$types = array(
			'index.html'                 => 'text/html; charset=UTF-8',
			'manifest.webmanifest'       => 'application/manifest+json',
			'sw.js'                      => 'application/javascript',
			'services.js'                => 'application/javascript',
			'stateart-wordmark-white.svg' => 'image/svg+xml',
			'icons/favicon.svg'          => 'image/svg+xml',
			'icons/apple-touch-icon.png' => 'image/png',
			'icons/icon-192.png'         => 'image/png',
			'icons/icon-512.png'         => 'image/png',
			'icons/maskable-512.png'     => 'image/png',
		);
		if ( ! isset( $types[ $name ] ) ) {
			return;
		}
		$file = get_template_directory() . '/assets/calculator/' . $name;
		if ( ! is_readable( $file ) ) {
			return;
		}
		status_header( 200 );
		header( 'Content-Type: ' . $types[ $name ] );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Cache-Control: no-cache' );
		if ( 'HEAD' !== $_SERVER['REQUEST_METHOD'] ) {
			readfile( $file );
		}
		exit;
	},
	-100
);


/** A service-specific shortcut in the hero tag list. */
function stateart_calculator_link( $tab = '' ) {
    $url = home_url( '/calculator/' );
    if ( $tab ) {
        $url = add_query_arg( 'tab', $tab, $url );
    }
    ?>
    <li style="padding:0;background:#ffe600;color:#101d43"><a style="display:block;padding:12px 18px;font-weight:600" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Smart calculator', 'stateart' ); ?> <span aria-hidden="true">↗</span></a></li>
    <?php
}

/** Use the existing brief form, including its validation, CAPTCHA and CF7 Mail (2). */
add_action( 'wp_footer', static function () {
 if ( is_page( array( 'contact', 'flex-printing', 'smd-screens' ) ) ) {
  $path = '/assets/js/calculator-quote.js';
  printf( '<script data-no-defer="1" data-no-optimize="1" src="%s"></script>', esc_url( get_template_directory_uri() . $path . '?v=' . filemtime( get_template_directory() . $path ) ) );
 }
}, 99 );

function stateart_quote_kind( $services ) {
 $first = trim( explode( ',', (string) $services )[0] );
 return array( 'Flex quote' => 'Flex', 'SMD quote' => 'SMD' )[ $first ] ?? '';
}

add_filter( 'wpcf7_mail_components', static function ( $parts, $form, $mail ) {
 if ( (int) $form->id() !== stateart_cf7_id() ) return $parts;
 $sub = WPCF7_Submission::get_instance();
 $kind = $sub ? stateart_quote_kind( $sub->get_posted_data( 'your-services' ) ) : '';
 if ( $kind ) {
  $parts['subject'] = 'mail_2' === $mail->name()
   ? "We received your $kind quote request | Stateart"
   : "New $kind quote request | Stateart";
 }
 return $parts;
}, 10, 3 );

/** Only fixed template names leave WordPress. No contact or project data. */
function stateart_quote_notice( $id, $kind ) {
 if ( ! $id || ! in_array( $kind, array( 'Flex', 'SMD' ), true ) ) return;
 if ( ! defined( 'STATEART_WA_PHONE_ID' ) || ! defined( 'STATEART_WA_TOKEN' ) || ! STATEART_WA_TOKEN || ! ctype_digit( (string) STATEART_WA_PHONE_ID ) ) {
  update_post_meta( $id, 'sa_quote_alert', 'not_configured' );
  return;
 }
 if ( ! add_post_meta( $id, 'sa_quote_alert', 'sending', true ) ) return;
 $response = wp_remote_post( 'https://graph.facebook.com/v27.0/' . STATEART_WA_PHONE_ID . '/messages', array(
  'timeout' => 5, 'redirection' => 0,
  'headers' => array( 'Content-Type' => 'application/json', 'Authorization' => 'Bearer ' . STATEART_WA_TOKEN ),
  'body' => wp_json_encode( array(
   'messaging_product' => 'whatsapp', 'to' => '923286132802', 'type' => 'template',
   'template' => array( 'name' => 'stateart_' . strtolower( $kind ) . '_quote', 'language' => array( 'code' => 'en_US' ) ),
  ) ),
 ) );
 $data = json_decode( wp_remote_retrieve_body( $response ), true );
 update_post_meta( $id, 'sa_quote_alert', ! empty( $data['messages'][0]['id'] ) ? 'accepted' : 'failed' );
}
