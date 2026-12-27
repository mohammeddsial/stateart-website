<?php
/** Serve the standalone estimator with its own offline scope, without permalink changes. */
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/whatsapp.php';
require_once __DIR__ . '/quotation-rates.php';
require_once __DIR__ . '/print-pricing.php';
require_once __DIR__ . '/gift-design.php';
require_once __DIR__ . '/estimator-services.php';
add_action(
	'parse_request',
	static function ( $wp ) {
		if ( ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
			return;
		}
		$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
		if ( preg_match( '~^/(urdu/)?calculator(?:/index\.html|/)?$~D', (string) $path, $old ) ) {
			$target = home_url( empty( $old[1] ) ? '/estimator/' : '/urdu/estimator/' );
			wp_safe_redirect( add_query_arg( wp_unslash( $_GET ), $target ), 301 );
			exit;
		}
		if ( in_array( $path, array( '/calculator/sw.js', '/urdu/calculator/sw.js' ), true ) ) {
			header( 'Content-Type: application/javascript' );
			header( 'Cache-Control: no-store' );
			echo "self.addEventListener('install',()=>self.skipWaiting());self.addEventListener('activate',e=>e.waitUntil(self.registration.unregister()));";
			exit;
		}
		$urdu_root = 0 === strpos( (string) $path, '/urdu/estimator' );
		$base = $urdu_root ? '/urdu/estimator/' : '/estimator/';
		$root = wp_parse_url( home_url( $base ), PHP_URL_PATH );
		if ( $path === rtrim( $root, '/' ) ) {
			wp_safe_redirect( add_query_arg( wp_unslash( $_GET ), home_url( $base ) ), 301 );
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
			'app.js'                     => 'application/javascript',
			'app.css'                    => 'text/css; charset=UTF-8',
			'wordmark.svg'               => 'image/svg+xml',
			'print-catalog.js'           => 'application/javascript',
			'print-products.js'          => 'application/javascript',
			'print-products.css'         => 'text/css; charset=UTF-8',
			'tracking.js'                => 'application/javascript',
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
		$file = 'tracking.js' === $name
			? get_template_directory() . '/assets/js/lead-tracking.js'
			: get_template_directory() . '/assets/calculator/' . $name;
		if ( ! is_readable( $file ) ) {
			return;
		}
		status_header( 200 );
		header( 'Content-Type: ' . $types[ $name ] );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Cache-Control: no-cache' );
		if ( 'index.html' !== $name ) {
			if ( 'HEAD' !== $_SERVER['REQUEST_METHOD'] ) readfile( $file );
			exit;
		}
		$html = stateart_estimator_html( stateart_editor_calculator_html( file_get_contents( $file ) ) );
		if ( $urdu_root ) {
			if ( 'HEAD' !== $_SERVER['REQUEST_METHOD'] ) {
				echo stateart_render_urdu( $html, $base, home_url(), get_template_directory_uri() . '/assets' );
			}
			exit;
		}
		if ( 'index.html' === $name && 'sample' === ( $_GET['rates'] ?? '' ) && current_user_can( 'manage_options' ) ) {
			nocache_headers();
			header( 'X-Robots-Tag: noindex' );
			if ( 'HEAD' !== $_SERVER['REQUEST_METHOD'] ) {
				$demo = wp_json_encode( stateart_rate_data( true ), JSON_HEX_TAG | JSON_HEX_AMP );
				echo str_replace( '<head>', '<head><script>window.stateartSampleRates=' . $demo . ';</script>', stateart_estimator_html( stateart_editor_calculator_html( file_get_contents( $file ) ) ) );
			}
			exit;
		}
		if ( 'HEAD' !== $_SERVER['REQUEST_METHOD'] ) {
			echo $html;
		}
		exit;
	},
	-100
);


/** A service-specific shortcut in the hero tag list. */
function stateart_estimator_link( $tab = '' ) {
    $url = home_url( '/estimator/' );
    if ( $tab ) {
        $url = add_query_arg( 'tab', $tab, $url );
    }
    ?>
    <li style="padding:0;background:var(--yellow,#ffe600);color:var(--on-accent,var(--navy,#451638))"><a style="display:block;padding:12px 18px;font-weight:600" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Smart Estimator', 'stateart' ); ?> <span aria-hidden="true">↗</span></a></li>
    <?php
}

/** Use the existing brief form, including its validation, CAPTCHA and CF7 Mail (2). */
add_action( 'wp_footer', static function () {
 if ( is_page( array( 'contact', 'flex-printing', 'smd-screens' ) ) ) {
  if ( is_page( 'contact' ) ) echo stateart_estimator_data();
  $path = '/assets/js/estimator-quote.js';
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
 if ( ! stateart_wa_ready() || ! defined( 'STATEART_WA_TEAM_TO' ) || ! STATEART_WA_TEAM_TO ) {
  update_post_meta( $id, 'sa_quote_alert', 'not_configured' );
  return;
 }
 if ( ! add_post_meta( $id, 'sa_quote_alert', 'sending', true ) ) return;
 $accepted = stateart_wa_send( (string) STATEART_WA_TEAM_TO, array(
  'type' => 'template',
  'template' => array( 'name' => 'stateart_' . strtolower( $kind ) . '_quote', 'language' => array( 'code' => 'en_US' ) ),
 ) );
 update_post_meta( $id, 'sa_quote_alert', $accepted ? 'accepted' : 'failed' );
}
