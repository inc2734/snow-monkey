<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/design/sections/header/controls/hamburger-btn-position.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'hamburger-btn-position',
	array(
		'default' => 'right',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'hamburger-btn-position',
			array(
				'label'    => __( 'Hamberger button position', 'snow-monkey' ),
				'priority' => 100,
				'choices'  => array(
					'left'  => __( 'Left', 'snow-monkey' ),
					'right' => __( 'Right', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'drawer-nav' );
		$control->join( $section )->join( $panel );
	}
);
