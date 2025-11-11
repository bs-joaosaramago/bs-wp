<?php
/**
 * Custom functions that act independently of the tm-content-builder plugin.
 *
 * @package Roox
 */

add_action( 'tm_builder_load_user_modules', 'roox_builder_load_user_modules' );

function roox_builder_load_user_modules( $modules_loader ) {

	$modules = array(
		'Tm_Builder_Module_Link_Box' => trailingslashit( ROOX_THEME_DIR ) . 'builder/modules/class-builder-module-link-box.php',
		'Roox_Builder_Custom_Module_Slider_Item' => trailingslashit( ROOX_THEME_DIR ) . 'builder/modules/class-roox-builder-module-slider-item.php',
	);

	foreach( $modules as $className => $path ) {
		include $path;
		$modules_loader->add_module( $className, $path );
	}
}