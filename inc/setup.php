<?php

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'northline_setup' );

function northline_setup(): void {
	add_theme_support( 'title-tag' );

	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'script', 'style' ] );

	add_theme_support( 'post-thumbnails' );

	register_nav_menus( [
		'primary' => esc_html__( 'Primary Menu', 'northline' ),
		'footer'  => esc_html__( 'Footer Menu', 'northline' ),
	] );
}
