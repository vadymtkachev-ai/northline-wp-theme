<?php

defined( 'ABSPATH' ) || exit;

// Same handler for guests (nopriv) and logged-in users
add_action( 'admin_post_nopriv_northline_quote', 'northline_handle_quote' );
add_action( 'admin_post_northline_quote', 'northline_handle_quote' );

/**
 * Allowed freight types: value => label. Used in the form and for validation.
 */
function northline_freight_types(): array {
	return [
		'ftl'          => 'Full Truckload (FTL)',
		'ltl'          => 'Less-Than-Truckload (LTL)',
		'refrigerated' => 'Refrigerated',
		'expedited'    => 'Expedited',
		'other'        => 'Not sure / Other',
	];
}

function northline_quote_redirect( string $status ): never {
	$url = remove_query_arg( 'quote', wp_get_referer() ?: home_url( '/' ) );

	wp_safe_redirect( add_query_arg( 'quote', $status, $url ) . '#quote' );
	exit;
}

function northline_handle_quote(): void {
	// 1. Nonce: the request really came from our form
	$nonce = sanitize_text_field( wp_unslash( $_POST['nl_quote_nonce'] ?? '' ) );

	if ( ! wp_verify_nonce( $nonce, 'northline_quote' ) ) {
		northline_quote_redirect( 'error' );
	}

	// 2. Honeypot: humans don't see this field, bots fill it
	if ( ! empty( $_POST['nl_website'] ) ) {
		northline_quote_redirect( 'success' ); // pretend success, send nothing
	}

	// 3. Sanitize
	$data = [
		'name'         => sanitize_text_field( wp_unslash( $_POST['nl_name'] ?? '' ) ),
		'email'        => sanitize_email( wp_unslash( $_POST['nl_email'] ?? '' ) ),
		'phone'        => sanitize_text_field( wp_unslash( $_POST['nl_phone'] ?? '' ) ),
		'pickup_zip'   => sanitize_text_field( wp_unslash( $_POST['nl_pickup_zip'] ?? '' ) ),
		'delivery_zip' => sanitize_text_field( wp_unslash( $_POST['nl_delivery_zip'] ?? '' ) ),
		'freight_type' => sanitize_key( wp_unslash( $_POST['nl_freight_type'] ?? '' ) ),
		'message'      => sanitize_textarea_field( wp_unslash( $_POST['nl_message'] ?? '' ) ),
	];

	$types = northline_freight_types();

	// 4. Validate (never trust browser validation alone)
	$is_valid = '' !== $data['name']
	            && is_email( $data['email'] )
	            && '' !== $data['phone']
	            && preg_match( '/^\d{5}$/', $data['pickup_zip'] )
	            && preg_match( '/^\d{5}$/', $data['delivery_zip'] )
	            && isset( $types[ $data['freight_type'] ] );

	if ( ! $is_valid ) {
		northline_quote_redirect( 'error' );
	}

	// 5. Send email to the address from Theme Settings
	$contacts = northline_option( 'contacts' );
	$to       = ! empty( $contacts['email'] ) ? $contacts['email'] : get_option( 'admin_email' );

	$body = implode( "\n", [
		'Name: ' . $data['name'],
		'Email: ' . $data['email'],
		'Phone: ' . $data['phone'],
		'Pickup ZIP: ' . $data['pickup_zip'],
		'Delivery ZIP: ' . $data['delivery_zip'],
		'Freight type: ' . $types[ $data['freight_type'] ],
		'',
		'Details:',
		$data['message'] ?: '—',
	] );

	$sent = wp_mail(
		$to,
		sprintf( 'New quote request from %s', $data['name'] ),
		$body,
		[ sprintf( 'Reply-To: %s <%s>', $data['name'], $data['email'] ) ]
	);

	northline_quote_redirect( $sent ? 'success' : 'error' );
}
