<?php
/** Only advertise a destination once the business has confirmed it. */
defined( 'ABSPATH' ) || exit;
function stateart_reviews_ready() {
	$page = get_page_by_path( 'reviews' );
	return $page && 'publish' === $page->post_status && ! $page->post_password;
}
function stateart_google_review_url( $value ) {
	if ( ! is_string( $value ) ) return '';
	$value = trim( $value );
	// A Google "Get more reviews" link, never a general Maps search or a third-party redirect.
	if ( ! preg_match( '~^https://(?:g\.page/r/[A-Za-z0-9_-]+/review/?|search\.google\.com/local/writereview\?placeid=[A-Za-z0-9_-]+)$~D', $value ) ) return '';
	return $value;
}
add_action( 'add_meta_boxes_page', static function ( $page ) {
	if ( ! current_user_can( 'manage_options' ) || 'reviews' !== $page->post_name || $page->post_parent ) return;
	add_meta_box( 'stateart-review-links', 'Stateart review links', static function ( $page ) {
		wp_nonce_field( 'stateart-reviews-' . $page->ID, '_sa_reviews' );
		?>
		<p>Clutch is linked to the Stateart profile. Enable other services only after verifying the public pages.</p>
		<p><label>Verified Gulberg-II Google review link
		<input class="widefat" type="url" name="sa_reviews_google" value="<?php echo esc_attr( get_post_meta( $page->ID, '_sa_reviews_google', true ) ); ?>" placeholder="https://g.page/r/…/review"></label></p>
		<label><input type="checkbox" name="sa_reviews_trustpilot" value="1" <?php checked( get_post_meta( $page->ID, '_sa_reviews_trustpilot', true ), '1' ); ?>> The Trustpilot profile for stateart.pk is public</label>
		<?php
	} );
} );
add_action( 'save_post_page', static function ( $id, $page ) {
	if ( 'reviews' !== $page->post_name || $page->post_parent || ! current_user_can( 'manage_options' )
		|| ! current_user_can( 'edit_post', $id ) || empty( $_POST['_sa_reviews'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_sa_reviews'] ) ), 'stateart-reviews-' . $id ) ) return;
	$value = wp_unslash( $_POST['sa_reviews_google'] ?? '' );
	$google = stateart_google_review_url( $value );
	if ( $google || '' === $value ) update_post_meta( $id, '_sa_reviews_google', $google );
	update_post_meta( $id, '_sa_reviews_trustpilot', isset( $_POST['sa_reviews_trustpilot'] ) ? '1' : '0' );
}, 10, 2 );
