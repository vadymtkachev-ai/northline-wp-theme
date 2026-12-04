<?php defined( 'ABSPATH' ) || exit;

add_action( 'acf/init', 'northline_acf_init' );

function northline_acf_init(): void {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page( [
		'page_title' => __( 'Theme Settings', 'northline' ),
		'menu_title' => __( 'Theme Settings', 'northline' ),
		'menu_slug'  => 'theme-settings',
		'capability' => 'manage_options',
		'redirect'   => false,
		'icon_url'   => 'dashicons-admin-generic',
		'autoload'   => true,
	] );
}


function northline_option( string $group ): array {
	if ( ! function_exists( 'get_field' ) ) {
		return [];
	}

	static $cache = [];

	if ( ! isset( $cache[ $group ] ) ) {
		$cache[ $group ] = get_field( $group, 'option' ) ?: [];
	}

	return $cache[ $group ];
}
