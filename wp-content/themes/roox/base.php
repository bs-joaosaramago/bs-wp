<?php get_header( roox_template_base() ); ?>


	<?php roox_site_breadcrumbs(); ?>

	<div <?php echo roox_get_container_classes( array( 'site-content_wrap' ), 'content' ); ?>>

		<div class="row">

			<div id="primary" <?php roox_primary_content_class(); ?>>

				<main id="main" class="site-main" role="main">

					<?php include roox_template_path(); ?>

				</main><!-- #main -->


			</div><!-- #primary -->

			<?php get_sidebar(); // Loads the sidebar.php template.  ?>

		</div><!-- .row -->

	</div><!-- .container -->

	<?php do_action( 'roox_render_widget_area', 'after-content-full-width-area' ); ?>

<?php get_footer( roox_template_base() ); ?>
