<?php defined( 'ABSPATH' ) || exit;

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
}

add_action( 'wp_head', 'northline_preload_fonts', 1 );
function northline_preload_fonts(): void {
	$fonts = [ 'inter-latin-wght-normal.woff2', 'manrope-latin-wght-normal.woff2' ];

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/assets/fonts/' . $font )
		);
	}
}
