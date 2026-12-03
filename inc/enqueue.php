<?php

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'northline_enqueue_scripts' );

function northline_enqueue_scripts(): void {
	$css = '/assets/css/main.css';

	wp_enqueue_style( 'northline-style',
		get_template_directory_uri() . $css,
		[],
		filemtime( get_template_directory() . $css ) );
}
