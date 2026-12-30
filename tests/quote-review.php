<?php
// CLI only. Synthetic data, no WordPress writes.
if ( PHP_SAPI !== 'cli' || defined( 'ABSPATH' ) ) exit;
ob_start();
require __DIR__ . '/print-pricing.php';
ob_end_clean();
function sanitize_text_field( $s ) { return trim( strip_tags( $s ) ); }
function sanitize_title( $s ) { return str_replace( ' ', '-', strtolower( $s ) ); }
function wp_die( $message ) { throw new RuntimeException( $message ); }

foreach ( array( 1000, 5000 ) as $quantity ) {
	foreach ( array( 300, 350 ) as $gsm ) {
		$line = "$gsm gram art card with 4 color printing" . ( 350 === $gsm ? ' with lamination spot uv , embossing logo' : '' );
		$key = "packaging:paan-$gsm-$quantity";
		check_print( 'unit' === stateart_rate_unit( $key ), 'Box unit' );
		check_print( $key === stateart_paan_rate_key( $line, 'Printing Paan Boxes', $quantity ), 'Box match' );
		check_print( ! stateart_paan_rate_key( $line, 'Paan boxes', 2000 ), 'Unknown quantity' );
		check_print( ! stateart_paan_rate_key( $line, 'General printing', $quantity ), 'Unknown product' );
	}
}
$rate = (int) ( getenv( 'TEST_UNIT_PRICE' ) ?: 101 );
$data = array( 'live' => stateart_rate_examples(), 'draft' => stateart_rate_examples() );
$options['stateart_quote_prices'] = $data;
$item = array( 'desc' => '15-inch brass shield with laser-printed company logo and name', 'unit' => '', 'qty' => 1, 'rate' => $rate );
$quote = array( 'items' => array( $item, $item ), 'scope' => 'Private customer' );
stateart_review_project( 1, array( $quote ) );
stateart_review_project( 1, array( $quote, $quote ) );
$rows = $options['stateart_review_1'];
check_print( 1 === count( $rows ) && 'Verify missing unit' === reset( $rows )['status'], 'Deduplicate imports and revisions' );
check_print( ! str_contains( json_encode( $rows ), 'company' ), 'Private description copied' );
$_POST = array( 'project' => '1', 'verified' => '1', 'observation' => key( $rows ) );
$options['stateart_quote_prices'] = $data = stateart_review_apply( $data );
$key = 'trophies:brass-15';
check_print( $data['draft'][ $key ]['rate'] == $rate && ! isset( stateart_rate_data()['rates']->$key ), 'Private draft only' );
$preview = stateart_rate_data( true );
$item['unit'] = 'pcs';
$item['rate']++;
stateart_review_project( 1, array( $quote, array( 'items' => array( $item ) ) ) );
$rows = $options['stateart_review_1'];
check_print( 1 === count( $rows ) && 'Conflict with draft rate' === reset( $rows )['status'], 'Revision conflict' );
$_POST['observation'] = key( $rows );
try {
	stateart_review_apply( $data );
	throw new LogicException( 'Conflict accepted' );
} catch ( RuntimeException $expected ) {}
$item['desc'] = 'Private customer custom piece';
stateart_review_project( 2, array( array( 'items' => array( $item ) ) ) );
$_POST = array( 'project' => 2, 'observation' => key( $options['stateart_review_2'] ), 'public_name' => 'Test award', 'service' => 'medals', 'verified' => 1 );
$options['stateart_quote_prices'] = $data = stateart_review_apply( $data );
check_print( ! str_contains( json_encode( stateart_rate_data() ), 'Test award' ), 'Draft type exposed' );
$options['stateart_quote_prices']['live'] = $data['draft'];
$published = stateart_rate_data();
check_print( isset( $published['rates']->$key ) && ! str_contains( json_encode( $published ), 'Private customer' ), 'Publication' );
stateart_review_project( 2, array( array( 'items' => array( $item ) ) ) );
check_print( '' === reset( $options['stateart_review_2'] )['status'], 'Reviewed mapping persists' );
echo json_encode( array( $preview, $published ) );
