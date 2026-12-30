<?php
/** PKR rates per service and per type, with a private draft and explicit publication. */
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/quote-review.php';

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

/**
 * Types under each service, keyed as service:type. The type ids match the estimator's own choices.
 * A type may use a different area unit from its service, for example SMD sold per square foot.
 * Types have no built-in amounts. An empty type shows "Price on request" once its service has any type rate.
 */
function stateart_rate_types() {
	static $rows;
	$custom = get_option( 'stateart_quote_prices', array() )['types'] ?? array();
	if ( null !== $rows ) return $rows + $custom;
	$tree = array(
		'trophies' => array( 'unit', array( 'brass-15' => '15-inch brass shield with laser-printed logo and name' ) ),
		'flex' => array( 'sq_ft', array(
			'normal' => 'Normal flex', 'star' => 'Star flex', 'backlit' => 'Backlit flex',
			'vinyl' => 'Vinyl sticker', 'oneway' => 'One-way vision', 'panaflex' => 'Panaflex sign board, with frame and light',
		) ),
		'smd' => array( 'sq_ft', array(
			'indoor-1.86' => 'Indoor P1.86', 'indoor-2.5' => 'Indoor P2.5', 'indoor-3.076' => 'Indoor P3', 'indoor-4' => 'Indoor P4',
			'outdoor-4' => 'Outdoor P4', 'outdoor-5' => 'Outdoor P5', 'outdoor-6.67' => 'Outdoor P6.67',
			'outdoor-8' => 'Outdoor P8', 'outdoor-10' => 'Outdoor P10', 'rental' => 'Rental / stage, all pitches',
		) ),
		'signage' => array( 'sq_ft', array(
			'standard' => 'Acrylic', 'standard-lit' => 'Acrylic, with light', 'premium' => 'Brushed metal', 'premium-lit' => 'Brushed metal, with light',
		) ),
		'3d-sign-boards' => array( 'sq_ft', array(
			'standard' => 'Raised acrylic', 'standard-lit' => 'Raised acrylic, with light', 'premium' => 'Stainless steel', 'premium-lit' => 'Stainless steel, with light',
		) ),
		'exhibition-stands' => array( 'sq_m', array( 'standard' => 'Modular panels', 'premium' => 'Custom joinery' ) ),
		'exhibition-stall-fabrication' => array( 'sq_m', array( 'standard' => 'Shell scheme', 'premium' => 'Timber frame' ) ),
		'events-stages' => array( 'sq_ft', array( 'standard' => 'Modular platform', 'premium' => 'Timber platform' ) ),
		'interiors-fit-outs' => array( 'sq_ft', array( 'standard' => 'Laminate', 'premium' => 'Timber veneer' ) ),
		'vehicle-branding' => array( 'sq_ft', array( 'standard' => 'Printed vinyl', 'premium' => 'Cast vinyl' ) ),
		'outdoor-advertising' => array( 'sq_ft', array( 'standard' => 'Outdoor flex', 'premium' => 'Mesh banner' ) ),
		'billboard-advertising' => array( 'sq_ft', array( 'standard' => 'Heavy flex', 'premium' => 'Backlit flex' ) ),
		'flags' => array( 'sq_ft', array( 'standard' => 'Polyester', 'premium' => 'Satin' ) ),
		'packaging' => array( 'sq_m', array( 'card300' => 'Art card 300 GSM', 'kraft' => 'Kraft board' ) ),
		'architectural-models' => array( 'sq_m', array( 'standard' => 'Acrylic model', 'premium' => 'Resin model' ) ),
		'sculptures-monuments' => array( 'sq_ft', array( 'standard' => 'Fibreglass', 'premium' => 'Cast resin' ) ),
		'custom-calligraphy' => array( 'sq_ft', array( 'standard' => 'Acrylic paint', 'premium' => 'Metallic paint' ) ),
	);
	$rows = array();
	foreach ( $tree as $slug => $group ) {
		foreach ( $group[1] as $type => $label ) {
			$rows[ $slug . ':' . $type ] = array( 'unit' => $group[0], 'label' => $label );
		}
	}
	// Paan boxes are priced per finished piece at exact order quantities.
	foreach ( array( 300 => 'four-colour print', 350 => 'four-colour print, lamination, spot UV and embossed logo' ) as $gsm => $finish ) {
		foreach ( array( 1000, 5000 ) as $qty ) {
			$rows[ "packaging:paan-$gsm-$qty" ] = array(
				'unit' => 'unit', 'label' => "Custom Box / Paan Box, $gsm GSM art card, $finish, $qty pieces",
			);
		}
	}
	return $rows + $custom;
}

/** Every row in display order: each service followed by its types. */
function stateart_rate_order() {
	$order = array();
	foreach ( array_keys( stateart_rate_examples() ) as $slug ) {
		$order[] = $slug;
		foreach ( array_keys( stateart_rate_types() ) as $key ) {
			if ( 0 === strpos( $key, $slug . ':' ) ) $order[] = $key;
		}
	}
	return $order;
}

function stateart_rate_unit( $key ) {
	return stateart_rate_examples()[ $key ]['unit'] ?? stateart_rate_types()[ $key ]['unit'] ?? null;
}

function stateart_rate_csv( $rows ) {
	$out = array( array( 'service', 'unit', 'rate_pkr' ) );
	foreach ( stateart_rate_order() as $key ) {
		$out[] = array( $key, stateart_rate_unit( $key ), $rows[ $key ]['rate'] ?? '' );
	}
	return $out;
}

function stateart_rate_data( $preview = false ) {
	$saved = get_option( 'stateart_quote_prices', array() );
	$labels = array();
	foreach ( $saved['types'] ?? array() as $key => $type ) {
		if ( isset( $saved[ $preview ? 'draft' : 'live' ][ $key ] ) ) $labels[ $key ] = $type['label'];
	}
	if ( $preview ) {
		return array( 'mode' => 'sample', 'types' => (object) $labels, 'rates' => $saved['draft'] ?? stateart_rate_examples() );
	}
	// Expose only customer rates. Never return draft rows or print cost profiles.
	$rates = array();
	foreach ( stateart_rate_order() as $slug ) {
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
	return array( 'types' => (object) $labels, 'mode' => $rates ? 'live' : 'off', 'rates' => (object) $rates, 'printProducts' => array_keys( $products ) );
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
	if ( ! is_string( $slug ) || isset( $rows[ $slug ] ) || null === $unit || $unit !== stateart_rate_unit( $slug ) ) return false;
	// A type can stay empty until its rate is known. A service cannot.
	if ( '' === $price && isset( stateart_rate_types()[ $slug ] ) ) return true;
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
	$rows = $seen = array();
	while ( false !== ( $line = fgetcsv( $stream, 0, ',', '"', '' ) ) ) {
		if ( array( null ) === $line ) continue;
		if ( isset( $seen[ trim( $line[0] ?? '' ) ] ) ) return false;
		$seen[ trim( $line[0] ?? '' ) ] = true;
		if ( 3 !== count( $line ) || ! stateart_rate_row( $rows, trim( $line[0] ), trim( $line[1] ), trim( $line[2] ) ) ) return false;
	}
	ksort( $rows );
	return array_diff_key( stateart_rate_examples(), $rows ) ? false : $rows;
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
		foreach ( stateart_rate_csv( $rows ) as $line ) fputcsv( $out, $line, ',', '"', '' );
		fclose( $out );
		exit;
	}
	$revision = hash( 'sha256', wp_json_encode( $data ) );
	if ( ! hash_equals( $revision, (string) ( $_POST['revision'] ?? '' ) ) ) wp_die( 'The rates have changed. Reload this page before continuing.' );
	if ( 'review' === $action ) {
		$data = stateart_review_apply( $data );
	} elseif ( 'upload' === $action ) {
		$file = $_FILES['prices'] ?? array();
		if ( ! isset( $file['error'] ) || UPLOAD_ERR_OK !== $file['error'] || $file['size'] > 65536
			|| ! is_uploaded_file( $file['tmp_name'] ) || 'csv' !== strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) ) ) {
			wp_die( 'Choose a CSV file up to 64 KB.' );
		}
		$handle = fopen( $file['tmp_name'], 'r' );
		$rows = $handle ? stateart_rate_parse_csv( $handle ) : false;
		if ( $handle ) fclose( $handle );
		if ( ! $rows ) wp_die( 'No changes saved. Use the template with all 26 services once, the original units and positive PKR amounts up to 2 decimal places. Only type rows such as flex:star can be left empty.' );
		$data['draft'] = $rows;
	} elseif ( 'save' === $action ) {
		$rows = array();
		foreach ( stateart_rate_order() as $slug ) {
			if ( ! stateart_rate_row( $rows, $slug, stateart_rate_unit( $slug ), $_POST['price'][ $slug ] ?? '' ) ) wp_die( 'Check all rates. No changes saved.' );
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
	<p>Manage the PKR estimates used by the website estimator and quotes started on WhatsApp.</p>
	<?php if ( isset( $_GET['updated'] ) ) : ?><div class="notice notice-success"><p>Rates saved. Check the Published column to see what customers can use.</p></div><?php endif; ?>
	<div class="notice notice-info inline"><p><strong><?php echo empty( $data['live'] ) ? 'Public rates are off.' : 'Published rates are active.'; ?></strong>
	 Sample values are for testing. Editing or uploading a CSV updates the draft only. Only use customer-facing prices, never internal costs.</p></div>
	<?php stateart_review_panel( $data, $form ); ?>
	<h2>1. Import or edit</h2>
	<?php $form(); ?>
	<button name="operation" value="example" class="button">Download sample CSV</button>
	<button name="operation" value="download" class="button">Download draft CSV</button>
	<?php if ( ! empty( $data['live'] ) ) : ?><button name="operation" value="current" class="button">Download published CSV</button><?php endif; ?>
	</form>
	<p>Rows such as <code>flex:star</code> are types under a service. When a service has type rates, the estimator uses them instead of the general rate, and an empty type shows "Price on request".</p>
	<p>Keep the service and unit columns. Replace rate_pkr with a positive number for each service. Types can stay empty. Use a decimal point and no thousands separators.</p>
	<?php $form(); ?>
	<input type="file" name="prices" accept=".csv,text/csv" aria-label="Rates CSV" required>
	<button name="operation" value="upload" class="button">Import draft CSV</button>
	</form>
	<h2>2. Review the draft</h2>
	<p>Rows marked Sample still match the example. Save edits before opening a preview. Preview totals are labelled as demos.</p>
	<?php $form(); ?>
	<table class="widefat striped"><thead><tr><th>Service</th><th>Per</th><th>Draft (PKR)</th><th>Published (PKR)</th><th>Preview</th></tr></thead><tbody>
	<?php foreach ( stateart_rate_order() as $slug ) :
		$type = stateart_rate_types()[ $slug ] ?? null;
		if ( $type ) : ?>
		<tr><td style="padding-left:34px"><label for="rate-<?php echo esc_attr( $slug ); ?>">↳ <?php echo esc_html( $type['label'] ); ?></label></td>
		<td><?php echo esc_html( $units[ $type['unit'] ] ); ?></td>
		<td><input type="number" step="0.01" min="0.01" max="999999999.99" style="width:135px" placeholder="On request" id="rate-<?php echo esc_attr( $slug ); ?>" name="price[<?php echo esc_attr( $slug ); ?>]" value="<?php echo esc_attr( $draft[ $slug ]['rate'] ?? '' ); ?>"></td>
		<td><?php echo isset( $data['live'][ $slug ] ) ? esc_html( number_format( $data['live'][ $slug ]['rate'], 2 ) ) : '—'; ?></td><td></td></tr>
		<?php continue; endif;
		$row = $draft[ $slug ] ?? $sample[ $slug ];
		$label = explode( '|', $labels[ $slug ] ?? $slug )[0];
		$args = array( 'rates' => 'sample', 'tab' => $slug );
		if ( 'printing' === $slug ) $args['product'] = 'general';
		$preview = add_query_arg( $args, home_url( '/estimator/' ) );
		?>
		<tr><td><label for="rate-<?php echo esc_attr( $slug ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label></td>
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
	<label><input type="checkbox" name="checked" value="1" required> I have checked all 26 saved service rates and their types, including any marked Sample, and approve their public display.</label>
	<p><button class="button button-primary" name="operation" value="publish">Publish saved rates</button></p></form>
	<?php else : ?><p>Replace the sample values and save your draft to enable publication.</p><?php endif; ?>
	<?php if ( ! empty( $data['live'] ) ) : $form(); ?><button class="button" name="operation" value="hide">Turn off public rates</button></form><?php endif; ?>
	</div>
	<?php
}
