<?php
/** One PKR rate per calculator, with a private draft and explicit publication. */
defined( 'ABSPATH' ) || exit;

function stateart_rate_examples() {
	$values = array(
		'sq_ft' => array(
			'flex' => 55, 'signage' => 1250, '3d-sign-boards' => 2200, 'outdoor-advertising' => 90,
			'billboard-advertising' => 110, 'vehicle-branding' => 270, 'events-stages' => 650,
			'interiors-fit-outs' => 1800, 'sculptures-monuments' => 3500, 'custom-calligraphy' => 1200, 'flags' => 130,
		),
		'sq_m' => array(
			'smd' => 8500, 'exhibition-stands' => 25000, 'exhibition-stall-fabrication' => 21000,
			'architectural-models' => 60000, 'packaging' => 420,
		),
		'unit' => array(
			'printing' => 20, 'branding' => 2500, 'retail-branding' => 120, 'project-execution' => 6500,
			'festive-decor' => 950, 'corporate-gifts' => 1500, 'medals' => 450, 'albums' => 320,
			'trophies' => 2200, 'lights' => 1600,
		),
	);
	$rows = array();
	foreach ( $values as $unit => $entries ) {
		foreach ( $entries as $slug => $amount ) {
			$rows[ $slug ] = array( 'unit' => $unit, 'rate' => $amount );
		}
	}
	ksort( $rows );
	return $rows;
}

function stateart_rate_data( $preview = false ) {
	$saved = get_option( 'stateart_quote_prices', array() );
	if ( $preview ) {
		return array( 'mode' => 'sample', 'rates' => $saved['draft'] ?? stateart_rate_examples() );
	}
	// Expose only customer rates. Never return draft rows or print cost profiles.
	$rates = array();
	foreach ( stateart_rate_examples() as $slug => $example ) {
		$row = $saved['live'][ $slug ] ?? null;
		if ( is_array( $row ) && is_numeric( $row['rate'] ?? null ) ) {
			stateart_rate_row( $rates, $slug, $row['unit'] ?? null, (string) $row['rate'] );
		}
	}
	$products = array();
	$profiles = get_option( 'stateart_print_profiles', array() )['live'] ?? array();
	foreach ( (array) $profiles as $profile ) {
		$id = $profile['product'] ?? null;
		if ( is_string( $id ) && isset( stateart_print_catalog()['products'][ $id ] ) ) $products[ $id ] = true;
	}
	return array( 'mode' => $rates ? 'live' : 'off', 'rates' => (object) $rates, 'printProducts' => array_keys( $products ) );
}

add_action( 'rest_api_init', static function () {
	register_rest_route( 'stateart/v1', '/quotation-rates', array(
		'methods' => 'GET',
		'permission_callback' => '__return_true',
		'callback' => static function () {
			do_action( 'litespeed_control_set_nocache', 'quotation-rates' );
			return new WP_REST_Response( stateart_rate_data(), 200, array( 'Cache-Control' => 'private, no-store, max-age=0', 'X-LiteSpeed-Cache-Control' => 'no-cache' ) );
		},
	) );
} );

function stateart_rate_row( &$rows, $slug, $unit, $price ) {
	$catalog = stateart_rate_examples();
	if ( ! isset( $catalog[ $slug ] ) || isset( $rows[ $slug ] ) || $unit !== $catalog[ $slug ]['unit'] ) return false;
	if ( ! is_string( $price ) || ! preg_match( '/^\d{1,9}(?:\.\d{1,2})?$/D', $price ) || (float) $price <= 0 ) return false;
	$rows[ $slug ] = array( 'unit' => $unit, 'rate' => (float) $price );
	return true;
}

/** Parse in memory. Never store uploaded files in the public media library. */
function stateart_rate_parse_csv( $stream ) {
	$head = fgetcsv( $stream, 0, ',', '"', '' );
	if ( ! $head ) return false;
	$head[0] = preg_replace( '/^\xEF\xBB\xBF/', '', $head[0] );
	if ( array_map( 'trim', $head ) !== array( 'service', 'unit', 'rate_pkr' ) ) return false;
	$rows = array();
	while ( false !== ( $line = fgetcsv( $stream, 0, ',', '"', '' ) ) ) {
		if ( array( null ) === $line ) continue;
		if ( 3 !== count( $line ) || ! stateart_rate_row( $rows, trim( $line[0] ), trim( $line[1] ), trim( $line[2] ) ) ) return false;
	}
	ksort( $rows );
	return count( $rows ) === count( stateart_rate_examples() ) ? $rows : false;
}

add_action( 'admin_menu', static function () {
	add_menu_page( 'Quotation Rates', 'Quotation Rates', 'manage_options', 'stateart-quotation-rates', 'stateart_rate_screen', 'dashicons-calculator', 27 );
} );

add_action( 'admin_post_stateart_prices', static function () {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Administrator access required.', '', array( 'response' => 403 ) );
	check_admin_referer( 'stateart_prices' );
	$action = sanitize_key( $_POST['operation'] ?? '' );
	$data = get_option( 'stateart_quote_prices', array() );
	$sample = stateart_rate_examples();
	if ( in_array( $action, array( 'example', 'download', 'current' ), true ) ) {
		$rows = 'current' === $action ? ( $data['live'] ?? array() ) : ( 'example' === $action ? $sample : ( $data['draft'] ?? $sample ) );
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="stateart-rates-' . $action . '.csv"' );
		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, array( 'service', 'unit', 'rate_pkr' ), ',', '"', '' );
		foreach ( $rows as $slug => $item ) fputcsv( $out, array( $slug, $item['unit'], $item['rate'] ), ',', '"', '' );
		fclose( $out );
		exit;
	}
	$revision = hash( 'sha256', wp_json_encode( $data ) );
	if ( ! hash_equals( $revision, (string) ( $_POST['revision'] ?? '' ) ) ) wp_die( 'The rates have changed. Reload this page before continuing.' );
	if ( 'upload' === $action ) {
		$file = $_FILES['prices'] ?? array();
		if ( ! isset( $file['error'] ) || UPLOAD_ERR_OK !== $file['error'] || $file['size'] > 65536
			|| ! is_uploaded_file( $file['tmp_name'] ) || 'csv' !== strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) ) ) {
			wp_die( 'Choose a CSV file up to 64 KB.' );
		}
		$handle = fopen( $file['tmp_name'], 'r' );
		$rows = $handle ? stateart_rate_parse_csv( $handle ) : false;
		if ( $handle ) fclose( $handle );
		if ( ! $rows ) wp_die( 'No changes saved. Use the template with all 26 services once, the original units and positive PKR amounts up to 2 decimal places.' );
		$data['draft'] = $rows;
	} elseif ( 'save' === $action ) {
		$rows = array();
		foreach ( $sample as $slug => $row ) {
			if ( ! stateart_rate_row( $rows, $slug, $row['unit'], $_POST['price'][ $slug ] ?? '' ) ) wp_die( 'Check all rates. No changes saved.' );
		}
		$data['draft'] = $rows;
	} elseif ( 'publish' === $action && ! empty( $_POST['checked'] ) && ! empty( $data['draft'] ) && $data['draft'] != $sample ) {
		$data['live'] = $data['draft'];
	} elseif ( 'hide' === $action ) {
		unset( $data['live'] );
	} else {
		wp_die( 'Save and review the draft before publishing. The unchanged example cannot be published.' );
	}
	update_option( 'stateart_quote_prices', $data, false );
	wp_safe_redirect( admin_url( 'admin.php?page=stateart-quotation-rates&updated=1' ) );
	exit;
} );

function stateart_rate_screen() {
	if ( ! current_user_can( 'manage_options' ) ) return;
	$data = get_option( 'stateart_quote_prices', array() );
	$sample = stateart_rate_examples();
	$draft = $data['draft'] ?? $sample;
	$labels = array();
	foreach ( stateart_wa_catalog() as $group ) $labels += $group[2];
	$units = array( 'sq_ft' => 'sq ft', 'sq_m' => 'm²', 'unit' => 'piece' );
	$basis = array(
		'project-execution' => 'crew day', 'branding' => 'design', 'retail-branding' => 'shelf strip', 'albums' => 'spread',
		'printing' => 'printed copy', 'architectural-models' => 'm² of model footprint', 'packaging' => 'm² of box surface',
		'smd' => 'm² of screen cabinets', 'exhibition-stands' => 'm² of stand floor', 'exhibition-stall-fabrication' => 'm² of stall floor',
	);
	$form = static function () use ( $data ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" enctype="multipart/form-data">';
		wp_nonce_field( 'stateart_prices' );
		echo '<input type="hidden" name="action" value="stateart_prices"><input type="hidden" name="revision" value="' . esc_attr( hash( 'sha256', wp_json_encode( $data ) ) ) . '">';
	};
	?>
	<div class="wrap" style="max-width:1050px">
	<h1>Quotation Rates</h1>
	<p>Manage the PKR estimates used by the website calculator and quotes started on WhatsApp.</p>
	<?php if ( isset( $_GET['updated'] ) ) : ?><div class="notice notice-success"><p>Rates saved. Check the Published column to see what customers can use.</p></div><?php endif; ?>
	<div class="notice notice-info inline"><p><strong><?php echo empty( $data['live'] ) ? 'Public rates are off.' : 'Published rates are active.'; ?></strong>
	 Sample values are for testing. Editing or uploading a CSV updates the draft only. Only use customer-facing prices, never internal costs.</p></div>
	<h2>1. Import or edit</h2>
	<?php $form(); ?>
	<button name="operation" value="example" class="button">Download sample CSV</button>
	<button name="operation" value="download" class="button">Download draft CSV</button>
	<?php if ( ! empty( $data['live'] ) ) : ?><button name="operation" value="current" class="button">Download published CSV</button><?php endif; ?>
	</form>
	<p>Keep the service and unit columns. Replace rate_pkr with a positive number for each service. Use a decimal point and no thousands separators.</p>
	<?php $form(); ?>
	<input type="file" name="prices" accept=".csv,text/csv" aria-label="Rates CSV" required>
	<button name="operation" value="upload" class="button">Import draft CSV</button>
	</form>
	<h2>2. Review the draft</h2>
	<p>Rows marked Sample still match the example. Save edits before opening a preview. Preview totals are labelled as demos.</p>
	<?php $form(); ?>
	<table class="widefat striped"><thead><tr><th>Service</th><th>Per</th><th>Draft (PKR)</th><th>Published (PKR)</th><th>Preview</th></tr></thead><tbody>
	<?php foreach ( $draft as $slug => $row ) :
		$label = explode( '|', $labels[ $slug ] ?? $slug )[0];
		$args = array( 'rates' => 'sample', 'tab' => $slug );
		if ( 'printing' === $slug ) $args['product'] = 'general';
		$preview = add_query_arg( $args, home_url( '/calculator/' ) );
		?>
		<tr><td><label for="rate-<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></label></td>
		<td><?php echo esc_html( $basis[ $slug ] ?? $units[ $row['unit'] ] ); ?></td>
		<td><input type="number" step="0.01" min="0.01" max="999999999.99" style="width:135px" required id="rate-<?php echo esc_attr( $slug ); ?>" name="price[<?php echo esc_attr( $slug ); ?>]" value="<?php echo esc_attr( $row['rate'] ); ?>">
		<?php if ( $row == $sample[ $slug ] ) echo ' Sample'; ?></td>
		<td><?php echo isset( $data['live'][ $slug ] ) ? esc_html( number_format( $data['live'][ $slug ]['rate'], 2 ) ) : '—'; ?></td>
		<td><a href="<?php echo esc_url( $preview ); ?>" target="_blank" rel="noopener">Preview</a></td></tr>
	<?php endforeach; ?>
	</tbody></table>
	<p><button class="button button-primary" name="operation" value="save">Save draft</button></p></form>
	<h2>3. Publish approved rates</h2>
	<?php if ( $draft != $sample ) : $form(); ?>
	<label><input type="checkbox" name="checked" value="1" required> I have checked all 26 saved rates, including any marked Sample, and approve their public display.</label>
	<p><button class="button button-primary" name="operation" value="publish">Publish saved rates</button></p></form>
	<?php else : ?><p>Replace the sample values and save your draft to enable publication.</p><?php endif; ?>
	<?php if ( ! empty( $data['live'] ) ) : $form(); ?><button class="button" name="operation" value="hide">Turn off public rates</button></form><?php endif; ?>
	</div>
	<?php
}
