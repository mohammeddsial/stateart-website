<?php
/** Estimator attachments. Flex and SMD originals stay in Desk, separate from gift email attachments. */
defined( 'ABSPATH' ) || exit;

add_filter(
	'rest_request_before_callbacks',
	static function ( $response, $handler, $request ) {
		$files = $request->get_file_params();
		$file  = $files['quote-design'] ?? null;
		if ( is_wp_error( $response ) || ! $file || UPLOAD_ERR_NO_FILE === ( $file['error'] ?? null ) ) {
			return $response;
		}
		$route = $request->get_route();
		$cf7   = '/contact-form-7/v1/contact-forms/' . stateart_cf7_id() . '/feedback' === $route;
		if ( ! $cf7 && '/stateart/v1/brief' !== $route ) {
			return $response;
		}
		$body   = $request->get_body_params();
		$result = apply_filters( 'stateart_prepare_client_design', false, $file, $body[ $cf7 ? 'your-services' : 'services' ] ?? '', $request );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		return true === $result ? $response : new WP_Error( 'design_unavailable', 'Cannot attach this design right now.', array( 'status' => 503 ) );
	},
	10,
	3
);

function stateart_gift_attachment( $files, $services ) {
	$file = $files['gift-design'] ?? null;
	if ( ! $file || UPLOAD_ERR_NO_FILE === ( $file['error'] ?? null ) ) {
		return array();
	}
	$error = new WP_Error( 'invalid_gift_design', 'Choose one PDF, JPG or PNG design up to 5 MB.', array( 'status' => 400 ) );
	$tmp   = $file['tmp_name'] ?? '';
	if ( UPLOAD_ERR_OK !== ( $file['error'] ?? null ) || ! is_string( $tmp ) || ! is_uploaded_file( $tmp )
		|| ! is_string( $file['name'] ?? null ) || ! is_string( $services )
		|| ! in_array( 'Corporate gifts & awards', array_map( 'trim', explode( ',', $services ) ), true )
		|| ! filesize( $tmp ) || filesize( $tmp ) > 5 * MB_IN_BYTES ) {
		return $error;
	}
	$name = sanitize_file_name( $file['name'] );
	$ext  = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
	if ( 'pdf' === $ext ) {
		if ( '%PDF-' !== file_get_contents( $tmp, false, null, 0, 5 ) ||
			false === strpos( file_get_contents( $tmp, false, null, max( 0, filesize( $tmp ) - 1024 ) ), '%%EOF' ) ) {
			return $error;
		}
	} else {
		$types = array( 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png' );
		// A truncated upload can raise an image parser notice before the REST response.
		$image = isset( $types[ $ext ] ) ? @wp_getimagesize( $tmp ) : false;
		if ( ! $image || $types[ $ext ] !== $image['mime'] ) {
			return $error;
		}
	}
	return array( $name => $tmp );
}

// Check the original upload before CF7 moves it into its temporary directory.
add_filter(
	'rest_request_before_callbacks',
	static function ( $response, $handler, $request ) {
		$files = $request->get_file_params();
		if ( ! isset( $files['gift-design'] ) || is_wp_error( $response ) ||
			'/contact-form-7/v1/contact-forms/' . stateart_cf7_id() . '/feedback' !== $request->get_route() ) {
			return $response;
		}
		$design = stateart_gift_attachment( $files, $request->get_param( 'your-services' ) );
		return is_wp_error( $design ) ? $design : $response;
	},
	10,
	3
);

// Configure the active form at request time. Preserve the saved form and the customer receipt.
add_filter(
	'wpcf7_contact_form_properties',
	static function ( $properties, $form ) {
		if ( ! defined( 'REST_REQUEST' ) || ! REST_REQUEST || ! isset( $_FILES['gift-design'] )
			|| ! $form->id() || (int) $form->id() !== stateart_cf7_id() ) {
			return $properties;
		}
		if ( false === strpos( $properties['form'], '[file gift-design ' ) ) {
			$properties['form'] .= "\n[file gift-design filetypes:pdf|jpg|jpeg|png limit:5mb]";
		}
		if ( false === strpos( $properties['mail']['attachments'] ?? '', '[gift-design]' ) ) {
			$properties['mail']['attachments'] = trim( ( $properties['mail']['attachments'] ?? '' ) . "\n[gift-design]" );
		}
		return $properties;
	},
	10,
	2
);
