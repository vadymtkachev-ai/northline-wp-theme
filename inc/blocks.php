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
