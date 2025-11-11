<?php
/**
 * Template part for top panel in header.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Roox
 */

// Don't show top panel if all elements are disabled.
if ( ! roox_is_top_panel_visible() ) {
	return;
} ?>

<div class="top-panel invert">
	<div <?php echo roox_get_container_classes( array( 'top-panel__wrap container' ), 'header' ); ?>>
		<div class="top_panel_head"><?php
			roox_top_message( '<div class="top-panel__message">%s</div>' );
			roox_social_list( 'header' );
		?>
	<div id="Btn_linkedinFollow" ><script src="https://platform.linkedin.com/in.js" type="text/javascript"> lang: en_US</script>	
	 <script type="IN/FollowCompany" data-id="239050"></script></div>
	</div>
	

		<div class="top_panel_bottom"><?php
			roox_top_menu();
			roox_top_search( '<div class="top-panel__search">%s</div>' );
		?></div>
	</div>
</div><!-- .top-panel -->
<script>
jQuery(function() {
	jQuery("#Btn_linkedinFollow").appendTo(".top-panel .social-list");
	jQuery(".top-panel .social-list__items").css("display","none");
});
</script>