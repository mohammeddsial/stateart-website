<?php
/**
 * Isolated contract checks. Run with php tests/print-pricing.php from the theme.
 * No WordPress bootstrap, external requests or persistent option storage.
 */
if ( PHP_SAPI !== 'cli' || defined( 'ABSPATH' ) ) exit;
define( 'ABSPATH', __DIR__ . '/' );
error_reporting( E_ALL );
set_error_handler( static function ( $level, $message, $file, $line ) {
	throw new ErrorException( $message, 0, $level, $file, $line );
} );

$actions = $options = $routes = array();
$checks = 0;
function check_print( $condition, $message ) {
	global $checks;
	if ( ! $condition ) throw new RuntimeException( $message );
	++$checks;
}
function add_action( $hook, $callback ) { $GLOBALS['actions'][ $hook ][] = $callback; }
function do_action( $hook, $value ) { $GLOBALS['print_hooks'][ $hook ] = $value; }
function get_option( $name, $fallback = false ) { return $GLOBALS['options'][ $name ] ?? $fallback; }
function update_option( $name, $value ) { $GLOBALS['options'][ $name ] = $value; return true; }
function wp_json_encode( $value, $flags = 0 ) { return json_encode( $value, $flags ); }
function get_template_directory() { return dirname( __DIR__ ); }
function register_rest_route( $ns, $path, $route ) { $GLOBALS['routes'][ $ns . $path ] = $route; }
function wp_unslash( $value ) { return $value; }
function sanitize_key( $key ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $key ) ); }
function absint( $value ) { return abs( (int) $value ); }
function stateart_turnstile_is_local() { return false; }

require_once dirname( __DIR__ ) . '/inc/print-pricing.php';

$catalog = stateart_print_catalog();
check_print( isset( $catalog['products']['flyer'] ), 'Missing flyer' );
foreach ( $catalog['products'] as $product => $details ) {
	$first = array();
	foreach ( $details['fields'] as $name => $values ) {
		foreach ( $values as $value ) {
			check_print( ! empty( $catalog['fields'][ $name ]['options'][ $value ] ), "Missing label $product $name $value" );
		}
		$first[ $name ] = $values[0];
	}
	$id = stateart_print_key( $product, $first );
	check_print( preg_match( '/^[a-f0-9]{32}$/D', $id ), "Invalid key for $product" );
	check_print( stateart_print_key( $product, array_reverse( $first, true ) ) === $id, "Field order changed key $product" );
	check_print( false === stateart_print_key( $product, $first + array( 'extra' => 'invalid' ) ), "Extra field in $product" );
	foreach ( $first as $name => $value ) {
		$missing = $first;
		unset( $missing[ $name ] );
		check_print( false === stateart_print_key( $product, $missing ), "Accepted missing $name" );
		foreach ( array( 'unknown', array( $value ), null ) as $bad ) {
			check_print( false === stateart_print_key( $product, array_replace( $first, array( $name => $bad ) ) ), "Accepted invalid $name" );
		}
		if ( isset( $details['fields'][ $name ][1] ) ) {
			$other = array_replace( $first, array( $name => $details['fields'][ $name ][1] ) );
			$other_id = stateart_print_key( $product, $other );
			check_print( $other_id && $other_id !== $id, "Different $name should get separate price" );
		}
	}
}
$spec = array_map( static fn( $values ) => $values[0], $catalog['products']['flyer']['fields'] );
$key  = stateart_print_key( 'flyer', $spec );
check_print( false === stateart_print_key( 'unknown', $spec ), 'Unknown product' );

$raw = array(
	'setup' => '100', 'plates' => '2', 'plate' => '40', 'paper' => '4',
	'press' => '2', 'finish' => '1.40', 'waste' => '10', 'markup' => '25',
	'discount500' => '5', 'discount1000' => '10', 'discount5000' => '20',
);
$costs = stateart_print_clean_costs( $raw );
check_print( is_array( $costs ), 'Valid cost form' );
check_print( $costs === stateart_print_clean_costs( $costs ), 'Costs not safe to reload' );
foreach ( array(
	array( 'setup' => -1 ), array( 'plates' => 1.5 ), array( 'paper' => 0, 'press' => 0 ),
	array( 'waste' => 101 ), array( 'markup' => -1 ), array( 'discount500' => 11 ),
	array( 'discount1000' => 21 ), array( 'discount5000' => 100 ), array( 'press' => array( 1 ) ),
	array( 'finish' => 'bad' ),
) as $bad ) {
	check_print( false === stateart_print_clean_costs( array_replace( $raw, $bad ) ), 'Accepted ' . json_encode( $bad ) );
}

// Fixed Rs 180 per design; variable Rs 8 per piece before bulk discount.
// 25% markup applies to both. Tier eligibility depends on copies *per design*.
foreach ( array( 1 => 0, 499 => 0, 500 => 5, 999 => 5, 1000 => 10, 4999 => 10, 5000 => 20 ) as $copies => $discount ) {
	foreach ( array( 1, 3 ) as $designs ) {
		$row = stateart_print_calculate( $costs, $designs, $copies );
		$total = round( ( 180 + 8 * ( 1 - $discount / 100 ) * $copies ) * $designs * 1.25, 2 );
		check_print( $row['quantity'] === $copies * $designs && $row['copies'] === $copies, "Count $designs x $copies" );
		check_print( abs( $row['total'] - $total ) < .005, "Total $designs x $copies" );
		check_print( abs( $row['unit'] - round( $total / ( $copies * $designs ), 8 ) ) < .00000001, "Unit $designs x $copies" );
	}
}
foreach ( array( array( 0, 1 ), array( 1, 0 ), array( -1, 1 ), array( 2, 500001 ), array( 1, 1000001 ) ) as $args ) {
	check_print( false === stateart_print_calculate( $costs, ...$args ), 'Invalid quantity ' . json_encode( $args ) );
}
check_print( stateart_print_calculate( $costs, 2, 500000 )['quantity'] === 1000000, 'Maximum quantity' );

$profile = array( 'product' => 'flyer', 'spec' => $spec, 'costs' => $costs );
$option  = 'stateart_print_profiles';
$options[ $option ] = array( 'draft' => array( $key => $profile ) );
function print_off( $spec ) {
	$result = stateart_print_estimate( 'flyer', $spec, 1, 1000 );
	check_print( 'off' === $result['mode'] && array() === $result['quotes'], 'Unpublished rates leaked' );
}
print_off( $spec );
$options[ $option ]['live'][ $key ] = $profile;
$options[ $option ]['draft'][ $key ]['costs']['paper'] = 100;
$live = stateart_print_estimate( 'flyer', $spec, 1, 1000 );
check_print( 'live' === $live['mode'] && 1000 === $live['quotes'][0]['copies'], 'Requested row must come first' );
check_print( abs( $live['quotes'][0]['total'] - 9225 ) < .005, 'Editing draft changed published price' );
check_print( count( array_unique( array_column( $live['quotes'], 'copies' ) ) ) === count( $live['quotes'] ), 'Duplicate comparisons' );
check_print( ! preg_match( '/"(?:costs|paper|press|plate|setup|waste|markup|discount\d+)":/', json_encode( $live ) ), 'Costs leaked' );
print_off( array_replace( $spec, array( 'size' => $catalog['products']['flyer']['fields']['size'][1] ) ) );
unset( $options[ $option ]['live'][ $key ] );
print_off( $spec );
echo "Print pricing passed ($checks checks)\n";

// Exercise the registered public callback with raw HTTP-style values.
class PrintRequest {
	public function __construct( private array $query ) {}
	public function get_param( $key ) { return $this->query[ $key ] ?? null; }
}
class WP_REST_Response {
	public function __construct( public array $data, public int $status, public array $headers ) {}
}
require_once dirname( __DIR__ ) . '/inc/quotation-rates.php';
foreach ( $actions['rest_api_init'] as $install ) $install();
$rates_response = call_user_func( $routes['stateart/v1/quotation-rates']['callback'] );
check_print( array() === $rates_response->data['printProducts'], 'Draft print product leaked' );
$options['stateart_quote_prices'] = array( 'draft' => array( 'flex' => array( 'unit' => 'sq_ft', 'rate' => 901 ) ) );
check_print( 'off' === stateart_rate_data()['mode'] && ! (array) stateart_rate_data()['rates'], 'Draft service rates leaked' );
check_print( 901 === stateart_rate_data( true )['rates']['flex']['rate'], 'Admin preview must reflect the draft' );
$options['stateart_quote_prices']['live'] = array(
    'flex' => array( 'unit' => 'sq_ft', 'rate' => 72.35, 'internal' => 54 ),
    'smd' => array( 'unit' => 'sq_ft', 'rate' => 44 ),
    'unknown' => array( 'unit' => 'unit', 'rate' => 123 ),
    'printing' => array( 'unit' => 'unit', 'rate' => -3 ),
);
check_print( array( 'flex' => array( 'unit' => 'sq_ft', 'rate' => 72.35 ) ) === (array) stateart_rate_data()['rates'], 'Only valid customer fields can leave WordPress' );
$options['stateart_quote_prices']['live'] = stateart_rate_examples();
check_print( 26 === count( (array) stateart_rate_data()['rates'] ), 'All published units must pass validation' );
// Types: optional rows under a service, exported empty and never required.
$csv_rates = static function ( $lines ) {
	$file = fopen( 'php://temp', 'w+' );
	foreach ( $lines as $line ) fputcsv( $file, $line, ',', '"', '' );
	rewind( $file );
	return stateart_rate_parse_csv( $file );
};
$template = stateart_rate_csv( stateart_rate_examples() );
check_print( stateart_rate_examples() == $csv_rates( $template ), 'Template with empty types must import' );
$old = array_values( array_filter( $template, static fn( $row ) => ! str_contains( $row[0], ':' ) ) );
check_print( 27 === count( $old ) && 26 === count( $csv_rates( $old ) ), 'The original 26-row file must still import' );
$tree = $template;
foreach ( $tree as &$row ) if ( 'flex:star' === $row[0] ) $row[2] = '55';
unset( $row );
$parsed = $csv_rates( $tree );
check_print( 55.0 === $parsed['flex:star']['rate'] && ! isset( $parsed['flex:normal'] ), 'Only priced types are stored' );
check_print( 55.0 === array_column( stateart_rate_csv( $parsed ), 2, 0 )['flex:star'], 'Export keeps type rates' );
foreach ( array( array( 'flex:gold', 'sq_ft', '5' ), array( 'flex:star', 'sq_m', '5' ), array( 'flex:star', 'sq_ft', '-5' ), array( 'flex:star', 'sq_ft', '' ) ) as $bad_row ) {
	check_print( false === $csv_rates( array_merge( $template, array( $bad_row ) ) ), 'Reject unknown, repeated or invalid types' );
}
$empty_service = $template;
foreach ( $empty_service as &$row ) if ( 'flex' === $row[0] ) $row[2] = '';
unset( $row );
check_print( false === $csv_rates( $empty_service ), 'A service needs a general rate' );
$options['stateart_quote_prices'] = array( 'live' => $parsed );
check_print( 27 === count( (array) stateart_rate_data()['rates'] ), 'Published types reach the estimator' );
unset( $options['stateart_quote_prices'] );
check_print( 'quotation-rates' === $print_hooks['litespeed_control_set_nocache'] && 'no-cache' === $rates_response->headers['X-LiteSpeed-Cache-Control'], 'Skip server-side rate cache' );
$route = $routes['stateart/v1/print-estimate'];
check_print( 'GET' === $route['methods'] && '__return_true' === $route['permission_callback'], 'Read-only public route' );
$query = array( 'product' => 'flyer', 'spec' => json_encode( $spec ), 'designs' => '1', 'copies' => '1000' );
$read = static function ( $params ) use ( $route ) {
	$response = call_user_func( $route['callback'], new PrintRequest( $params ) );
	check_print( 'print-estimate' === $GLOBALS['print_hooks']['litespeed_control_set_nocache'] && 'no-cache' === $response->headers['X-LiteSpeed-Cache-Control'], 'Skip server-side estimate cache' );
	check_print( 200 === $response->status && str_contains( $response->headers['Cache-Control'], 'no-store' ), 'Do not cache prices' );
	return $response->data;
};
$off = array( 'mode' => 'off', 'quotes' => array() );
check_print( $off === $read( $query ), 'Draft exposed via REST' );
$options[ $option ]['live'][ $key ] = $profile;
check_print( $live === $read( $query ), 'Public totals do not match saved profile' );
check_print( array( 'flyer' ) === stateart_rate_data()['printProducts'], 'Print publication independent of service prices' );
check_print( ! str_contains( json_encode( stateart_rate_data() ), 'costs' ), 'Print costs must stay private' );
foreach ( array(
	array( 'spec' => '' ), array( 'spec' => $spec ), array( 'spec' => '{invalid}' ),
	array( 'spec' => str_repeat( ' ', 1501 ) . json_encode( $spec ) ),
	array( 'product' => array( 'flyer' ) ), array( 'designs' => '-1' ),
	array( 'copies' => '1.1' ), array( 'copies' => '0' ), array( 'copies' => '500001', 'designs' => '2' ),
) as $bad ) {
	check_print( $off === $read( array_replace( $query, $bad ) ), 'Unexpected quote on malformed request' );
}
$requested = $read( array_replace( $query, array( 'copies' => '275' ) ) );
check_print( array( 275, 500, 1000, 5000 ) === array_column( $requested['quotes'], 'copies' ), 'Quantity comparisons' );
$options[ $option ]['live'][ $key ]['spec']['size'] = 'mismatch';
check_print( $off === $read( $query ), 'Wrong product configuration returned a price' );
unset( $options[ $option ]['live'][ $key ] );
echo "Print REST passed ($checks checks including pricing)\n";
