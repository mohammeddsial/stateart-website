<?php
/** Exact-spec print estimates. The browser receives selling prices only. */
defined( 'ABSPATH' ) || exit;

function stateart_print_catalog() {
	static $catalog;
	if ( null === $catalog ) {
		// Read the same literal catalog used by the offline app. Never execute JS in PHP.
		$source = file_get_contents( __DIR__ . '/../assets/calculator/print-catalog.js' );
		$json = preg_replace( '/^window\.stateartPrintCatalog = |;\s*$/', '', $source );
		$catalog = json_decode( $json, true ) ?: array( 'products' => array(), 'fields' => array() );
	}
	return $catalog;
}

function stateart_print_key( $product, $spec ) {
	if ( ! is_string( $product ) || ! is_array( $spec ) ) return false;
	$fields = stateart_print_catalog()['products'][ $product ]['fields'] ?? null;
	if ( ! $fields || count( $fields ) !== count( $spec ) ) return false;
	foreach ( $fields as $name => $choices ) {
		if ( ! in_array( $spec[ $name ] ?? null, $choices, true ) ) return false;
	}
	ksort( $spec );
	return substr( hash( 'sha256', wp_json_encode( array( $product, $spec ) ) ), 0, 32 );
}

function stateart_print_cost_fields() {
	return array(
		'setup'        => array( 'Setup (PKR)', 'Once per design, excluding plates.', 10000000 ),
		'plates'       => array( 'Plates per design', 'Count all colours, forms and sides. Use zero for digital printing.', 10000 ),
		'plate'        => array( 'Per plate (PKR)', 'Price of one plate.', 100000 ),
		'paper'        => array( 'Paper per unit (PKR)', 'All sheets and covers for one finished unit, before waste.', 1000000 ),
		'press'        => array( 'Printing per unit (PKR)', 'Include all printed pages, colours and sides, before waste.', 1000000 ),
		'finish'       => array( 'Finishing per unit (PKR)', 'Include cutting, binding, lamination and any other finishing.', 1000000 ),
		'waste'        => array( 'Waste (%)', 'Applies to paper and printing only.', 100 ),
		'markup'       => array( 'Markup (%)', 'Added to the fixed and discounted variable costs. This is markup on cost, not margin on sales.', 1000 ),
		'discount500'  => array( '500–999 copies (%)', 'Variable cost reduction per design. Fixed charges stay the same.', 99.99 ),
		'discount1000' => array( '1,000–4,999 copies (%)', 'Total reduction from base variable cost. Discounts do not stack.', 99.99 ),
		'discount5000' => array( '5,000+ copies (%)', 'Total reduction from base variable cost. Check production costs at this volume.', 99.99 ),
	);
}

function stateart_print_clean_costs( $raw ) {
	if ( ! is_array( $raw ) ) return false;
	$clean = array();
	foreach ( stateart_print_cost_fields() as $name => $info ) {
		$value = $raw[ $name ] ?? null;
		if ( ! is_string( $value ) && ! is_int( $value ) && ! is_float( $value ) ) return false;
		$pattern = 'plates' === $name ? '/^\d{1,5}$/D' :
			( in_array( $name, array( 'waste','markup','discount500','discount1000','discount5000' ), true )
				? '/^\d{1,8}(?:\.\d{1,2})?$/D' : '/^\d{1,8}(?:\.\d{1,4})?$/D' );
		if ( ! preg_match( $pattern, (string) $value ) || (float) $value > $info[2] ) return false;
		$clean[ $name ] = 'plates' === $name ? (int) $value : (float) $value;
	}
	if ( $clean['paper'] + $clean['press'] <= 0 || $clean['discount500'] > $clean['discount1000']
		|| $clean['discount1000'] > $clean['discount5000'] ) return false;
	return $clean;
}

function stateart_print_count( $v ) {
	return ( is_int( $v ) || is_string( $v ) ) && preg_match( '/^[1-9]\d{0,6}$/D', (string) $v ) && (int) $v <= 1000000;
}

function stateart_print_calculate( $costs, $designs, $copies ) {
	if ( ! stateart_print_count( $designs ) || ! stateart_print_count( $copies ) ) return false;
	$designs = (int) $designs;
	$copies = (int) $copies;
	$quantity = $designs * $copies;
	$c = stateart_print_clean_costs( $costs );
	if ( $quantity > 1000000 || ! $c ) return false;

	// A new design requires its own make-ready and its own run length.
	$fixed = $c['setup'] + $c['plates'] * $c['plate'];
	$unit = ( $c['paper'] + $c['press'] ) * ( 1 + $c['waste'] / 100 ) + $c['finish'];
	$break = $copies >= 5000 ? 5000 : ( $copies >= 1000 ? 1000 : ( $copies >= 500 ? 500 : 0 ) );
	$discount = $break ? $c[ 'discount' . $break ] : 0;
	$total = round( ( $designs * $fixed + $quantity * $unit * ( 1 - $discount / 100 ) ) * ( 1 + $c['markup'] / 100 ), 2 );
	if ( $total <= 0 || $total > 99999999999.99 ) return false;
	return array( 'copies' => $copies, 'quantity' => $quantity, 'total' => $total, 'unit' => round( $total / $quantity, 8 ) );
}

function stateart_print_comparisons( $product, $copies ) {
	if ( in_array( $product, array( 'letterhead', 'notepad', 'bill-book' ), true ) ) {
		$choices = array( 10, 20, 50 );
	} elseif ( in_array( $product, array( 'diary', 'catalogue', 'booklet', 'calendar' ), true ) ) {
		$choices = array( 50, 100, 500 );
	} else {
		$choices = array( 500, 1000, 5000 );
	}
	return array_values( array_unique( array_merge( array( (int) $copies ), $choices ) ) );
}

function stateart_print_estimate( $product, $spec, $designs, $copies ) {
	$off = array( 'mode' => 'off', 'quotes' => array() );
	$key = stateart_print_key( $product, $spec );
	if ( ! $key || ! stateart_print_count( $designs ) || ! stateart_print_count( $copies ) ) return $off;
	$profile = get_option( 'stateart_print_profiles', array() )['live'][ $key ] ?? null;
	if ( ! is_array( $profile ) || stateart_print_key( $profile['product'] ?? null, $profile['spec'] ?? null ) !== $key ) return $off;
	$quotes = array();
	foreach ( stateart_print_comparisons( $product, $copies ) as $run ) {
		$row = stateart_print_calculate( $profile['costs'] ?? null, $designs, $run );
		if ( ! $row && ! $quotes ) return $off;
		if ( $row ) $quotes[] = $row;
	}
	return array( 'mode' => 'live', 'quotes' => $quotes );
}

add_action( 'rest_api_init', static function () {
	register_rest_route( 'stateart/v1', '/print-estimate', array(
		'methods' => 'GET',
		'permission_callback' => '__return_true',
		'callback' => static function ( $request ) {
			// LiteSpeed may otherwise replay a stale price or a different origin's headers.
			do_action( 'litespeed_control_set_nocache', 'print-estimate' );
			$json = $request->get_param( 'spec' );
			$spec = is_string( $json ) && strlen( $json ) <= 1500 ? json_decode( $json, true, 3 ) : null;
			$result = stateart_print_estimate( $request->get_param( 'product' ), $spec, $request->get_param( 'designs' ), $request->get_param( 'copies' ) );
			return new WP_REST_Response( $result, 200, array( 'Cache-Control' => 'private, no-store, max-age=0', 'X-LiteSpeed-Cache-Control' => 'no-cache' ) );
		},
	) );
} );

require_once __DIR__ . '/print-admin.php';
