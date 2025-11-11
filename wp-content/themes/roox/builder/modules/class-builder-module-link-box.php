<?php
class Tm_Builder_Module_Link_Box extends Tm_Builder_Module {

	public $function_name;

	public function init() {
		$this->name = esc_html__( 'Link Box', 'roox' );
		$this->slug = 'tm_pb_link_box';
		$this->icon = 'f14c';
		$this->main_css_element = '%%order_class%%.' . $this->slug;
		$this->whitelisted_fields = array(
			'title',
			'image',
			'image_position',
			'button',
			'url',
			'url_new_window',
			'admin_label',
			'module_id',
			'module_class',			
			'use_icon',
			'font_icon',
			'icon_color',			
			'use_icon_font_size',
			'icon_font_size',
			'icon_font_size_tablet',
			'icon_font_size_phone',
		);

		$this->fields_defaults = array(
			'url_new_window'      => array( 'off' ),
			'use_icon'            => array( 'off' ),
			'use_icon_font_size'  => array( 'off' ),
			'image_position'	  => array( 'top' ),
		);
		$this->advanced_options = array(
			'fonts' => array(
				'header' => array(
					'label'    => esc_html__( 'Header', 'roox' ),
					'font_size' => array(
						'default' => '44px',
					),
					'line_height' => array(
						'default' => '1.1em',
					),
					'css'      => array(
						'main' => "{$this->main_css_element} h1, {$this->main_css_element} h1 a",
					),
				),
				'body'   => array(
					'label'    => esc_html__( 'Body', 'roox' ),
					'font_size' => array(
						'default' => '18px',
					),
					'line_height' => array(
						'default' => '1.667em',
					),
					'css'      => array(
						'line_height' => "{$this->main_css_element} p",
					),
				),
			),
			'background' => array(
				'settings' => array(
					'color' => 'alpha',
				),
			),
			'border' => array(),
			'custom_margin_padding' => array(
				'css' => array(
					'important' => 'all',
				),
			),
		);
	}

	public function get_fields() {

		$fields = array(
			'title' => array(
				'label'           => esc_html__( 'Title', 'roox' ),
				'type'            => 'text',
				'option_category' => 'basic_option',
				'description'     => esc_html__( 'The title of your blurb will appear in bold below your blurb image.', 'roox' ),
			),
			'image' => array(
				'label'              => esc_html__( 'Image', 'roox' ),
				'type'               => 'upload',
				'option_category'    => 'basic_option',
				'upload_button_text' => esc_attr__( 'Upload an image', 'roox' ),
				'choose_text'        => esc_attr__( 'Choose an Image', 'roox' ),
				'update_text'        => esc_attr__( 'Set As Image', 'roox' ),
				'description'        => esc_html__( 'Upload an image to display at the top of your blurb.', 'roox' ),
			),			
			'image_position' => array(
				'label'           => esc_html__( 'Image postion', 'roox' ),
				'type'            => 'select',
				'option_category' => 'configuration',
				'options'         => array(
					'top'   => esc_html__( 'Top', 'roox' ),
					'bottom'  =>  esc_html__( 'Bottom', 'roox' ),
				),
				'description'     => esc_html__( 'Here you can define the order of image', 'roox' ),
			),
			'alt' => array(
				'label'           => esc_html__( 'Image Alt Text', 'roox' ),
				'type'            => 'text',
				'option_category' => 'basic_option',
				'description'     => esc_html__( 'Define the HTML ALT text for your image here.', 'roox' ),
				'depends_show_if' => 'off',
			),
			'use_icon' => array(
				'label'           => esc_html__( 'Use Icon', 'roox' ),
				'type'            => 'yes_no_button',
				'option_category' => 'basic_option',
				'options'         => array(
					'off' => esc_html__( 'No', 'roox' ),
					'on'  => esc_html__( 'Yes', 'roox' ),
				),
				'affects'     => array(
					'#tm_pb_font_icon',
					'#tm_pb_icon_color',
				),
				'description' => esc_html__( 'Here you can choose whether icon set below should be used.', 'roox' ),
			),
			'font_icon' => array(
				'label'               => esc_html__( 'Icon', 'roox' ),
				'type'                => 'text',
				'option_category'     => 'basic_option',
				'class'               => array( 'tm-pb-font-icon' ),
				'renderer'            => 'tm_pb_get_font_icon_list',
				'renderer_with_field' => true,
				'description'         => esc_html__( 'Choose an icon to display with your blurb.', 'roox' ),
				'depends_default'     => true,
			),
			'icon_color' => array(
				'label'             => esc_html__( 'Icon Color', 'roox' ),
				'type'              => 'color-alpha',
				'description'       => esc_html__( 'Here you can define a custom color for your icon.', 'roox' ),
				'depends_default'   => true,
			),
			'use_icon_font_size' => array(
				'label'           => esc_html__( 'Use Icon Font Size', 'roox' ),
				'type'            => 'yes_no_button',
				'option_category' => 'font_option',
				'options'         => array(
					'off' => esc_html__( 'No', 'roox' ),
					'on'  => esc_html__( 'Yes', 'roox' ),
				),
				'affects'     => array(
					'#tm_pb_icon_font_size',
				),
				'tab_slug' => 'advanced',
			),
			'icon_font_size' => array(
				'label'           => esc_html__( 'Icon Font Size', 'roox' ),
				'type'            => 'range',
				'option_category' => 'font_option',
				'tab_slug'        => 'advanced',
				'default'         => '96px',
				'range_settings' => array(
					'min'  => '1',
					'max'  => '120',
					'step' => '1',
				),
				'mobile_options'  => true,
				'depends_default' => true,
			),
			'icon_font_size_tablet' => array(
				'type' => 'skip',
			),
			'icon_font_size_phone' => array(
				'type' => 'skip',
			),
			'button' => array(
				'label'           => esc_html__( 'Button Text', 'roox' ),
				'type'            => 'text',
				'option_category' => 'basic_option',
				'description'     => esc_html__( 'Input your desired button text.', 'roox' ),
			),
			'url' => array(
				'label'           => esc_html__( 'Url', 'roox' ),
				'type'            => 'text',
				'option_category' => 'basic_option',
				'description'     => esc_html__( 'If you would like to make your blurb a link, input your destination URL here.', 'roox' ),
			),
			'url_new_window' => array(
				'label'           => esc_html__( 'Url Opens', 'roox' ),
				'type'            => 'select',
				'option_category' => 'configuration',
				'options'         => array(
					'off' => esc_html__( 'In The Same Window', 'roox' ),
					'on'  => esc_html__( 'In The New Tab', 'roox' ),
				),
				'description' => esc_html__( 'Here you can choose whether or not your link opens in a new window', 'roox' ),
			),
			'content_new' => array(
				'label'             => esc_html__( 'Content', 'roox' ),
				'type'              => 'tiny_mce',
				'option_category'   => 'basic_option',
				'description'       => esc_html__( 'Input the main text content for your module here.', 'roox' ),
			),
			'disabled_on' => array(
				'label'           => esc_html__( 'Disable on', 'roox' ),
				'type'            => 'multiple_checkboxes',
				'options'         => array(
					'phone'   => esc_html__( 'Phone', 'roox' ),
					'tablet'  => esc_html__( 'Tablet', 'roox' ),
					'desktop' => esc_html__( 'Desktop', 'roox' ),
				),
				'additional_att'  => 'disable_on',
				'option_category' => 'configuration',
				'description'     => esc_html__( 'This will disable the module on selected devices', 'roox' ),
			),
			'admin_label' => array(
				'label'       => esc_html__( 'Admin Label', 'roox' ),
				'type'        => 'text',
				'description' => esc_html__( 'This will change the label of the module in the builder for easy identification.', 'roox' ),
			),
			'module_id' => array(
				'label'           => esc_html__( 'CSS ID', 'roox' ),
				'type'            => 'text',
				'option_category' => 'configuration',
				'tab_slug'        => 'custom_css',
				'option_class'    => 'tm_pb_custom_css_regular',
			),
			'module_class' => array(
				'label'           => esc_html__( 'CSS Class', 'roox' ),
				'type'            => 'text',
				'option_category' => 'configuration',
				'tab_slug'        => 'custom_css',
				'option_class'    => 'tm_pb_custom_css_regular',
			),
		);
		return $fields;
	}

	public function shortcode_callback( $atts, $content = null, $function_name ) {

		$this->set_vars(
			array(
				'title',
				'image',
				'image_position',
				'alt',
				'button',
				'url',
				'url_new_window',
				'font_icon',
				'icon',
				'icon_color',	
				'icon_font_size',
				'icon_font_size_tablet',
				'icon_font_size_phone',			
			)
		);

		$this->function_name = $function_name;

		if ( 'off' !== $this->_var( 'use_icon_font_size' ) ) {
			$font_size_values = array(
				'desktop' => $this->_var( 'icon_font_size' ),
				'tablet'  => $this->_var( 'icon_font_size_tablet' ),
				'phone'   => $this->_var( 'icon_font_size_phone' ),
			);

			tm_pb_generate_responsive_css(
				$font_size_values,
				'%%order_class%% .tm-pb-icon',
				'font-size',
				$function_name
			);
		}

		if ( '' !== $this->_var( 'font_icon' ) ) {

			$icon_style = sprintf( 'color: %1$s;', esc_attr( $this->_var( 'icon_color' ) ) );
			$icon        = esc_attr( tm_pb_process_font_icon( $this->_var( 'font_icon' ) ) );
			$icon_family = tm_builder_get_icon_family();

			if ( $icon_family ) {
				TM_Builder_Element::set_style( $function_name, array(
					'selector'    => '%%order_class%% .tm-pb-icon:before',
					'declaration' => sprintf(
						'font-family: "%1$s" !important;',
						esc_attr( $icon_family )
					),
				) );
			}
			$this->_var( 'icon', sprintf(
				'<span class="tm-pb-icon" style="%2$s" data-icon="%1$s"></span>',
				$icon,
				$icon_style
			) );
		}

		if ( '' !== $this->_var( 'image' ) ) {
			$this->_var( 'image', sprintf(
				'<div class="tm_pb_main_blurb_image">%1$s</div>',
				( '' !== $this->_var( 'url' )
					? sprintf(
						'<a href="%1$s"%3$s><img src="%2$s" alt="%4$s"></a>',
						tm_builder_tools()->render_url( $this->_var( 'url' ) ),
						esc_url( $this->_var( 'image' ) ),
						( 'on' === $this->_var( 'url_new_window' ) ? ' target="_blank"' : '' ),
						esc_attr( $this->_var( 'alt' ) )
					) : sprintf(
						'<img src="%1$s" alt="%2$s">',
						esc_url( $this->_var( 'image' ) ),
						esc_attr( $this->_var( 'alt' ) )
					)
				)
			) );
		}
		

		if ( '' !== $this->_var( 'title' ) ) {
			$this->_var( 'title', '<h2 class="tm_pb_link_box_title">' . $this->_var( 'title' ) . '</h2>' );
		}

		if ( '' !== $this->_var( 'button' ) && '' !== $this->_var( 'url' ) ) {
			$this->_var( 'button', sprintf(
				'<a class="tm_pb_button" href="%1$s"%3$s>%2$s</a>',
				esc_url( $this->_var( 'url' ) ),
				$this->_var( 'button' ),
				( 'on' === $this->_var( 'url_new_window' ) ? ' target="_blank"' : '' )
			) );
		} else {
			$this->_var( 'button', '' );
		}

		$classes = array();

		$content = $this->get_template_part( 'link_box.php' );

		$output = $this->wrap_module( $content, $classes, $function_name );

		return $output;
	}

}

new Tm_Builder_Module_Link_Box;