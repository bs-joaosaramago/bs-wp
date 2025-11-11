<?php
/**
 * Load more item
 *
 * @package templates/frontend/grid/items
 */
?>

<div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 col-xl-<?php echo $data->size ?> tm_pg_gallery-item tm_pg_gallery-item_show-more" style="opacity: 0">
	<a href="#" class="tm_pg_gallery-item_link_show-more">
		<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 66 66" height="117px" width="117px" class="preloader" style="display:none">
			<g>
				<circle stroke-linejoin="round" stroke="url(#grid-gradient-white)" r="30" cy="33" cx="33" stroke-width="3" fill="transparent" class="path"/>
				<linearGradient id="grid-gradient-white">
					<stop stop-opacity="1" stop-color="#fff" offset="50%"/>
					<stop stop-opacity=".5" stop-color="#fff" offset="65%"/>
					<stop stop-opacity="0" stop-color="#fff" offset="100%"/>
				</linearGradient>
			</g>
		</svg>
		<i class="tm_pg_gallery-item_default_icon material-icons">keyboard_arrow_down</i>
		<span><?php esc_attr_e( 'Load More', 'roox' ) ?></span>
	</a>
</div>
