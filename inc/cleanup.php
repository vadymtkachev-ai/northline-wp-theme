<?php defined( 'ABSPATH' ) || exit;
/**
 * Remove default WordPress output the theme does not need.
 */

/* -------------------------------------------------------------------------
 * Emoji: every modern browser renders emoji natively
 * ---------------------------------------------------------------------- */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

/* -------------------------------------------------------------------------
 * <head> links nobody uses on this site
 * ---------------------------------------------------------------------- */
add_filter( 'the_generator', '__return_empty_string' );         // WP version in <head> and feeds
remove_action( 'wp_head', 'rsd_link' );                          // Really Simple Discovery (old XML-RPC clients)
remove_action( 'wp_head', 'wp_shortlink_wp_head' );              // ?p=123 shortlink
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );     // oEmbed discovery
remove_action( 'wp_head', 'rest_output_link_wp_head' );          // REST API link (the API itself keeps working)

/* -------------------------------------------------------------------------
 * Core styles: not needed by this classic theme
 * ---------------------------------------------------------------------- */
add_action( 'wp_enqueue_scripts', 'northline_dequeue_core_styles', 100 );
function northline_dequeue_core_styles(): void {
	wp_dequeue_style( 'classic-theme-styles' ); // Default button/file block styles for classic themes
	wp_dequeue_style( 'global-styles' );        // CSS generated from theme.json presets

	// The front page is built only from our own blocks, inner pages may use core blocks
	if ( is_front_page() ) {
		wp_dequeue_style( 'wp-block-library' );
	}
}
