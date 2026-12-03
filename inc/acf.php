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
	] );
}
