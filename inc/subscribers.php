<?php
/** Optional email updates. Store consent with the private brief, never as a WordPress login. */
defined( 'ABSPATH' ) || exit;

function stateart_email_opt_in( $id, $value ) {
	if ( 'yes' !== $value || 'sa_brief' !== get_post_type( $id ) || 'private' !== get_post_status( $id ) ) return;
	$email = get_post_meta( $id, 'sa_brief_email', true );
	if ( ! is_email( $email ) ) return;
	add_post_meta( $id, '_sa_updates_v1', gmdate( 'Y-m-d H:i:s' ), true );
}

// Each address appears once. Keep consent separate from the latest brief details.
function stateart_brief_clients() {
	global $wpdb;
	$sql = "SELECT LOWER(e.meta_value) AS email, MAX(p.ID) AS brief_id, MAX(c.meta_value) AS opted_in, COUNT(DISTINCT p.ID) AS briefs
		FROM {$wpdb->posts} p
		JOIN {$wpdb->postmeta} e ON e.post_id=p.ID AND e.meta_key='sa_brief_email'
		LEFT JOIN {$wpdb->postmeta} c ON c.post_id=p.ID AND c.meta_key='_sa_updates_v1'
		WHERE p.post_type='sa_brief' AND p.post_status='private' AND e.meta_value <> ''
		GROUP BY LOWER(e.meta_value) ORDER BY brief_id DESC, email";
	$rows = $wpdb->get_results( $sql );
	foreach ( $rows as $row ) {
		$id = (int) $row->brief_id;
		$post = get_post( $id );
		$row->name = get_post_meta( $id, 'sa_brief_name', true );
		if ( ! $row->name && preg_match( '/^Name: ([^\r\n]+)/', $post->post_content, $match ) ) {
			$row->name = sanitize_text_field( $match[1] );
		}
		$row->phone = get_post_meta( $id, 'sa_brief_phone', true );
		$row->city = get_post_meta( $id, 'sa_brief_city', true );
		$row->services = get_post_meta( $id, 'sa_brief_services', true );
		$row->date = $post->post_date_gmt;
	}
	return $rows;
}

function stateart_remove_email_subscriber( $id ) {
	global $wpdb;
	if ( 'sa_brief' !== get_post_type( $id ) ) return;
	$email = get_post_meta( $id, 'sa_brief_email', true );
	if ( ! is_email( $email ) ) return;
	// Include trashed briefs so restoring one cannot restore withdrawn consent.
	$ids = $wpdb->get_col( $wpdb->prepare(
		"SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} e ON p.ID=e.post_id
		 WHERE p.post_type='sa_brief' AND e.meta_key='sa_brief_email' AND LOWER(e.meta_value)=LOWER(%s)", $email
	) );
	foreach ( $ids as $brief ) delete_post_meta( $brief, '_sa_updates_v1' );
}

add_action( 'admin_menu', static function () {
	add_submenu_page( 'edit.php?post_type=sa_brief', 'Client list', 'Client list', 'manage_options', 'sa-subscribers', 'stateart_email_subscribers_page' );
} );

function stateart_email_subscribers_page() {
	if ( ! current_user_can( 'manage_options' ) ) return;
	$rows = stateart_brief_clients();
	?>
	<div class="wrap">
		<h1>Client list (<?php echo count( $rows ); ?>)</h1>
		<p>One record per email, using the latest private brief. Only clients marked Subscribed requested Stateart news and offers. Unsubscribing keeps their briefs.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="sa_email_list">
			<?php wp_nonce_field( 'sa_email_list' ); ?>
			<p><button class="button button-primary" name="export_csv" value="all">All clients CSV</button> <button class="button" name="export_csv" value="subscribers">Subscribers only CSV</button></p>
			<table class="widefat striped">
				<thead><tr><th>Client</th><th>Contact</th><th>Latest services</th><th>Latest brief (UTC)</th><th>Subscription</th></tr></thead>
				<tbody>
				<?php if ( ! $rows ) : ?><tr><td colspan="5">No clients yet.</td></tr><?php endif; ?>
				<?php foreach ( $rows as $row ) : ?>
					<tr>
						<td><?php echo esc_html( $row->name ); ?><br><?php echo esc_html( $row->city ); ?></td>
						<td><?php echo esc_html( $row->email ); ?><br><?php echo esc_html( $row->phone ); ?></td>
						<td><?php echo esc_html( $row->services ); ?></td>
						<td><a href="<?php echo esc_url( get_edit_post_link( $row->brief_id ) ); ?>">SA-<?php echo (int) $row->brief_id; ?></a><br><?php echo esc_html( $row->date ); ?><br>Briefs (<?php echo (int) $row->briefs; ?>)</td>
						<td><?php if ( $row->opted_in ) : ?>Subscribed<br><?php echo esc_html( $row->opted_in ); ?> UTC<br><button class="button" name="remove_id" value="<?php echo (int) $row->brief_id; ?>">Unsubscribe</button><?php else : ?>Not subscribed<?php endif; ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</form>
	</div>
	<?php
}

add_action( 'admin_post_sa_email_list', static function () {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Access denied.', '', array( 'response' => 403 ) );
	check_admin_referer( 'sa_email_list' );
	if ( isset( $_POST['remove_id'] ) ) {
		stateart_remove_email_subscriber( absint( $_POST['remove_id'] ) );
		wp_safe_redirect( admin_url( 'edit.php?post_type=sa_brief&page=sa-subscribers' ) );
		exit;
	}
	$subscribers_only = 'subscribers' === ( $_POST['export_csv'] ?? '' );
	if ( ! $subscribers_only && 'all' !== ( $_POST['export_csv'] ?? '' ) ) wp_die( 'Select an action.' );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=UTF-8' );
	header( 'Content-Disposition: attachment; filename="stateart-' . ( $subscribers_only ? 'subscribers' : 'clients' ) . '.csv"' );
	$file = fopen( 'php://output', 'w' );
	fputcsv( $file, array( 'Name', 'Email', 'Phone', 'City', 'Latest services', 'Brief', 'Brief date (UTC)', 'Brief count', 'Email subscription', 'Opted in (UTC)' ), ',', '"', '' );
	foreach ( stateart_brief_clients() as $row ) {
		if ( $subscribers_only && ! $row->opted_in ) continue;
		$values = array( $row->name, $row->email, $row->phone, $row->city, $row->services,
			'SA-' . (int) $row->brief_id, $row->date, $row->briefs,
			$row->opted_in ? 'Subscribed' : 'Not subscribed', $row->opted_in ?? '' );
		foreach ( $values as $key => $value ) {
			if ( preg_match( '/^[\s=+@-]/', $value ) ) $values[ $key ] = "'" . $value;
		}
		fputcsv( $file, $values, ',', '"', '' );
	}
	fclose( $file );
	exit;
} );
