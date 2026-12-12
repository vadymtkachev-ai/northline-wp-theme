<?php

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'northline_setup' );

function northline_setup(): void {
	add_theme_support( 'title-tag' );

	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'script', 'style' ] );

	add_theme_support( 'post-thumbnails' );

	register_nav_menus( [
		'primary'         => esc_html__( 'Primary Menu', 'northline' ),
		'footer_services' => esc_html__( 'Footer Menu Services', 'northline' ),
		'footer_company'  => esc_html__( 'Footer Menu Company', 'northline' ),
	] );

	add_theme_support( 'editor-styles' );

	add_post_type_support( 'page', 'excerpt' );
}

add_filter( 'image_editor_output_format', 'northline_webp_output' );
function northline_webp_output( array $formats ): array {
	$formats['image/jpeg'] = 'image/webp';
	$formats['image/png']  = 'image/webp';

	return $formats;
}
