<?php

defined( 'ABSPATH' ) || exit;


add_action( 'init', 'northline_register_blocks' );

function northline_register_blocks(): void {
	// Path to the folder with all theme blocks
	$blocks_dir = get_template_directory() . '/blocks';

	// Find every subfolder: blocks/hero, blocks/services, ...
	$folders = glob( $blocks_dir . '/*', GLOB_ONLYDIR );

	if ( ! $folders ) {
		return;
	}

	foreach ( $folders as $folder ) {
		// WordPress reads block.json inside the folder and registers the block
		register_block_type( $folder );
	}
}


add_filter( 'allowed_block_types_all', 'northline_allowed_blocks', 10, 2 );

function northline_allowed_blocks( bool|array $allowed_blocks, WP_Block_Editor_Context $editor_context ): bool|array {

	if ( empty( $editor_context->post ) ) {
		return $allowed_blocks;
	}

	if ( $editor_context->post->ID === (int) get_option( 'page_on_front' ) ) {
		return [
			'northline/hero',
			'northline/quote',
			'northline/services',
			'northline/stats',
			'northline/testimonials',
			'northline/why-choose-us',
		];
	}

	return $allowed_blocks;
}
