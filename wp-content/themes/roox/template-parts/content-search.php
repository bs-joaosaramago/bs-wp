<?php
/**
 * The template part for displaying results in search pages.
 *
 * @package Roox
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'posts-list__item card' ); ?>>

	<?php $utility = roox_utility()->utility; ?>
	<a href="<?php echo get_permalink(); ?>">
	<?php
		if ( has_post_thumbnail() ) { // check if the post Thumbnail
			the_post_thumbnail();
		} else {
			//your default img ?>
			<img src="https://bluescreen.pt/wp-content/uploads/2025/11/default-image.jpeg" />
		<?php }
	?>
	</a>
	<div class="post-list__item-content">

		<?php $cats_visible = roox_is_meta_visible( 'blog_post_categories', 'loop' ) ? 'true' : 'false'; ?>

		<?php $utility->meta_data->get_terms( array(
				'visible' => $cats_visible,
				'type'    => 'category',
				'icon'    => '',
				'before'  => '<div class="post__cats">',
				'after'   => '</div>',
				'echo'    => true,
			) );
		?>
		<header class="entry-header">
			<?php if ( 'post' === get_post_type() ) : ?>

				<div class="entry-meta">
					<?php $author_visible = roox_is_meta_visible( 'blog_post_author', 'loop' ) ? 'true' : 'false'; ?>
					<?php $utility->meta_data->get_author( array(
							'visible' => $author_visible,
							'class'   => 'posted-by__author',
							'prefix'  => esc_html__( 'by ', 'roox' ),
							'html'    => '<span class="posted-by">%1$s<a href="%2$s" %3$s %4$s rel="author">%5$s%6$s</a></span>',
							'echo'    => true,
						) );
					?>
					<?php $date_visible = roox_is_meta_visible( 'blog_post_publish_date', 'loop' ) ? 'true' : 'false';

						$utility->meta_data->get_date( array(
							'visible' => $date_visible,
							'class'   => 'post__date-link',				
							'html'	  => '<span class="post__date">%1$s<a href="%2$s" %3$s %4$s ><time datetime="%5$s" title="%5$s">%6$s%7$s</time></a></span>',
							'echo'    => true,
						) );
					?>
					<?php $comment_visible = roox_is_meta_visible( 'blog_post_comments', 'loop' ) ? 'true' : 'false';

						$utility->meta_data->get_comment_count( array(
							'visible' => $comment_visible,
							'class'   => 'post__comments-link',
							'sufix'			=> _n_noop( '%s comment', '%s comments', 'roox' ),
							'html'			=> '<span class="post__comments">%1$s<a href="%2$s" %3$s %4$s>%5$s%6$s</a></span>',
							'echo'    => true,
						) );
					?>
					<?php $tags_visible = roox_is_meta_visible( 'blog_post_tags', 'loop' ) ? 'true' : 'false';

						$utility->meta_data->get_terms( array(
							'visible'   => $tags_visible,
							'type'      => 'post_tag',
							'prefix'	=> esc_html__( 'Tags: ', 'roox' ),
							'delimiter' => ', ',
							'before'    => '<span class="post__tags">',
							'after'     => '</span>',
							'echo'      => true,
						) );
					?>
				</div><!-- .entry-meta -->

			<?php endif; ?>
			
			<?php
				$title_html = ( is_single() ) ? '<h1 %1$s>%4$s</h1>' : '<h2 %1$s><a href="%2$s" rel="bookmark">%4$s</a></h2>' ;

				$utility->attributes->get_title( array(
					'class' => 'entry-title',
					'html'  => $title_html,
					'echo'  => true,
				) );
			?>
		</header><!-- .entry-header -->

		<div class="entry-content">
			<?php 
				// get the post content  
				$excerpt = get_the_excerpt();
				echo $excerpt;
			?>
			
		</div><!-- .entry-content -->
		<div>
			<a class="btn_main read-more" href="<?php echo get_permalink(); ?>">Read more</a>
		</div>
	</div><!-- .post-list__item-content -->

	<footer class="entry-footer">
		<?php $utility->attributes->get_button( array(
			'class' => 'btn btn-primary',
			'text'  => get_theme_mod( 'blog_read_more_text', roox_theme()->customizer->get_default( 'blog_read_more_text' ) ),
			'icon'  => '<i class="material-icons">arrow_forward</i>',
			'html'  => '<a href="%1$s" %3$s><span class="btn__text">%4$s</span>%5$s</a>',
			'echo'  => true,
		));?>
	</footer><!-- .entry-footer -->

</article><!-- #post-## -->