<?php
/**
 * Template part for Link_box module displaying
 */
?>
<div class="tm_pb_link_box_wrap">
	<div class="tm_pb_link_box_content">
		<?php if( 'bottom' !== $this->_var( 'image_position') ) : ?>
			<?php echo $this->_var( 'image' ); ?>
		<?php endif; ?>	
		<div class="desc_linkbox">
			<?php echo $this->_var( 'icon' ); ?>
			<?php echo $this->_var( 'title' ); ?>
			<div class="tm_pb_blurb_content"><?php
				echo $this->shortcode_content;
			?></div>
			<?php if( '' !== $this->_var( 'button') ) : ?>
				<div class="tm_pb_link_box_button_holder"><?php echo $this->_var( 'button' ); ?></div>
			<?php endif; ?>	
		</div> 
		<?php if( 'top' !== $this->_var( 'image_position') ) : ?>
			<?php echo $this->_var( 'image' ); ?>
		<?php endif; ?>	
	</div> <!-- .tm_pb_blurb_content -->
</div> 