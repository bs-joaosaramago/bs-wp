<?php
/**
 * Thumbnails configuration.
 *
 * @package Roox
 */

add_action( 'after_setup_theme', 'roox_register_image_sizes', 5 );
function roox_register_image_sizes() {
	set_post_thumbnail_size( 370, 230, true );

	// Registers a new image sizes.
	add_image_size( 'roox-thumb-xs', 135, 135, true );
	add_image_size( 'roox-thumb-s', 150, 150, true );
	add_image_size( 'roox-thumb-387-412', 387, 412, true );
	add_image_size( 'roox-thumb-m', 400, 400, true );
	add_image_size( 'roox-thumb-536-282', 536, 282, true );
	add_image_size( 'roox-thumb-536-404', 536, 404, true );
	add_image_size( 'roox-thumb-536-412', 536, 412, true );
	add_image_size( 'roox-thumb-834-444', 834, 444, true );
	add_image_size( 'roox-thumb-l', 1728, 787, true );
	add_image_size( 'roox-thumb-xl', 1920, 1080, true );
	add_image_size( 'roox-author-avatar', 512, 512, true );

	add_image_size( 'roox-thumb-240-100', 240, 100, true );
	add_image_size( 'roox-thumb-560-350', 560, 350, true );
}