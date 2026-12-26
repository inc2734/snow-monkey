<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'header-text-color',
	array(
		'default' => '',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'color',
			'header-text-color',
			array(
				'label'    => __( 'Header text color', 'snow-monkey' ),
				'priority' => 170,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'header' );
		$control->join( $section )->join( $panel );
	}
);
