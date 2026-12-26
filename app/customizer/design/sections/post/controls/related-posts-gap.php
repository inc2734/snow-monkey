<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;
use Framework\Helper;

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'related-posts-gap',
			array(
				'label'           => __( 'The gap between each item in the related posts', 'snow-monkey' ),
				'priority'        => 141,
				'default'         => '',
				'choices'         => array(
					''  => __( 'Default', 'snow-monkey' ),
					's' => __( 'S', 'snow-monkey' ),
					'm' => __( 'M', 'snow-monkey' ),
					'l' => __( 'L', 'snow-monkey' ),
				),
				'active_callback' => new Control_Visibility(
					static function () {
						return get_option( 'mwt-display-related-posts' ) ? true : false;
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-post' );
		$control->join( $section )->join( $panel );
	}
);
