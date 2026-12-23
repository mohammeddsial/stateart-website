<?php
/** Administrator-only editor for print estimates. The calculator reads published profiles separately. */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', static function () {
	add_submenu_page(
		'stateart-quotation-rates', 'Print Pricing', 'Print Pricing', 'manage_options',
		'stateart-print-pricing', 'stateart_print_admin_screen'
	);
}, 20 );
add_action( 'admin_post_stateart_print_prices', 'stateart_print_admin_post' );

function stateart_print_admin_url( $params = array() ) {
	return add_query_arg( array( 'page' => 'stateart-print-pricing' ) + $params, admin_url( 'admin.php' ) );
}

function stateart_print_admin_data() {
	$data = get_option( 'stateart_print_profiles', array() );
	if ( ! is_array( $data ) || ! is_array( $data['draft'] ?? array() ) || ! is_array( $data['live'] ?? array() ) ) {
		wp_die( 'The saved profiles could not be read. No changes were made.' );
	}
	return $data + array( 'draft' => array(), 'live' => array() );
}

function stateart_print_admin_revision( $data ) {
	return hash( 'sha256', wp_json_encode( array( $data, stateart_print_catalog(), stateart_print_cost_fields() ) ) );
}

function stateart_print_admin_value( $fields, $name ) {
	return isset( $fields[ $name ] ) && is_string( $fields[ $name ] ) ? $fields[ $name ] : '';
}

function stateart_print_admin_nonce( $operation, $product, $key, $revision ) {
	return 'stateart_print_prices|' . $operation . '|' . $product . '|' . $key . '|' . $revision;
}

function stateart_print_admin_form( $operation, $product, $key, $revision ) {
	$fields = array(
		'action'    => 'stateart_print_prices',
		'operation' => $operation,
		'product'   => $product,
		'key'       => $key,
		'revision'  => $revision,
		'_wpnonce'  => wp_create_nonce( stateart_print_admin_nonce( $operation, $product, $key, $revision ) ),
	);
	echo '<form method="post" id="stateart-print-' . esc_attr( $operation ) . '" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	foreach ( $fields as $name => $value ) {
		echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
	}
}

function stateart_print_admin_post() {
	if ( ! current_user_can( 'manage_options' ) || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_die( 'An administrator must submit this form.', '', array( 'response' => 403 ) );
	}
	$post      = wp_unslash( $_POST );
	$operation = stateart_print_admin_value( $post, 'operation' );
	$product   = stateart_print_admin_value( $post, 'product' );
	$key       = stateart_print_admin_value( $post, 'key' );
	$revision  = stateart_print_admin_value( $post, 'revision' );
	if ( ! in_array( $operation, array( 'save', 'publish', 'hide' ), true ) ||
		! isset( stateart_print_catalog()['products'][ $product ] ) ||
		! is_string( $post['key'] ?? null ) || ! stateart_print_admin_value( $post, '_wpnonce' ) ) {
		wp_die( 'Invalid print pricing request.', '', array( 'response' => 400 ) );
	}
	check_admin_referer( stateart_print_admin_nonce( $operation, $product, $key, $revision ) );
	$data = stateart_print_admin_data();
	if ( ! hash_equals( stateart_print_admin_revision( $data ), $revision ) ) {
		wp_die( 'Print pricing changed. Reload the page and review the saved values before continuing.', '', array( 'response' => 409 ) );
	}

	$draft = $data['draft'][ $key ] ?? null;
	$live  = $data['live'][ $key ] ?? null;
	if ( 'save' === $operation ) {
		$spec   = $post['spec'] ?? null;
		$target = is_array( $spec ) ? stateart_print_key( $product, $spec ) : false;
		if ( ! $target || ( '' !== $key && ( ! ( $draft || $live ) || $key !== $target ) ) ) {
			wp_die( 'Choose a valid product specification. To change an existing specification, create a variation.' );
		}
		if ( '' === $key && ( isset( $data['draft'][ $target ] ) || isset( $data['live'][ $target ] ) ) ) {
			wp_die( 'This specification already has a profile. Open it from Saved profiles to edit its costs.' );
		}
		$key    = $target;
		$raw    = $post['costs'] ?? null;
		$fields = stateart_print_cost_fields();
		if ( ! is_array( $raw ) || count( $raw ) !== count( $fields ) ) {
			wp_die( 'Some cost fields are missing or unexpected. No changes were saved.' );
		}
		foreach ( $fields as $id => $field ) {
			if ( ! is_string( $raw[ $id ] ?? null ) ) {
				wp_die( 'Invalid cost field. No changes were saved.' );
			}
			$raw[ $id ] = '' === $raw[ $id ] ? '0' : $raw[ $id ];
		}
		$costs = stateart_print_clean_costs( $raw );
		if ( false === $costs ) {
			wp_die( 'Check the cost limits. Enter a positive paper or press cost and keep each quantity discount at least as high as the preceding one. No changes were saved.' );
		}
		$data['draft'][ $key ] = array( 'product' => $product, 'spec' => $spec, 'costs' => $costs );
	} else {
		// Publication always uses the stored, reviewed revision. Never accept posted costs here.
		$profile = 'publish' === $operation ? $draft : $live;
		if ( '1' !== stateart_print_admin_value( $post, 'checked' ) || ! $key ||
			$product !== ( $profile['product'] ?? '' ) || $key !== stateart_print_key( $product, $profile['spec'] ) ) {
			wp_die( 'Review the saved profile and confirm this action first.' );
		}
		if ( 'publish' === $operation ) {
			$validated = stateart_print_clean_costs( $draft['costs'] );
			if ( false === $validated || ! stateart_print_calculate( $validated, 1, 500 ) ) {
				wp_die( 'Save a valid private draft before publishing.' );
			}
			$data['live'][ $key ] = $draft;
		} else {
			unset( $data['live'][ $key ] );
		}
	}
	if ( ! update_option( 'stateart_print_profiles', $data, false ) && stateart_print_admin_data() !== $data ) {
		wp_die( 'WordPress could not save the change. Reload and check the profile.' );
	}
	wp_safe_redirect( stateart_print_admin_url( array( 'key' => $key, 'result' => $operation ) ) );
	exit;
}

function stateart_print_admin_describe( $catalog, $profile ) {
	$parts = array();
	foreach ( $catalog['products'][ $profile['product'] ]['fields'] as $field => $options ) {
		$choice  = $profile['spec'][ $field ];
		$parts[] = $catalog['fields'][ $field ]['options'][ $choice ][0];
	}
	return implode( ' · ', $parts );
}

function stateart_print_admin_editor( $catalog, $product, $key, $revision, $profile ) {
	$item   = $catalog['products'][ $product ];
	$values = $profile['costs'] ?? array();
	stateart_print_admin_form( 'save', $product, $key, $revision );
	?>
	<h2><?php echo esc_html( $item['label'][0] ); ?> &middot; <?php echo $key ? 'Edit private draft' : 'New private draft'; ?></h2>
	<?php if ( ! $key && $profile ) : ?>
		<p class="notice notice-warning inline">Costs copied privately. Change at least one specification and review every cost before saving the variation.</p>
	<?php endif; ?>
	<div class="print-grid">
	<?php foreach ( $item['fields'] as $id => $options ) :
		$field    = $catalog['fields'][ $id ];
		$selected = $profile['spec'][ $id ] ?? ( 1 === count( $options ) ? reset( $options ) : '' );
		?>
		<div>
		<?php if ( $key ) : ?>
			<span><?php echo esc_html( $field['label'][0] ); ?></span>
			<strong><?php echo esc_html( $field['options'][ $selected ][0] ); ?></strong>
			<input type="hidden" name="spec[<?php echo esc_attr( $id ); ?>]" value="<?php echo esc_attr( $selected ); ?>">
		<?php else : ?>
			<label for="spec-<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'][0] ); ?></label>
			<select id="spec-<?php echo esc_attr( $id ); ?>" name="spec[<?php echo esc_attr( $id ); ?>]" required>
				<option value="">Choose an option</option>
				<?php foreach ( $options as $option ) : ?>
					<option value="<?php echo esc_attr( $option ); ?>" <?php selected( $selected, $option ); ?>><?php echo esc_html( $field['options'][ $option ][0] ); ?></option>
				<?php endforeach; ?>
			</select>
		<?php endif; ?>
		</div>
	<?php endforeach; ?>
	</div>
	<?php if ( $key ) : ?>
		<p><a href="<?php echo esc_url( stateart_print_admin_url( array( 'variation' => $key ) ) ); ?>">Create a variation from saved costs</a></p>
	<?php endif; ?>
	<h3>Private costs in PKR</h3>
	<p>Enter a positive paper or printing cost. Blank fields count as zero. Setup and plates repeat for each design. Enter unit costs for one finished <?php echo esc_html( $item['unit'][0] ); ?>.</p>
	<div class="print-grid">
	<?php foreach ( stateart_print_cost_fields() as $id => $field ) :
		$percent = in_array( $id, array( 'waste', 'markup' ), true ) || 0 === strpos( $id, 'discount' );
		$step    = 'plates' === $id ? '1' : ( $percent ? '0.01' : '0.0001' );
		if ( 'discount500' === $id ) : ?>
			</div><h3>Quantity discounts</h3>
			<p>Apply discounts to variable costs by copies per design. Enter the same or a higher percentage at each larger quantity. All discounts must stay below 100%.</p>
			<div class="print-grid">
		<?php endif; ?>
		<div>
			<label for="cost-<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field[0] ); ?></label>
			<input id="cost-<?php echo esc_attr( $id ); ?>" name="costs[<?php echo esc_attr( $id ); ?>]" type="number"
				min="0" max="<?php echo esc_attr( $field[2] ); ?>" step="<?php echo esc_attr( $step ); ?>"
				value="<?php echo esc_attr( $values[ $id ] ?? '' ); ?>"
				inputmode="<?php echo 'plates' === $id ? 'numeric' : 'decimal'; ?>" aria-describedby="help-<?php echo esc_attr( $id ); ?>">
			<p id="help-<?php echo esc_attr( $id ); ?>" class="description"><?php echo esc_html( $field[1] ); ?></p>
		</div>
	<?php endforeach; ?>
	</div>
	<p><button type="submit" class="button button-primary">Save private draft</button></p>
	</form>
	<?php
}

function stateart_print_admin_review( $draft, $live, $key, $revision, $query ) {
	$product = ( $draft ?? $live )['product'];
	$designs = stateart_print_admin_value( $query, 'designs' );
	$copies  = stateart_print_admin_value( $query, 'copies' );
	$designs = '' === $designs ? '1' : $designs;
	$copies  = '' === $copies ? '500' : $copies;
	?>
	<h2>Review saved prices</h2>
	<p>Compare totals in PKR. Each design qualifies for a discount separately. Editing the draft leaves the published price unchanged until you publish again.</p>
	<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
		<input type="hidden" name="page" value="stateart-print-pricing">
		<input type="hidden" name="key" value="<?php echo esc_attr( $key ); ?>">
		<div class="print-row">
			<label>Designs <input type="number" name="designs" min="1" max="1000000" step="1" value="<?php echo esc_attr( $designs ); ?>" required></label>
			<label>Copies per design <input type="number" name="copies" min="1" max="1000000" step="1" value="<?php echo esc_attr( $copies ); ?>" required></label>
			<button type="submit" class="button">Compare saved prices</button>
		</div>
	</form>
	<?php
	if ( ! stateart_print_calculate( ( $draft ?? $live )['costs'], $designs, $copies ) ) {
		echo '<p role="alert">Check that the total quantity is between 1 and 1,000,000 and that the total price is within the calculator limits.</p>';
		return;
	}
	$designs = (int) $designs;
	$copies  = (int) $copies;
	$rows    = stateart_print_comparisons( $product, $copies );
	?>
	<div class="print-table" tabindex="0" role="region" aria-label="Saved price comparison">
	<table class="widefat striped">
		<thead><tr><th scope="col">Copies per design</th><th scope="col">Total quantity</th><th scope="col">Draft per unit</th><th scope="col">Draft total</th><th scope="col">Published total</th></tr></thead>
		<tbody>
		<?php foreach ( $rows as $count ) :
			$price   = $draft ? stateart_print_calculate( $draft['costs'], $designs, $count ) : false;
			$current = $live ? stateart_print_calculate( $live['costs'], $designs, $count ) : false;
			if ( ! $price && ! $current ) continue;
			?>
			<tr>
				<th scope="row"><?php echo esc_html( number_format( $count ) ); ?></th>
				<td><?php echo esc_html( number_format( $price['quantity'] ?? $current['quantity'] ) ); ?></td>
				<td><?php echo $price ? esc_html( number_format( $price['unit'], 2 ) ) : '—'; ?></td>
				<td><strong><?php echo $price ? esc_html( number_format( $price['total'], 2 ) ) : '—'; ?></strong></td>
				<td><?php echo $current ? esc_html( number_format( $current['total'], 2 ) ) : '—'; ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	</div>
	<?php if ( $draft && $draft !== $live ) :
		stateart_print_admin_form( 'publish', $product, $key, $revision ); ?>
		<p><label><input type="checkbox" name="checked" value="1" required> I approve the saved draft totals for customer estimates for this specification.</label></p>
		<button class="button button-primary" type="submit">Publish saved prices</button></form>
	<?php elseif ( $live ) : ?>
		<p>This specification is published.</p>
	<?php endif;
	if ( $live ) :
		stateart_print_admin_form( 'hide', $product, $key, $revision ); ?>
		<p><label><input type="checkbox" name="checked" value="1" required> Stop showing public estimates for this specification and keep the draft.</label></p>
		<button class="button" type="submit">Unpublish prices</button></form>
	<?php endif;
}

function stateart_print_admin_screen() {
	if ( ! current_user_can( 'manage_options' ) ) return;
	$catalog   = stateart_print_catalog();
	$data      = stateart_print_admin_data();
	$revision  = stateart_print_admin_revision( $data );
	$query     = wp_unslash( $_GET );
	$key       = stateart_print_admin_value( $query, 'key' );
	$variation = stateart_print_admin_value( $query, 'variation' );
	$product   = stateart_print_admin_value( $query, 'product' );
	$profiles  = $data['draft'] + $data['live'];
	$source    = $key ?: $variation;
	$profile   = $profiles[ $source ] ?? null;
	if ( $source ) {
		if ( ! $profile || $source !== stateart_print_key( $profile['product'], $profile['spec'] ) ) {
			wp_die( 'This print profile is unavailable. Open a current profile from the Print Pricing page.' );
		}
		$product = $profile['product'];
	}
	$messages = array(
		'save'    => 'Private draft saved. Review its prices below before publishing.',
		'publish' => 'Prices published for this specification.',
		'hide'    => 'Public estimates turned off for this specification.',
	);
	$result = stateart_print_admin_value( $query, 'result' );
	?>
	<div id="stateart-print-pricing" class="wrap">
	<style>
	#stateart-print-pricing {max-width:1060px}
	#stateart-print-pricing section {background:white; border:1px solid #c3c4c7; margin-block:16px; padding:0 20px 16px; overflow-wrap:anywhere}
	#stateart-print-pricing .print-row {display:flex; flex-wrap:wrap; gap:12px; align-items:end}
	#stateart-print-pricing .print-grid {display:grid; grid-template-columns:repeat(auto-fit,minmax(min(210px,100%),1fr)); gap:18px 14px; margin-top:16px}
	#stateart-print-pricing .print-grid strong {display:block}
	#stateart-print-pricing :is(select,input[type=number]) {display:block; max-width:100%; margin:4px 0 0; box-sizing:border-box}
	#stateart-print-pricing .print-grid :is(input,select) {width:100%}
	#stateart-print-pricing .print-row label {max-width:100%}
	#stateart-print-pricing .print-table {overflow:auto; margin-top:16px}
	#stateart-print-pricing table {min-width:560px}
	#stateart-print-pricing th {font-weight:600}
	#stateart-print-pricing td a {display:inline-block; padding:4px; margin-inline-end:6px}
	#stateart-print-pricing .button {white-space:normal; height:auto}
	</style>
	<h1>Print Pricing</h1>
	<p>Only published profiles supply Stateart prices. Other combinations can show a labelled sample estimate. General printing rates do not apply to individual products. Costs stay private.</p>
	<?php if ( isset( $messages[ $result ] ) ) : ?>
		<div class="notice notice-success inline" role="status"><p><?php echo esc_html( $messages[ $result ] ); ?></p></div>
	<?php endif; ?>
	<form class="print-row" method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
		<input type="hidden" name="page" value="stateart-print-pricing">
		<label>Product
			<select name="product" required>
				<option value="">Choose a product</option>
				<?php foreach ( $catalog['products'] as $id => $item ) : ?>
					<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $product, $id ); ?>><?php echo esc_html( $item['label'][0] ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<button class="button" type="submit">Start new profile</button>
		<?php if ( $profiles ) : ?><a href="#print-profiles">View saved profiles</a><?php endif; ?>
	</form>
	<?php if ( isset( $catalog['products'][ $product ] ) ) : ?>
		<section><?php stateart_print_admin_editor( $catalog, $product, $key, $revision, $profile ); ?></section>
		<?php if ( $key ) : ?>
			<section id="print-review">
				<?php stateart_print_admin_review( $data['draft'][ $key ] ?? null, $data['live'][ $key ] ?? null, $key, $revision, $query ); ?>
			</section>
			<p role="status" id="print-unsaved"></p>
		<?php endif; ?>
		<script>
		(() => {
			const editor = document.getElementById('stateart-print-save');
			const review = document.getElementById('print-review');
			const message = document.getElementById('print-unsaved');
			const cost = id => document.getElementById('cost-' + id);
			const fields = Array.from(editor.querySelectorAll('input[type=number]'));
			const changed = () => {
				const paper = cost('paper'), press = cost('press');
				paper.setCustomValidity(+paper.value > 0 || +press.value > 0 ? '' : 'Enter a paper or printing cost greater than zero.');
				const tiers = ['discount500', 'discount1000', 'discount5000'].map(cost);
				for (let i = 1; i < tiers.length; i++) {
					tiers[i].setCustomValidity(+tiers[i].value < +tiers[i - 1].value ? 'Enter at least the preceding discount.' : '');
				}
				if (review) {
					const dirty = fields.some(input => input.value !== input.defaultValue || input.validity.badInput);
					review.hidden = dirty;
					message.textContent = dirty ? 'Save your edits before comparing or publishing prices.' : '';
				}
			};
			editor.addEventListener('input', changed);
			window.addEventListener('pageshow', changed);
			changed();
		})();
		</script>
	<?php endif; ?>
	<section id="print-profiles">
	<h2>Saved profiles</h2>
	<?php if ( ! $profiles ) : ?>
		<p>No profiles yet. Choose a product above to enter its costs.</p>
	<?php else : ?>
		<div class="print-table" tabindex="0" role="region" aria-label="Saved profiles">
		<table class="widefat striped">
		<thead><tr><th scope="col">Product</th><th scope="col">Specification</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead>
		<tbody>
		<?php foreach ( $profiles as $id => $record ) :
			if ( $id !== stateart_print_key( $record['product'], $record['spec'] ) ) continue;
			$label  = $catalog['products'][ $record['product'] ]['label'][0];
			$spec   = stateart_print_admin_describe( $catalog, $record );
			$status = ! isset( $data['live'][ $id ] ) ? 'Private draft' : ( $record === $data['live'][ $id ] ? 'Published' : 'Published with pending edits' );
			?>
			<tr>
				<th scope="row"><?php echo esc_html( $label ); ?></th>
				<td><?php echo esc_html( $spec ); ?></td>
				<td><?php echo esc_html( $status ); ?></td>
				<td>
					<a href="<?php echo esc_url( stateart_print_admin_url( array( 'key' => $id ) ) ); ?>" aria-label="<?php echo esc_attr( 'Edit ' . $label . ' ' . $spec ); ?>">Edit</a>
					<a href="<?php echo esc_url( stateart_print_admin_url( array( 'variation' => $id ) ) ); ?>" aria-label="<?php echo esc_attr( 'Create variation of ' . $label . ' ' . $spec ); ?>">Create variation</a>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
		</table>
		</div>
	<?php endif; ?>
	</section>
	</div>
	<?php
}
