<?php
/**
 * Menus configuration.
 *
 * @package Roox
 */

add_action( 'after_setup_theme', 'roox_register_menus', 5 );
function roox_register_menus() {

	// This theme uses wp_nav_menu() in four locations.
	register_nav_menus( array(
		'top'    => esc_html__( 'Top', 'roox' ),
		'main'   => esc_html__( 'Main', 'roox' ),
		'footer' => esc_html__( 'Footer', 'roox' ),
		'social' => esc_html__( 'Social', 'roox' ),
	) );
}
