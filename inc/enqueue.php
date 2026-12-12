<?php

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'northline_enqueue_scripts' );

function northline_enqueue_scripts(): void {
	$css = '/assets/css/main.css';
	$js  = '/assets/js/main.js';

	wp_enqueue_style( 'northline-style',
		get_template_directory_uri() . $css,
		[],
		filemtime( get_template_directory() . $css ) );

	wp_enqueue_script(
		'northline-main',
		get_template_directory_uri() . $js,
		[],
		filemtime( get_template_directory() . $js ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	northline_enqueue_fonts();
}


add_action( 'enqueue_block_assets', 'northline_enqueue_editor_assets' );

function northline_enqueue_editor_assets(): void {
	// On the front end styles are already loaded via wp_enqueue_scripts
	if ( ! is_admin() ) {
		return;
	}

	$css = '/assets/css/main.css';

	wp_enqueue_style(
		'northline-editor',
		get_template_directory_uri() . $css,
		[],
		filemtime( get_template_directory() . $css )
	);

	northline_enqueue_fonts();
}


function northline_enqueue_fonts(): void {
	wp_enqueue_style(
		'northline-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@600;700;800&display=swap',
		[],
		null
	);
}
