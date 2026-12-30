<?php
/** Private observations. Only an administrator can turn one into a customer rate. */
defined( 'ABSPATH' ) || exit;

function stateart_review_normalize( $value ) {
	return trim( preg_replace( '/[^\pL\pN.]+/u', ' ', strtolower( (string) $value ) ) );
}

function stateart_review_key( $description ) {
	$name = stateart_review_normalize( $description );
	$matches = array();
	foreach ( array_keys( stateart_rate_examples() ) as $slug ) {
		if ( $name === stateart_review_normalize( $slug ) ) $matches[] = $slug;
	}
	foreach ( stateart_rate_types() as $key => $row ) {
		if ( $name === stateart_review_normalize( $row['label'] ) || $name === stateart_review_normalize( $key ) ) $matches[] = $key;
	}
	if ( count( $matches ) === 1 ) return $matches[0];
	if ( preg_match( '/\b15\s*(?:inch|inches|in)\b/', $name )
		&& preg_match( '/\bbrass shield\b/', $name ) && preg_match( '/\blaser print(?:ed|ing)?\b/', $name )
		&& preg_match( '/\blogo\b/', $name ) && preg_match( '/\bname\b/', $name ) ) {
		return 'trophies:brass-15';
	}
	return '';
}

// A box run has its own unit price. Never infer a quantity break or an area rate.
function stateart_paan_rate_key( $description, $scope, $quantity ) {
	$line = stateart_review_normalize( $description );
	if ( ! preg_match( '/\bpa+nn? box(?:es)?\b/', $line . ' ' . stateart_review_normalize( $scope ) )
		|| ! is_numeric( $quantity ) || ! in_array( (float) $quantity, array( 1000.0, 5000.0 ), true ) ) return '';
	$line = trim( preg_replace( '/\bpa+nn? box(?:es)?\b/', '', $line ) );
	if ( ! preg_match( '/^(300|350) ?(?:gram|gsm) art card (?:with )?(?:4|four) colou?r print(?:ing)?(.*)$/', $line, $match ) ) return '';
	$finish = trim( $match[2] );
	if ( '300' === $match[1] && '' !== $finish ) return '';
	if ( '350' === $match[1] && ! preg_match( '/^(?:with )?lamination spot uv (?:and )?emboss(?:ing|ed) logo$/', $finish ) ) return '';
	return 'packaging:paan-' . $match[1] . '-' . (int) $quantity;
}

// Replacing a project's snapshot also removes deleted lines and superseded prices.
function stateart_review_project( $id, $quotes ) {
	if ( ! is_array( $quotes ) || ! $quotes || (int) $id < 1 ) return;
	$quote = end( $quotes );
	$units = array(
		'unit' => 'unit', 'pcs' => 'unit', 'pc' => 'unit', 'piece' => 'unit', 'pieces' => 'unit', 'nos' => 'unit', 'each' => 'unit',
		'sq ft' => 'sq_ft', 'sqft' => 'sq_ft', 'sft' => 'sq_ft', 'sq m' => 'sq_m', 'sqm' => 'sq_m', 'm²' => 'sq_m',
	);
	$items = $quote['items'] ?? array();
	$rows = array();
	$data = get_option( 'stateart_quote_prices', array() );
	foreach ( is_array( $items ) && $items ? $items : array( array() ) as $i => $item ) {
		$desc = is_string( $item['desc'] ?? null ) ? $item['desc'] : '';
		$scope = is_string( $quote['scope'] ?? null ) ? $quote['scope'] : '';
		$key = stateart_paan_rate_key( $desc, $scope, $item['qty'] ?? 0 ) ?: stateart_review_key( $desc );
		$raw_unit = is_string( $item['unit'] ?? null ) ? strtolower( trim( $item['unit'] ) ) : '';
		$unit = $units[ $raw_unit ] ?? '';
		$rate = $item['rate'] ?? '';
		$qty = $item['qty'] ?? 0;
		$valid = is_numeric( $rate ) && preg_match( '/^\d{1,9}(?:\.\d{1,2})?$/D', (string) $rate ) && $rate > 0
			&& is_numeric( $qty ) && $qty > 0 && ( 'unit' !== $unit || floor( $qty ) == $qty )
			&& ( ! isset( $item['amount'] ) || round( $qty * $rate ) == $item['amount'] );
		$row = array( 'key' => $key, 'unit' => $unit, 'rate' => $valid ? (float) $rate : null );
		$hash = hash( 'sha256', wp_json_encode( array( (int) $id, $row, $raw_unit, stateart_review_normalize( $desc ), $qty ) ) );
		if ( isset( $data['reviewed'][ $hash ] ) ) {
			$row['key'] = $data['reviewed'][ $hash ];
			$row['unit'] = stateart_rate_unit( $row['key'] );
		}
		if ( ! isset( $rows[ $hash ] ) ) {
			$rows[ $hash ] = $row + array( 'line' => (int) $i + 1, 'status' => stateart_review_status( $row, $data ) );
		}
	}
	update_option( 'stateart_review_' . (int) $id, $rows, false );
}
add_action( 'stateart_desk_quotes_saved', 'stateart_review_project', 10, 2 );

function stateart_review_scan() {
	global $wpdb;
	if ( ! function_exists( 'Stateart\Desk\table' ) ) return;
	$table = Stateart\Desk\table();
	$cursor = 0;
	do {
		$batch = $wpdb->get_results( $wpdb->prepare( "SELECT id,payload FROM $table WHERE id > %d ORDER BY id LIMIT 50", $cursor ) );
		if ( ! is_array( $batch ) ) return;
		foreach ( $batch as $project ) {
			$cursor = (int) $project->id;
			$job = json_decode( $project->payload, true );
			if ( ! empty( $job['quotes'] ) ) stateart_review_project( $cursor, $job['quotes'] );
			else if ( is_array( $job ) ) delete_option( 'stateart_review_' . $cursor );
		}
	} while ( count( $batch ) === 50 );
}
add_action( 'stateart_review_scan', 'stateart_review_scan' );
add_action( 'init', static function () {
	if ( ! wp_next_scheduled( 'stateart_review_scan' ) ) wp_schedule_event( time() + 60, 'hourly', 'stateart_review_scan' );
} );

function stateart_review_status( $row, $data ) {
	$key = $row['key'];
	if ( ! $row['rate'] ) return 'Check quantity, amount and item rate in Desk';
	if ( ! $key ) return 'Unrecognised or ambiguous product';
	if ( $row['unit'] && $row['unit'] !== stateart_rate_unit( $key ) ) return 'Verify different unit';
	foreach ( array( 'live', 'draft' ) as $stage ) {
		if ( isset( $data[ $stage ][ $key ] ) && $data[ $stage ][ $key ]['rate'] != $row['rate'] ) return 'Conflict with ' . $stage . ' rate';
	}
	if ( ! $row['unit'] ) return 'Verify missing unit';
	return isset( $data['draft'][ $key ] ) || isset( $data['live'][ $key ] ) ? '' : 'Missing rate';
}

function stateart_review_apply( $data ) {
	$id = absint( $_POST['project'] ?? 0 );
	$hash = sanitize_key( $_POST['observation'] ?? '' );
	$row = get_option( 'stateart_review_' . $id, array() )[ $hash ] ?? null;
	if ( ! $row || isset( $data['reviewed'][ $hash ] ) ) wp_die( 'Quotation changed. Reload before continuing.' );
	if ( isset( $_POST['ignore'] ) ) {
		update_option( 'stateart_ignored_' . $id, array( $hash => true ) + get_option( 'stateart_ignored_' . $id, array() ), false );
		return $data;
	}
	$key = $row['key'];
	$mapped = sanitize_text_field( wp_unslash( $_POST['existing'] ?? '' ) );
	if ( $mapped && isset( stateart_rate_types()[ $mapped ] ) ) $key = $mapped;
	$label = trim( sanitize_text_field( wp_unslash( $_POST['public_name'] ?? '' ) ) );
	if ( $label !== '' ) {
		$service = sanitize_key( $_POST['service'] ?? '' );
		if ( ! isset( stateart_rate_examples()[ $service ] ) || in_array( $service, array( 'flex', 'smd', 'printing' ), true )
			|| strlen( $label ) > 100 || ! sanitize_title( $label ) || stateart_review_key( $label ) ) wp_die( 'Choose a unique public type and service.' );
		$key = $service . ':custom-' . sanitize_title( $label );
		if ( isset( stateart_rate_types()[ $key ] ) ) wp_die( 'This type exists. Edit it in the draft.' );
		$data['types'][ $key ] = array( 'unit' => stateart_rate_unit( $service ), 'label' => $label );
	}
	$unit = $data['types'][ $key ]['unit'] ?? stateart_rate_unit( $key );
	if ( ! $key || ! $unit || ! $row['rate'] || empty( $_POST['verified'] ) || ( $row['unit'] && $row['unit'] !== $unit )
		|| isset( $data['live'][ $key ] ) || isset( $data['draft'][ $key ] ) ) wp_die( 'Verify the product and unit. Resolve existing rates manually in the draft.' );
	$data['draft'] = $data['draft'] ?? $data['live'] ?? stateart_rate_examples();
	$data['reviewed'][ $hash ] = $key;
	$data['draft'][ $key ] = array( 'rate' => $row['rate'], 'unit' => $unit );
	return $data;
}

function stateart_review_panel( $data, $form ) {
	global $wpdb;
	stateart_review_scan();
	echo '<h2>Private Desk review</h2><p>Latest quotation per project. Check the line in Desk. Exclude negotiated prices, delivery and other extras. Resolve conflicts manually below. Only approved public names and rates belong in the draft.</p>';
	$ids = $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name REGEXP '^stateart_review_[0-9]+$'" );
	$count = 0;
	foreach ( $ids as $name ) {
		$id = (int) substr( $name, strlen( 'stateart_review_' ) );
		$ignored = get_option( 'stateart_ignored_' . $id, array() );
		foreach ( get_option( $name, array() ) as $hash => $row ) {
			$status = $row['status'];
			if ( ! $status || isset( $ignored[ $hash ] ) ) continue;
			++$count;
			$form();
			echo '<p><strong>Project ' . $id . ' · line ' . (int) $row['line'] . '</strong> ' . esc_html( $row['key'] . ' · PKR ' . ( $row['rate'] ?? '—' ) . ' · ' . $status ) . '</p>';
			echo '<input type="hidden" name="operation" value="review"><input type="hidden" name="project" value="' . $id . '"><input type="hidden" name="observation" value="' . esc_attr( $hash ) . '">';
			if ( $row['rate'] ) {
				echo '<details><summary>Match an existing type</summary><select name="existing" aria-label="Existing type"><option value="">Use detected type</option>';
				foreach ( stateart_rate_types() as $slug => $type ) {
					echo '<option value="' . esc_attr( $slug ) . '">' . esc_html( $slug . ' / ' . $type['unit'] ) . '</option>';
				}
				echo '</select></details>';
				echo '<details><summary>New public type</summary><select name="service" aria-label="Service"><option value="">Choose service</option>';
				foreach ( stateart_rate_examples() as $service => $base ) {
					if ( ! in_array( $service, array( 'flex', 'smd', 'printing' ), true ) ) echo '<option value="' . esc_attr( $service ) . '">' . esc_html( $service . ' / ' . $base['unit'] ) . '</option>';
				}
				echo '</select> <label>Public product name <input name="public_name" maxlength="100"></label></details>';
				echo '<label><input type="checkbox" name="verified" value="1"> I verified the public rate, type and unit</label> <button class="button">Add to draft</button> ';
			}
			echo '<button class="button" name="ignore" value="1">Keep private</button></form>';
		}
	}
	if ( ! $count ) echo '<p>No outstanding items.</p>';
}
