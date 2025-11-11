<?php
/**
 * Template part for Testimonial module displaying
 */
?>
<?php echo $this->_var( 'portrait_image' ); ?>
<div class="tm_pb_testimonial_description">
	<div class="tm_pb_testimonial_description_inner">
		<p class="quote_mark">“</p>
		
		<?php echo $this->shortcode_content; ?>
		
		<strong class="tm_pb_testimonial_author">
			<?php echo  $this->_var( 'author' ) . ', '; ?>
		</strong>
		<span class="tm_pb_testimonial_job_title">
			<?php echo $this->_var( 'job_title' ); ?>
		</span>
		<span class="tm_pb_testimonial_meta"><?php
			if ( $this->_var( 'company_name' ) ) {
				printf( ', %s', $this->_var( 'company_name' ) );
			}
			if ( $this->_var( 'testi_date' ) ) {
				printf( ' - %s', $this->_var( 'testi_date' ) );
			}
		?></span>
	</div><!-- .tm_pb_testimonial_description_inner -->
</div><!-- .tm_pb_testimonial_description -->
