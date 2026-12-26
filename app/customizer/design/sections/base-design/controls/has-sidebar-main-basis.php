<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'text',
			'has-sidebar-main-basis',
			array(
				'label'       => __( 'Recommended width of the main column for templates with sidebars', 'snow-monkey' ),
				'description' => __( 'Numeric values only are treated as px.', 'snow-monkey' ),
				'priority'    => 146,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
