<?php
/** Run via php tests/print-admin.php. All changes live in this process only. */
if ( PHP_SAPI !== 'cli' || defined( 'ABSPATH' ) ) exit;
require __DIR__ . '/print-pricing.php';
require_once dirname( __DIR__ ) . '/inc/print-admin.php';
class PrintRejected extends RuntimeException {}
class PrintRedirect extends RuntimeException {}
function wp_die( $message ) { throw new PrintRejected( $message ); }
function current_user_can( $cap ) { return 'manage_options' === $cap && $GLOBALS['admin']; }
function wp_create_nonce( $action ) { return 'fixture-' . sha1( $action ); }
function check_admin_referer( $action ) {
	if ( wp_create_nonce( $action ) !== ( $_POST['_wpnonce'] ?? '' ) ) wp_die( 'Invalid nonce' );
}
function admin_url( $path ) { return 'https://fixture.invalid/wp-admin/' . $path; }
function add_query_arg( $params, $url ) { return $url . '?' . http_build_query( $params ); }
function wp_safe_redirect( $url ) { throw new PrintRedirect( $url ); }
function esc_attr( $value ) { return htmlspecialchars( (string) $value, ENT_QUOTES ); }
function esc_html( $value ) { return esc_attr( $value ); }
function esc_url( $value ) { return esc_attr( $value ); }
function number_format_i18n( $value, $precision = 0 ) { return number_format( $value, $precision ); }
function selected( $item, $value = true, $echo = true ) {
	$result = (string) $item === (string) $value ? ' selected' : '';
	if ( $echo ) echo $result;
	return $result;
}

// Capture the same hidden fields a browser receives, including the revision.
function print_form( $operation, $key = '' ) {
	$_GET = array( 'product' => 'flyer', 'key' => $key );
	ob_start();
	stateart_print_admin_screen();
	$html = ob_get_clean();
	check_print( preg_match( '~<form [^>]*id="stateart-print-' . $operation . '".*?</form>~s', $html, $form ), "Missing $operation form" );
	preg_match_all( '~<input type="hidden" name="([^"]+)" value="([^"]*)"~', $form[0], $matches );
	$data = array_combine( $matches[1], $matches[2] );
	check_print( 'stateart_print_prices' === $data['action'] && $key === $data['key'], 'Form action or profile key' );
	return $data;
}
function submit_print_form( $post, $allow ) {
	global $actions, $options;
	$before = $options;
	$_POST  = $post;
	try {
		call_user_func( $actions[ 'admin_post_' . $post['action'] ][0] );
	} catch ( PrintRedirect $e ) {
		check_print( $allow && str_contains( $e->getMessage(), 'result=' . $post['operation'] ), 'Unexpected redirect on ' . $post['operation'] );
		return;
	} catch ( PrintRejected $e ) {
		check_print( ! $allow && $before === $options, $e->getMessage() );
		return;
	}
	throw new RuntimeException( 'Handler returned without confirmation' );
}

$options = array();
$admin = true;
$_SERVER['REQUEST_METHOD'] = 'POST';
$save = print_form( 'save' ) + array( 'costs' => $raw, 'spec' => $spec );
$admin = false;
submit_print_form( $save, false );
$admin = true;
submit_print_form( array_replace( $save, array( '_wpnonce' => 'expired' ) ), false );
$invalid = $save;
$invalid['costs']['discount500'] = '98';
submit_print_form( $invalid, false );
submit_print_form( $save, true );
print_off( $spec );
submit_print_form( $save, false ); // Out-of-date revision.
submit_print_form( print_form( 'save' ) + array( 'costs' => $raw, 'spec' => $spec ), false ); // Duplicate.
$publish = print_form( 'publish', $key );
submit_print_form( $publish, false );
submit_print_form( $publish + array( 'checked' => '1', 'costs' => array( 'paper' => 999 ) ), true );
check_print( $options[ $option ]['live'][ $key ] === $profile, 'Only saved draft may go live' );
$edit = print_form( 'save', $key ) + array( 'spec' => $spec, 'costs' => array_replace( $raw, array( 'paper' => '99' ) ) );
submit_print_form( $edit, true );
check_print( $options[ $option ]['live'][ $key ] === $profile, 'Saving edit changed published profile' );
$hide = print_form( 'hide', $key );
submit_print_form( $hide, false );
submit_print_form( $hide + array( 'checked' => '1' ), true );
print_off( $spec );
check_print( 99.0 == $options[ $option ]['draft'][ $key ]['costs']['paper'], 'Hiding removed saved edit' );
echo "Print admin passed ($checks checks including pricing)\n";
