<?php
/**
 * The template for displaying the default footer layout.
 *
 * @package Roox
 */
?>

<?php
if ( get_theme_mod( 'footer_widget_area_visibility', roox_theme()->customizer->get_default( 'footer_widget_area_visibility' ) ) ) {
	?>
	<div class="footer-area-wrap invert">
		<div class="container">
			<?php do_action( 'roox_render_widget_area', 'footer-area' ); ?>
		</div>
	</div>
	<?php
} ?>

<div class="footer-container">
	<div <?php echo roox_get_container_classes( array( 'site-info' ), 'footer' ); ?>>
		<div class="container">
			<div class="site-info__flex">
				<?php roox_footer_logo(); ?>
				<div class="site-info__mid-box"><?php
					roox_footer_copyright();
					roox_footer_menu();
				?></div>
				<?php roox_social_list( 'footer' ); ?>
			</div>
		</div>
	</div><!-- .site-info -->
</div><!-- .container -->
