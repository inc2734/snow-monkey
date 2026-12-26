<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'drawer-nav-type',
	array(
		'default' => '',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'drawer-nav-type',
			array(
				'label'    => __( 'Drawer navigation type', 'snow-monkey' ),
				'priority' => 110,
				'choices'  => array(
					''        => __( 'Default', 'snow-monkey' ),
					'overall' => __( 'Overall', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'drawer-nav' );
		$control->join( $section )->join( $panel );
	}
);
