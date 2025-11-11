<?php
/**
 * The header for our theme.
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Roox
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
<!-- Global site tag (gtag.js) - Google Ads: 847983883 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-847983883"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-847983883');
</script>

<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    
<?php roox_get_page_preloader(); ?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'roox' ); ?></a>
	<header id="masthead" <?php roox_header_class(); ?> role="banner">
		<?php roox_ads_header(); ?>
		<?php get_template_part( 'template-parts/header/top-panel' ); ?>
		<div <?php roox_header_container_class(); ?>>
			<div <?php echo roox_get_container_classes( array( 'header-container_wrap container' ) ); ?>>
				<?php get_template_part( 'template-parts/header/layout', get_theme_mod( 'header_layout_type' ) ); ?>
			</div>
		</div><!-- .header-container -->
	</header><!-- #masthead -->


    
	<div id="content" <?php roox_content_class(); ?>>
	   
