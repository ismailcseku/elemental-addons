<?php
/**
 * Registry of every Elementor widget shipped by Kodely Widgets.
 *
 * @package Elemental_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ns = 'ElementalAddons\\Widgets\\';

return array(

	'general' => array(
		'label'       => esc_html__( 'Content Widgets', 'kodely-widgets-for-elementor' ),
		'description' => esc_html__( 'Blocks for teams, services, galleries, testimonials, and features.', 'kodely-widgets-for-elementor' ),
		'widgets'     => array(
			'team-block' => array(
				'label'  => esc_html__( 'Team Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TeamBlock\\TM_Elementor_TeamBlock',
				'folder' => 'widgets/team-block',
			),
			'testimonial-block' => array(
				'label'  => esc_html__( 'Testimonial Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TestimonialBlock\\TM_Elementor_TestimonialBlock',
				'folder' => 'widgets/testimonial-block',
			),
			'service-block' => array(
				'label'  => esc_html__( 'Service Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'ServiceBlock\\TM_Elementor_ServiceBlock',
				'folder' => 'widgets/service-block',
			),
			'image-gallery' => array(
				'label'  => esc_html__( 'Image Gallery', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'ImageGallery\\TM_Elementor_Image_Gallery',
				'folder' => 'widgets/image-gallery',
			),
			'features-block' => array(
				'label'  => esc_html__( 'Features Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'FeaturesBlock\\TM_Elementor_FeaturesBlock',
				'folder' => 'widgets/features-block',
			),
		),
	),

	'core' => array(
		'label'       => esc_html__( 'Core Widgets', 'kodely-widgets-for-elementor' ),
		'description' => esc_html__( 'Accordion.', 'kodely-widgets-for-elementor' ),
		'widgets'     => array(
			'accordion' => array(
				'label'  => esc_html__( 'Accordion', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'Accordion\\TM_Elementor_Accordion',
				'folder' => 'widgets/accordion',
			),
		),
	),

);
