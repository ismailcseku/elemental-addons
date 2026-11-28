<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Elementor\Controls_Manager;

if ( ! function_exists('elemental_addons_get_yes_no_select_array') ) {
	/**
	 * Returns array of yes no
	 * @return array
	 */
	function elemental_addons_get_yes_no_select_array($enable_default = true, $set_yes_to_be_first = false ) {
		$select_options = array();

		if ( $enable_default ) {
			$select_options[''] = esc_html__( 'Default', 'elemental-addons-for-elementor' );
		}

		if ( $set_yes_to_be_first ) {
			$select_options['yes'] = esc_html__( 'Yes', 'elemental-addons-for-elementor' );
			$select_options['no']  = esc_html__( 'No', 'elemental-addons-for-elementor' );
		} else {
			$select_options['no']  = esc_html__( 'No', 'elemental-addons-for-elementor' );
			$select_options['yes'] = esc_html__( 'Yes', 'elemental-addons-for-elementor' );
		}

		return $select_options;
	}
}
if( ! function_exists('elemental_addons_add_elementor_widget_categories') ) {
		function elemental_addons_add_elementor_widget_categories($elements_manager) {

			$elements_manager->add_category(
				'tm',
				[
					'title' => esc_html__('Mascot', 'elemental-addons-for-elementor'),
					'icon' => 'fa fa-plug',
				]
			);

		}
}



if(!function_exists('elemental_addons_font_style_list')) {
	/**
	 * Font Style List
	 */
	function elemental_addons_font_style_list() {
		$font_style_list = array(
			''	=>	esc_html__( 'Normal', 'elemental-addons-for-elementor'),
			'italic'	=>	esc_html__( 'Italic', 'elemental-addons-for-elementor')
		);
		return $font_style_list;
	}
}

if(!function_exists('elemental_addons_font_weight_list')) {
	/**
	 * Font weight List
	 */
	function elemental_addons_font_weight_list() {
		$font_weight_list = array(
			''			=>	esc_html__( 'Default', 'elemental-addons-for-elementor'),
			'100'   => '100',
			'200'   => '200',
			'300'   => '300',
			'400'   => '400',
			'500'   => '500',
			'600'   => '600',
			'700'   => '700',
			'800'   => '800',
		);
		return $font_weight_list;
	}
}

if(!function_exists('elemental_addons_text_transform_list')) {
	/**
	 * Text Transform List
	 */
	function elemental_addons_text_transform_list() {
		$text_transform_list = array(
			''	=>	esc_html__( 'Default', 'elemental-addons-for-elementor'),
			'none'	=>	esc_html__( 'None', 'elemental-addons-for-elementor'),
			'capitalize'	=>	esc_html__( 'Capitalize', 'elemental-addons-for-elementor'),
			'uppercase'	=>	esc_html__( 'Uppercase', 'elemental-addons-for-elementor'),
			'lowercase'	=>	esc_html__( 'Lowercase', 'elemental-addons-for-elementor'),
			'initial'	=>	esc_html__( 'Initial', 'elemental-addons-for-elementor'),
			'inherit'	=>	esc_html__( 'Inherit', 'elemental-addons-for-elementor')
		);
		return $text_transform_list;
	}
}

if(!function_exists('elemental_addons_get_btn_design_style')) {
	/**
	 * Return Design Style
	 */
	function elemental_addons_get_btn_design_style() {
		$array = array(
			'theme-btn-style-one'	=>	esc_html__( 'Theme Button 1', 'elemental-addons-for-elementor'),
			'theme-btn-style-two'	=>	esc_html__( 'Theme Button 2', 'elemental-addons-for-elementor'),
			'btn-circle-arrow'	=>	esc_html__( 'Circle With Arrow', 'elemental-addons-for-elementor'),
			'btn-plain-text'	=>	esc_html__( 'Plain Text', 'elemental-addons-for-elementor'),
			'btn-plain-text-with-arrow'	=>	esc_html__( 'Plain Text + Arrow Left', 'elemental-addons-for-elementor'),
			'btn-plain-text-with-arrow-right'	=>	esc_html__( 'Plain Text + Arrow Right', 'elemental-addons-for-elementor'),
			'btn-dark'	=>	esc_html__( 'Button Dark', 'elemental-addons-for-elementor'),
			'btn-light'	=>	esc_html__( 'Button Light', 'elemental-addons-for-elementor'),
			'btn-modern-white'	=>	esc_html__( 'Button Modern White', 'elemental-addons-for-elementor'),
			'btn-modern-theme-colored'	=>	esc_html__( 'Button Modern Theme Colored', 'elemental-addons-for-elementor'),
			'btn-primary'	=>	esc_html__( 'Button Primary', 'elemental-addons-for-elementor'),
			'btn-secondary'	=>	esc_html__( 'Button Secondary', 'elemental-addons-for-elementor'),
			'btn-success'	=>	esc_html__( 'Button Success', 'elemental-addons-for-elementor'),
			'btn-danger'	=>	esc_html__( 'Button Danger', 'elemental-addons-for-elementor'),
			'btn-warning'	=>	esc_html__( 'Button Warning', 'elemental-addons-for-elementor'),
			'btn-info'	=>	esc_html__( 'Button Info', 'elemental-addons-for-elementor'),
			'btn-gray'	=>	esc_html__( 'Button Gray', 'elemental-addons-for-elementor'),
		);

		$array_theme_color = array();
		for ($i=1; $i <= elemental_addons_number_of_theme_colors(); $i++) {
			$array_theme_color[ 'btn-theme-colored' . $i ] = esc_html__( 'Button Theme Colored', 'elemental-addons-for-elementor') . ' ' . $i;
		}

		$array = array_merge($array_theme_color, $array);
		return $array;
	}
}

if(!function_exists('elemental_addons_get_button_size')) {
	/**
	 * Return Button Size
	 */
	function elemental_addons_get_button_size() {
		$array = array(
			''	=>	esc_html__( 'Default', 'elemental-addons-for-elementor'),
			'btn-lg'	=>	esc_html__( 'Large', 'elemental-addons-for-elementor'),
			'btn-sm'	=>	esc_html__( 'Small', 'elemental-addons-for-elementor'),
			'btn-xs'	=>	esc_html__( 'Extra Small', 'elemental-addons-for-elementor')
		);
		return $array;
	}
}


if ( ! function_exists( 'elemental_addons_get_available_image_sizes' ) ) {
	/**
	 * Get information about available image sizes
	 */
	function elemental_addons_get_available_image_sizes() {
		$size = array();
		$available_image_sizes = elemental_addons_get_available_image_sizes_array();

		// Create the full array with sizes and crop info
		foreach( $available_image_sizes as $key => $value ) {
			$sizes[ $key ]	=	$key . ( ($value['crop'] == 1) ? ' - cropped' : '') . ' - (' .$value['width'] . 'x' . $value['height'] . ')';
		}
		return $sizes;
	}
}


if ( ! function_exists( 'elemental_addons_get_available_image_sizes_array' ) ) {
	/**
	 * Get information about available image sizes
	 */
	function elemental_addons_get_available_image_sizes_array( $size = '' ) {

		global $_wp_additional_image_sizes;

		$sizes = array();
		$get_intermediate_image_sizes = get_intermediate_image_sizes();

		// Create the full array with sizes and crop info
		foreach( $get_intermediate_image_sizes as $_size ) {
			if ( in_array( $_size, array( 'thumbnail', 'medium', 'medium_large', 'large', 'full' ) ) ) {
				$sizes[ $_size ]['width'] = get_option( $_size . '_size_w' );
				$sizes[ $_size ]['height'] = get_option( $_size . '_size_h' );
				$sizes[ $_size ]['crop'] = (bool) get_option( $_size . '_crop' );
				if ( $_size == 'large' ) {
					$sizes[ 'full' ] ['width'] = 0;
					$sizes[ 'full' ] ['height'] = 0;
					$sizes[ 'full' ] ['crop'] = false;
				}
			} elseif ( isset( $_wp_additional_image_sizes[ $_size ] ) ) {
				$sizes[ $_size ] = array(
					'width' => $_wp_additional_image_sizes[ $_size ]['width'],
					'height' => $_wp_additional_image_sizes[ $_size ]['height'],
					'crop' =>  $_wp_additional_image_sizes[ $_size ]['crop']
				);
			}
		}

		// Get only 1 size if found
		if ( $size ) {
			if( isset( $sizes[ $size ] ) ) {
				return $sizes[ $size ];
			} else {
				return false;
			}
		}
		return $sizes;
	}
}




if(!function_exists('elemental_addons_get_cat_filter_arraylist')) {
	/**
	 * Return Category Filter Array List
	 */
	function elemental_addons_get_cat_filter_arraylist( $control_object, $serial, $dependency = array() ) {
		$array = array();

		switch ( $serial ) {
			case '1':
				$control_object->add_control(
					"show_cat_filter", [
						'label' => esc_html__( "Show Category Filter?", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::SWITCHER,
						'default' => 'no',
						'condition' => $dependency
					]
				);
				break;

			case '2':
				$control_object->add_control(
					'cat_filter_style', [
						'label' => esc_html__( "Filter Style", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::SELECT,
						'options' => [
							'filter-style-1'	=>	esc_html__( 'Style 1', 'elemental-addons-for-elementor' ),
							'filter-style-2'	=>	esc_html__( 'Style 2', 'elemental-addons-for-elementor' ),
							'filter-style-3'	=>	esc_html__( 'Style 3', 'elemental-addons-for-elementor' ),
							'filter-style-4'	=>	esc_html__( 'Style 4', 'elemental-addons-for-elementor' ),
							'filter-style-5'	=>	esc_html__( 'Style 5', 'elemental-addons-for-elementor' ),
							'filter-style-6'	=>	esc_html__( 'Style 6', 'elemental-addons-for-elementor' ),
							'filter-style-7'	=>	esc_html__( 'Style 7', 'elemental-addons-for-elementor' ),
							'filter-style-8'	=>	esc_html__( 'Style 8', 'elemental-addons-for-elementor' ),
							'filter-style-9'	=>	esc_html__( 'Style 9', 'elemental-addons-for-elementor' ),
							'filter-style-10'	=>	esc_html__( 'Style 10', 'elemental-addons-for-elementor' ),
							'filter-style-11'	=>	esc_html__( 'Style 11', 'elemental-addons-for-elementor' ),
							'filter-style-12'	=>	esc_html__( 'Style 12', 'elemental-addons-for-elementor' ),
							'filter-style-13'	=>	esc_html__( 'Style 13', 'elemental-addons-for-elementor' ),
							'filter-style-14'	=>	esc_html__( 'Style 14', 'elemental-addons-for-elementor' ),
							'filter-style-15'	=>	esc_html__( 'Style 15', 'elemental-addons-for-elementor' ),
							'filter-style-16'	=>	esc_html__( 'Style 16', 'elemental-addons-for-elementor' ),
							'filter-style-flat'	=>	esc_html__( 'Style flat', 'elemental-addons-for-elementor' )
						],
						'default' => 'filter-style-3',
						'condition' => [
							'show_cat_filter' => array('yes')
						]
					]
				);
				break;

			case '3':
				$control_object->add_responsive_control(
					'filter_alignment',
					[
						'label' => esc_html__( "Filter Alignment", 'elemental-addons-for-elementor' ),
						'type' => Controls_Manager::CHOOSE,
						'label_block' => false,
						'options' => elemental_addons_text_align_choose(),
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter' => 'text-align: {{VALUE}};'
						],
						'default' => 'center',
					]
				);
				break;

			case '4':
				$control_object->start_controls_tabs('tabs_iconbox_wrapper_style');
				$control_object->start_controls_tab(
					'filter_normal',
					[
						'label' => esc_html__('Normal', 'elemental-addons-for-elementor'),
					]
				);
				$control_object->add_control(
					'filter_bg_color_options',
					[
						'label' => esc_html__( 'Background Color Options', 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::HEADING,
						'separator' => 'before',
					]
				);
				$control_object->add_control(
					'filter_custom_bg_color',
					[
						'label' => esc_html__( "Filter Custom BG Color", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::COLOR,
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a' => 'background-color: {{VALUE}};'
						]
					]
				);
				$control_object->add_control(
					'filter_bg_theme_colored',
					[
						'label' => esc_html__( "BG Theme Colored", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::SELECT,
						'options' => elemental_addons_theme_color_list(),
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a' => 'background-color: var(--theme-color{{VALUE}});'
						],
					]
				);



				//text Icon
				$control_object->add_control(
					'filter_text_options',
					[
						'label' => esc_html__( 'Text Color Options', 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::HEADING,
						'separator' => 'before',
					]
				);
				$control_object->add_control(
					'filter_text_color',
					[
						'label' => esc_html__( "Text Color", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::COLOR,
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a' => 'color: {{VALUE}};'
						]
					]
				);
				$control_object->add_control(
					'filter_theme_colored',
					[
						'label' => esc_html__( "Text Theme Colored", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::SELECT,
						'options' => elemental_addons_theme_color_list(),
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a' => 'color: var(--theme-color{{VALUE}});'
						],
					]
				);
				$control_object->add_group_control(
					\Elementor\Group_Control_Typography::get_type(),
					[
						'name' => 'filter_typography',
						'label' => esc_html__( 'Text Typography', 'elemental-addons-for-elementor' ),
						'selector' => '{{WRAPPER}} .isotope-layout-filter a',
						'separator' => 'before',
					]
				);
				$control_object->add_responsive_control(
					'filter_margin',
					[
						'label' => esc_html__( 'Margin', 'elemental-addons-for-elementor' ),
						'type' => Controls_Manager::DIMENSIONS,
						'separator' => 'before',
						'size_units' => [ 'px', '%', 'em' ],
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						],
					]
				);
				$control_object->add_responsive_control(
					'filter_padding',
					[
						'label' => esc_html__( 'Padding', 'elemental-addons-for-elementor' ),
						'type' => Controls_Manager::DIMENSIONS,
						'size_units' => [ 'px', '%', 'em' ],
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						],
					]
				);
				$control_object->add_control(
					'filter_border_options',
					[
						'label' => esc_html__( 'Border Options', 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::HEADING,
						'separator' => 'before',
					]
				);
				$control_object->add_group_control(
					\Elementor\Group_Control_Box_Shadow::get_type(),
					[
						'name' => 'filter_box_shadow',
						'label' => esc_html__( 'Box Shadow', 'elemental-addons-for-elementor' ),
						'selector' => '{{WRAPPER}} .isotope-layout-filter a',
					]
				);
				$control_object->add_responsive_control(
					'filter_border_radius',
					[
						'label' => esc_html__( "Border Radius", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::DIMENSIONS,
						'size_units' => [ 'px', '%', 'em' ],
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
						]
					]
				);
				$control_object->add_group_control(
					\Elementor\Group_Control_Border::get_type(),
					[
						'name' => 'filter_border',
						'label' => esc_html__( 'Border', 'elemental-addons-for-elementor' ),
						'selector' => '{{WRAPPER}} .isotope-layout-filter a',
					]
				);
				$control_object->add_control(
					'filter_border_theme_colored',
					[
						'label' => esc_html__( "Border Theme Colored", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::SELECT,
						'options' => elemental_addons_theme_color_list(),
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a' => 'border-color: var(--theme-color{{VALUE}});'
						],
					]
				);
				$control_object->end_controls_tab();


				$control_object->start_controls_tab(
					'filter_hover',
					[
						'label' => esc_html__('Hover', 'elemental-addons-for-elementor'),
					]
				);
				$control_object->add_control(
					'filter_bg_color_options_hover',
					[
						'label' => esc_html__( 'Background Color Options', 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::HEADING,
					]
				);
				$control_object->add_control(
					'filter_custom_bg_color_hover',
					[
						'label' => esc_html__( "Filter Custom BG Color", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::COLOR,
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a:hover' => 'background-color: {{VALUE}};',
						]
					]
				);
				$control_object->add_control(
					'filter_bg_theme_colored_hover',
					[
						'label' => esc_html__( "BG Theme Colored", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::SELECT,
						'options' => elemental_addons_theme_color_list(),
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a:hover' => 'background-color: var(--theme-color{{VALUE}});',
						],
					]
				);
				//text Icon
				$control_object->add_control(
					'filter_text_options_hover',
					[
						'label' => esc_html__( 'Text Color Options', 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::HEADING,
						'separator' => 'before',
					]
				);
				$control_object->add_control(
					'filter_text_color_hover',
					[
						'label' => esc_html__( "Text Color", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::COLOR,
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a:hover' => 'color: {{VALUE}};',
						]
					]
				);
				$control_object->add_control(
					'filter_theme_colored_hover',
					[
						'label' => esc_html__( "Text Theme Colored", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::SELECT,
						'options' => elemental_addons_theme_color_list(),
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a:hover' => 'color: var(--theme-color{{VALUE}});',
						],
					]
				);
				$control_object->add_control(
					'filter_border_options_hover',
					[
						'label' => esc_html__( 'Border Options', 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::HEADING,
						'separator' => 'before',
					]
				);
				$control_object->add_group_control(
					\Elementor\Group_Control_Box_Shadow::get_type(),
					[
						'name' => 'filter_box_shadow_hover',
						'label' => esc_html__( 'Box Shadow', 'elemental-addons-for-elementor' ),
						'selector' => '{{WRAPPER}} .isotope-layout-filter a:hover',
					]
				);
				$control_object->add_group_control(
					\Elementor\Group_Control_Border::get_type(),
					[
						'name' => 'filter_border_hover',
						'label' => esc_html__( 'Border', 'elemental-addons-for-elementor' ),
						'selector' => '{{WRAPPER}} .isotope-layout-filter a:hover',
					]
				);
				$control_object->add_control(
					'filter_border_theme_colored_hover',
					[
						'label' => esc_html__( "Border Theme Colored", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::SELECT,
						'options' => elemental_addons_theme_color_list(),
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a:hover' => 'border-color: var(--theme-color{{VALUE}});',
						],
					]
				);
				$control_object->end_controls_tab();


				$control_object->start_controls_tab(
					'filter_active',
					[
						'label' => esc_html__('Active', 'elemental-addons-for-elementor'),
					]
				);
				$control_object->add_control(
					'filter_bg_color_options_active',
					[
						'label' => esc_html__( 'Background Color Options', 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::HEADING,
					]
				);
				$control_object->add_control(
					'filter_custom_bg_color_active',
					[
						'label' => esc_html__( "Filter Custom BG Color", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::COLOR,
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a.active' => 'background-color: {{VALUE}};',
						]
					]
				);
				$control_object->add_control(
					'filter_bg_theme_colored_active',
					[
						'label' => esc_html__( "BG Theme Colored", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::SELECT,
						'options' => elemental_addons_theme_color_list(),
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a.active' => 'background-color: var(--theme-color{{VALUE}});',
						],
					]
				);
				//text Icon
				$control_object->add_control(
					'filter_text_options_active',
					[
						'label' => esc_html__( 'Text Color Options', 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::HEADING,
						'separator' => 'before',
					]
				);
				$control_object->add_control(
					'filter_text_color_active',
					[
						'label' => esc_html__( "Text Color", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::COLOR,
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a.active' => 'color: {{VALUE}};',
						]
					]
				);
				$control_object->add_control(
					'filter_theme_colored_active',
					[
						'label' => esc_html__( "Text Theme Colored", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::SELECT,
						'options' => elemental_addons_theme_color_list(),
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a.active' => 'color: var(--theme-color{{VALUE}});',
						],
					]
				);
				$control_object->add_control(
					'filter_border_options_active',
					[
						'label' => esc_html__( 'Border Options', 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::HEADING,
						'separator' => 'before',
					]
				);
				$control_object->add_group_control(
					\Elementor\Group_Control_Box_Shadow::get_type(),
					[
						'name' => 'filter_box_shadow_active',
						'label' => esc_html__( 'Box Shadow', 'elemental-addons-for-elementor' ),
						'selector' => '{{WRAPPER}} .isotope-layout-filter a.active',
					]
				);
				$control_object->add_group_control(
					\Elementor\Group_Control_Border::get_type(),
					[
						'name' => 'filter_border_active',
						'label' => esc_html__( 'Border', 'elemental-addons-for-elementor' ),
						'selector' => '{{WRAPPER}} .isotope-layout-filter a.active',
					]
				);
				$control_object->add_control(
					'filter_border_theme_colored_active',
					[
						'label' => esc_html__( "Border Theme Colored", 'elemental-addons-for-elementor' ),
						'type' => \Elementor\Controls_Manager::SELECT,
						'options' => elemental_addons_theme_color_list(),
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .isotope-layout-filter a.active' => 'border-color: var(--theme-color{{VALUE}});',
						],
					]
				);
				$control_object->end_controls_tab();
				$control_object->end_controls_tabs();
				break;

			default:
				# code...
				break;
		}

		return $array;
	}
}

if (!function_exists('elemental_addons_shortcode_get_blog_post_format')) {
  /**
   * Return Shortcode Blog Post Format HTML
   */
  function elemental_addons_shortcode_get_blog_post_format( $post_format = '', $params = array() ) {

    $format = $post_format ? : 'standard';
    $params['post_format'] = $format;

    //Produce HTML version by using the parameters (filename, variation, folder name, parameters)
    $html = elemental_addons_get_cpt_shortcode_template_part( 'post-format', $format, 'blog/tpl/post-format', $params, true );
    return $html;
  }
}

if(!function_exists('elemental_addons_get_animation_type')) {
	/**
	 * Return animation type
	 */
	function elemental_addons_get_animation_type() {
		$array = array(
			''  =>  esc_html__( 'None', 'elemental-addons-for-elementor' ),
			'tm-animation-floating'  =>  esc_html__( 'Floating Animation', 'elemental-addons-for-elementor' ),
			'tm-animation-slide-horizontal'  =>  esc_html__( 'Horizontal Slide Animation', 'elemental-addons-for-elementor' ),
			'tm-animation-flicker'  =>  esc_html__( 'Flicker Animation', 'elemental-addons-for-elementor' ),
			'tm-animation-spin'  =>  esc_html__( 'Spin Animation', 'elemental-addons-for-elementor' ),
			'tm-animation-random-animation1'	=>	esc_html__( 'Random Animation 1', 'elemental-addons-for-elementor' ),
			'tm-animation-random-animation2'	=>	esc_html__( 'Random Animation 2', 'elemental-addons-for-elementor' ),
		);
		return $array;
	}
}

if(!function_exists('elemental_addons_text_align_choose')) {
	/**
	 * Text Alignment List - Elementor CHOOSE Control
	 */
	function elemental_addons_text_align_choose() {
		$alignment_list = array(
			'left' => [
				'title' => esc_html__('Left', 'elemental-addons-for-elementor'),
				'icon' => 'eicon-h-align-left',
			],
			'center' => [
				'title' => esc_html__('Center', 'elemental-addons-for-elementor'),
				'icon' => 'eicon-h-align-center',
			],
			'right' => [
				'title' => esc_html__('Right', 'elemental-addons-for-elementor'),
				'icon' => 'eicon-h-align-right',
			],
		);
		return $alignment_list;
	}
}




if(!function_exists('elemental_addons_get_shortcode_snippet')) {
	function elemental_addons_get_shortcode_snippet( $shortcode_object, $params ) {
		$atts = array();

		if ( empty( $shortcode_object ) || ! is_object( $shortcode_object ) ) {
			return '';
		}

		if ( ! empty( $params ) ) {
			foreach ( $params as $key => $value ) {
				if ( is_array( $value ) || 'shortcode_snippet' === $key ) {
					continue;
				}

				$atts[] = $key . '="' . esc_attr( $value ) . '"';
			}
		}

		return sprintf(
			'<textarea rows="3" readonly>[%s %s]</textarea>',
			$shortcode_object->get_name(),
			implode( ' ', $atts )
		);
	}
}




if(!function_exists('elemental_addons_isotope_gutter_list_elementor')) {
	/**
	 * Masorny Gutter list Elementor
	 */
	function elemental_addons_isotope_gutter_list_elementor() {
		$gutter_list = array(
			'gutter' 		=>  esc_html__( 'Default', 'elemental-addons-for-elementor' ),
			'gutter-0'		=>  '0',
			'gutter-2'  	=>  '2px',
			'gutter-5'  	=>  '5px',
			'gutter-10'  	=>  '10px',
			'gutter-15'  	=>  '15px',
			'gutter-20'  	=>  '20px',
			'gutter-30'  	=>  '30px',
			'gutter-40'  	=>  '40px',
			'gutter-50'  	=>  '50px',
			'gutter-60'  	=>  '60px',
		);
		return $gutter_list;
	}
}



if(!function_exists('elemental_addons_disply_type_list_elementor')) {
	/**
	 * Display Property list Elementor
	 */
	function elemental_addons_disply_type_list_elementor() {
		$list = array(
			'flex' => esc_html__('Flex', 'elemental-addons-for-elementor'),
			'block' => esc_html__('Block', 'elemental-addons-for-elementor'),
			'inline' => esc_html__('Inline', 'elemental-addons-for-elementor'),
			'inline-flex' => esc_html__('Inline Flex', 'elemental-addons-for-elementor'),
			'inline-block' => esc_html__('Inline Block', 'elemental-addons-for-elementor'),
			'inherit' => esc_html__('Inherit', 'elemental-addons-for-elementor'),
			'initial' => esc_html__('Initial', 'elemental-addons-for-elementor'),
		);
		return $list;
	}
}



if(!function_exists('elemental_addons_disply_flex_horizontal_align_elementor')) {
	/**
	 * Horizontal Align list Elementor
	 */
	function elemental_addons_disply_flex_horizontal_align_elementor() {
		$list = array(
			'' => esc_html__( 'Default', 'elemental-addons-for-elementor' ),
			'flex-start' => esc_html__( 'Start', 'elemental-addons-for-elementor' ),
			'center' => esc_html__( 'Center', 'elemental-addons-for-elementor' ),
			'flex-end' => esc_html__( 'End', 'elemental-addons-for-elementor' ),
			'space-between' => esc_html__( 'Space Between', 'elemental-addons-for-elementor' ),
			'space-around' => esc_html__( 'Space Around', 'elemental-addons-for-elementor' ),
			'space-evenly' => esc_html__( 'Space Evenly', 'elemental-addons-for-elementor' ),
		);
		return $list;
	}
}



if(!function_exists('elemental_addons_disply_flex_vertical_align_elementor')) {
	/**
	 * Vertical Align list Elementor
	 */
	function elemental_addons_disply_flex_vertical_align_elementor() {
		$list = array(
			'' => esc_html__( 'Default', 'elemental-addons-for-elementor' ),
			'flex-start' => esc_html__( 'Top', 'elemental-addons-for-elementor' ),
			'center' => esc_html__( 'Middle', 'elemental-addons-for-elementor' ),
			'flex-end' => esc_html__( 'Bottom', 'elemental-addons-for-elementor' ),
		);
		return $list;
	}
}



if(!function_exists('elemental_addons_disply_flex_direction_elementor')) {
	/**
	 * flex-direction list Elementor
	 */
	function elemental_addons_disply_flex_direction_elementor() {
		$list = array(
			'' => esc_html__( 'Default', 'elemental-addons-for-elementor' ),
			'row' => esc_html__( 'Displayed horizontally', 'elemental-addons-for-elementor' ),
			'row-reverse' => esc_html__( 'Displayed horizontally but in reverse order', 'elemental-addons-for-elementor' ),
			'column' => esc_html__( 'Displayed vertically, as a column', 'elemental-addons-for-elementor' ),
			'column-reverse' => esc_html__( 'Displayed vertically but in reverse order', 'elemental-addons-for-elementor' ),
		);
		return $list;
	}
}



if(!function_exists('elemental_addons_php_date_format')) {
	/**
	 * Masorny Gutter list Elementor
	 */
	function elemental_addons_php_date_format( $type = 'day' ) {
		$day_list = array(
			'd' =>  esc_html__( 'The day of the month (from 01 to 31)', 'elemental-addons-for-elementor' ),
			'D' =>  esc_html__( 'A textual representation of a day (three letters)', 'elemental-addons-for-elementor' ),
			'j' =>  esc_html__( 'The day of the month without leading zeros', 'elemental-addons-for-elementor' ),
			'l' =>  esc_html__( 'A full textual representation of a day', 'elemental-addons-for-elementor' ),
			'w' =>  esc_html__( 'A numeric representation of the day (1 for Monday, 7 for Sunday)', 'elemental-addons-for-elementor' ),
		);
		$month_list = array(
			'F' =>  esc_html__( 'A full textual representation of a month (January through December)', 'elemental-addons-for-elementor' ),
			'm' =>  esc_html__( 'A numeric representation of a month (from 01 to 12)', 'elemental-addons-for-elementor' ),
			'M' =>  esc_html__( 'A short textual representation of a month (three letters)', 'elemental-addons-for-elementor' ),
			'n' =>  esc_html__( 'A numeric representation of a month, without leading zeros', 'elemental-addons-for-elementor' ),
		);
		$year_list = array(
			'Y' =>  esc_html__( 'A four digit representation of a year', 'elemental-addons-for-elementor' ),
			'y' =>  esc_html__( 'A two digit representation of a year', 'elemental-addons-for-elementor' ),
		);



		switch ($type) {
			case 'day':
				return $day_list;
				break;
			case 'month':
				return $month_list;
				break;
			case 'year':
				return $year_list;
				break;

			default:
				return $day_list;
				break;
		}
	}
}

if(!function_exists('elemental_addons_get_elementor_templates')) {
	/**
	 * Get Elementor Templates
	 */
    function elemental_addons_get_elementor_templates() {
        $templates = get_posts([
            'post_type' => 'elementor_library',
            'posts_per_page' => -1,
        ]);

        if (!empty($templates) && !is_wp_error($templates)) {

            foreach ($templates as $template) {
                $options[$template->ID] = $template->post_title;
            }

            update_option('temp_count', $options);

            return $options ?? [];
        }
    }
}



// Return true if Elementor exists and mode is preview
if ( !function_exists( 'elemental_addons_is_edit' ) ) {
	function elemental_addons_is_edit() {
		static $is_edit = -1;
		if ( $is_edit === -1 ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				$is_edit = true;
			} else {
				$is_edit = false;
			}
		}
		return $is_edit;
	}
}
if ( !function_exists( 'elemental_addons_is_preview' ) ) {
	function elemental_addons_is_preview() {
		static $is_preview = -1;
		if ( $is_preview === -1 ) {
			if ( \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
				$is_preview = true;
			} else {
				$is_preview = false;
			}
		}
		return $is_preview;
	}
}


if ( !function_exists( 'elemental_addons_header_mobile_full_page_nav_add_class_to_body' ) ) {
	function elemental_addons_header_mobile_full_page_nav_add_class_to_body ( $classes ) {
		return $classes;
	}
}


if ( ! function_exists( 'elemental_addons_get_inline_attr' ) ) {
	/**
	 * Build one escaped HTML attribute.
	 *
	 * @param string $value Attribute value.
	 * @param string $attr  Attribute name.
	 * @return string
	 */
	function elemental_addons_get_inline_attr( $value, $attr ) {
		if ( $value === '' || $value === null ) {
			return '';
		}
		return esc_attr( $attr ) . '="' . esc_attr( $value ) . '"';
	}
}

if(!function_exists('elemental_addons_get_inline_attrs')) {
	/**
	 * Generate multiple inline attributes
	 *
	 * @param $attrs
	 *
	 * @return string
	 */
	function elemental_addons_get_inline_attrs($attrs) {
		$output = '';

		if(is_array($attrs) && count($attrs)) {
			foreach($attrs as $attr => $value) {
				$output .= ' '.elemental_addons_get_inline_attr($value, $attr);
			}
		}

		$output = ltrim($output);

		return $output;
	}
}


if(!function_exists('elemental_addons_get_inline_attributes')) {
	/**
	 * Get inline attributes and it's properties
	 */
	function elemental_addons_get_inline_attributes( $values, $attribute, $glue = '' ) {
		if( $values != '' ) {
			if( is_array( $values ) && count( $values ) ) {
				$properties = implode( $glue, $values );
			} elseif( $values !== '' ) {
				$properties = $values;
			}

			return $attribute . '="' . esc_attr($properties) . '"';
		}
		return '';
	}
}


if(!function_exists('elemental_addons_get_inline_css')) {
	/**
	 * Get inline CSS
	 */
	function elemental_addons_get_inline_css( $values ) {
		return elemental_addons_get_inline_attributes( $values, 'style', $glue = ';' );
	}
}


if(!function_exists('elemental_addons_get_inline_classes')) {
	/**
	 * Get inline classes
	 */
	function elemental_addons_get_inline_classes( $values ) {
		return elemental_addons_get_inline_attributes( $values, 'class', $glue = ' ' );
	}
}

if ( ! function_exists( 'elemental_addons_wp_enqueue_script_lightgallery' ) ) {
	/**
	 * wp_enqueue_script for lightgallery
	 */
	function elemental_addons_wp_enqueue_script_lightgallery() {
		wp_enqueue_script( 'lightgallery' );
		wp_enqueue_style( 'lightgallery' );
		wp_enqueue_script( 'jquery-mousewheel' );
		wp_enqueue_script( 'mediko-custom-lightgallery' );
	}
}

if ( ! function_exists( 'elemental_addons_no_posts_match_criteria_text' ) ) {
	/**
	 * Return no posts matched your criteria text
	 */
	function elemental_addons_no_posts_match_criteria_text() {
		return '<p>' . esc_html_e( 'Sorry, no posts matched your criteria.', 'elemental-addons-for-elementor' ) . '</p>';
	}
}

if(!function_exists('elemental_addons_if_numeric_add_suffix')) {
	/**
	 * Add Suffix from String
	 */
	function elemental_addons_if_numeric_add_suffix( $string, $suffix )
	{
		if( $string != '' && is_numeric($string) ) {
			$string = $string.$suffix;
		}
		return $string;
	}
}

if ( ! function_exists( 'elemental_addons_get_isotope_holder_ID' ) ) {
	/**
	 * Returns a unique holder ID for isotope layouts.
	 *
	 * @param string $id_prefix Prefix for the holder ID.
	 * @return string
	 */
	function elemental_addons_get_isotope_holder_ID( $id_prefix = 'id' ) {
		$random_number = wp_rand( 111111, 999999 );
		$holder_id = $id_prefix . '-holder-' . $random_number;
		return $holder_id;
	}
}




if(!function_exists('elemental_addons_heading_tag_list_all')) {
	/**
	 * Heading Tag List
	 */
	function elemental_addons_heading_tag_list_all() {
		$heading_tag_list_all = array(
			'h1' => 'h1',
			'h2' => 'h2',
			'h3' => 'h3',
			'h4' => 'h4',
			'h5' => 'h5',
			'h6' => 'h6',
			'p'  => 'p',
			'a'  => 'a',
			'span'  => 'span',
			'div'  => 'div',
		);
		return $heading_tag_list_all;
	}
}
if ( ! function_exists( 'elemental_addons_register_bootstrap_grid' ) ) {
	/**
	 * Register slim Bootstrap 5 grid stylesheet (safe to call multiple times).
	 */
	function elemental_addons_register_bootstrap_grid() {
		if ( wp_style_is( 'elemental-addons-bootstrap-grid', 'registered' ) ) {
			return;
		}
		if ( ! defined( 'ELEMENTAL_ADDONS_ASSETS_URI' ) || ! defined( 'ELEMENTAL_ADDONS_VERSION' ) ) {
			return;
		}
		$direction_suffix = is_rtl() ? '.rtl' : '';
		wp_register_style(
			'elemental-addons-bootstrap-grid',
			ELEMENTAL_ADDONS_ASSETS_URI . '/css/bootstrap-grid' . $direction_suffix . '.css',
			array(),
			ELEMENTAL_ADDONS_VERSION
		);
	}
}

if ( ! function_exists( 'elemental_addons_enqueue_bootstrap_grid' ) ) {
	/**
	 * Enqueue Bootstrap 5 grid CSS for skins that use .row / .col-* / .g-* markup.
	 * Skips when the active theme already provides Bootstrap.
	 */
	function elemental_addons_enqueue_bootstrap_grid() {
		if ( wp_style_is( 'bootstrap', 'enqueued' ) || wp_style_is( 'bootstrap-grid', 'enqueued' ) || wp_style_is( 'elemental-addons-bootstrap-grid', 'enqueued' ) ) {
			return;
		}

		if ( wp_style_is( 'bootstrap', 'registered' ) ) {
			wp_enqueue_style( 'bootstrap' );
			return;
		}

		if ( wp_style_is( 'bootstrap-grid', 'registered' ) ) {
			wp_enqueue_style( 'bootstrap-grid' );
			return;
		}

		elemental_addons_register_bootstrap_grid();
		wp_enqueue_style( 'elemental-addons-bootstrap-grid' );
	}
}

if ( ! function_exists( 'elemental_addons_enqueue_font_awesome' ) ) {
	/**
	 * Enqueue Font Awesome brands/solid from Elementor assets for hardcoded fab/fas icons.
	 */
	function elemental_addons_enqueue_font_awesome() {
		if ( ! defined( 'ELEMENTOR_ASSETS_URL' ) ) {
			return;
		}

		$fa_css = ELEMENTOR_ASSETS_URL . 'lib/font-awesome/css/';
		$ver    = defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : ( defined( 'ELEMENTAL_ADDONS_VERSION' ) ? ELEMENTAL_ADDONS_VERSION : '5.15.3' );

		if ( ! wp_style_is( 'elemental-addons-fa', 'registered' ) ) {
			wp_register_style( 'elemental-addons-fa', $fa_css . 'fontawesome.min.css', array(), $ver );
		}
		if ( ! wp_style_is( 'elemental-addons-fa-brands', 'registered' ) ) {
			wp_register_style( 'elemental-addons-fa-brands', $fa_css . 'brands.min.css', array( 'elemental-addons-fa' ), $ver );
		}
		if ( ! wp_style_is( 'elemental-addons-fa-solid', 'registered' ) ) {
			wp_register_style( 'elemental-addons-fa-solid', $fa_css . 'solid.min.css', array( 'elemental-addons-fa' ), $ver );
		}

		wp_enqueue_style( 'elemental-addons-fa-brands' );
		wp_enqueue_style( 'elemental-addons-fa-solid' );
	}
}
