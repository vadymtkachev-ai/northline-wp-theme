<?php

defined( 'ABSPATH' ) || exit;

add_filter( 'nav_menu_link_attributes', 'northline_nav_menu_link_attributes', 10, 4 );

function northline_nav_menu_link_attributes( array $atts, WP_Post $menu_item, stdClass $args, int $depth ): array {

	if ( ! empty( $args->link_class ) ) {
		$atts['class'] = trim( ( $atts['class'] ?? '' ) . ' ' . $args->link_class );
	}

	return $atts;
}


add_filter( 'nav_menu_item_id', '__return_empty_string' );
