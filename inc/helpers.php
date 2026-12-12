<?php defined( 'ABSPATH' ) || exit;

function northline_initials( string $name, int $limit = 2 ): string {
	$words    = preg_split( '/\s+/', trim( $name ), - 1, PREG_SPLIT_NO_EMPTY );
	$initials = '';

	foreach ( array_slice( $words, 0, $limit ) as $word ) {
		$initials .= mb_strtoupper( mb_substr( $word, 0, 1 ) );
	}

	return $initials;
}

function northline_array_filter_recursive( array $data ): array {
	foreach ( $data as $key => $value ) {
		if ( is_array( $value ) ) {
			$value = northline_array_filter_recursive( $value );
		}

		if ( '' === $value || null === $value || [] === $value ) {
			unset( $data[ $key ] );
		} else {
			$data[ $key ] = $value;
		}
	}

	return $data;
}
