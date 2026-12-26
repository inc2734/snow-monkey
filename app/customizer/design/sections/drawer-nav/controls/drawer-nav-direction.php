<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

Framework::setting(
	'drawer-nav-direction',
	array(
		'default' => '',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'drawer-nav-direction',
			array(
				'label'           => __( 'Drawer navigation direction', 'snow-monkey' ),
				'priority'        => 120,
				'choices'         => array(
					''      => __( 'Default', 'snow-monkey' ),
					'right' => __( 'Display from right', 'snow-monkey' ),
					'left'  => __( 'Display from left', 'snow-monkey' ),
				),
				'active_callback' => new Control_Visibility(
					static function () {
						return 'overall' !== get_theme_mod( 'drawer-nav-type' );
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'drawer-nav' );
		$control->join( $section )->join( $panel );
	}
);
