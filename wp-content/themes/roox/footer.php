<?php

/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Roox
 */

?>

</div><!-- #content -->

<footer id="colophon" <?php roox_footer_class() ?> role="contentinfo">
	<?php get_template_part('template-parts/footer/layout', get_theme_mod('footer_layout_type')); ?>
</footer><!-- #colophon -->
</div><!-- #page -->
<script>
	jQuery('.Xpress_link  .tm_pb_main_blurb_image').prependTo(jQuery('.Xpress_link  .desc_linkbox'));
	jQuery('.lms_link  .tm_pb_main_blurb_image').prependTo(jQuery('.lms_link  .desc_linkbox'));
</script>
<script type="text/javascript" async src="https://d335luupugsy2.cloudfront.net/js/loader-scripts/841cca41-ec10-47d6-8910-c5a5d4836391-loader.js"></script>

<?php wp_footer(); ?>
<script type="text/javascript">
	_linkedin_partner_id = "361090";
	window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
	window._linkedin_data_partner_ids.push(_linkedin_partner_id);
</script>
<script type="text/javascript">
	(function() {
		var s = document.getElementsByTagName("script")[0];
		var b = document.createElement("script");
		b.type = "text/javascript";
		b.async = true;
		b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
		s.parentNode.insertBefore(b, s);
	})();
</script> <noscript> <img height="1" width="1" style="display:none;" alt="" src="https://px.ads.linkedin.com/collect/?pid=361090&fmt=gif" /> </noscript>


</body>

</html>