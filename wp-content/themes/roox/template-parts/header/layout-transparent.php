<?php
/**
 * Template part for centered transparent Header layout.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Roox
 */
?>

<div class="header-container__flex">
	<div class="site-branding">
		<?php roox_header_logo() ?>
		<?php roox_site_description(); ?>
	</div>
	<?php roox_main_menu(); ?>
	<?php roox_top_header_right( '%s' ); ?>
</div>
