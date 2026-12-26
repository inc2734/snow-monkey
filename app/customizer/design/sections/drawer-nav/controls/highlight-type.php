<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'drawer-nav-highlight-type',
	array(
		'default' => 'background-color',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'drawer-nav-highlight-type',
			array(
				'label'    => __( 'Drawer navigation highlight type', 'snow-monkey' ),
				'priority' => 130,
				'choices'  => array(
					''                 => __( 'None', 'snow-monkey' ),
					'background-color' => __( 'Background color', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'drawer-nav' );
		$control->join( $section )->join( $panel );
	}
);
