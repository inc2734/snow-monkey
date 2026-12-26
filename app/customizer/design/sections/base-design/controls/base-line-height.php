<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'base-line-height',
	array(
		'default' => 1.8,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'number',
			'base-line-height',
			array(
				'label'       => __( 'Base line height', 'snow-monkey' ),
				'priority'    => 112,
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 3,
					'step' => 0.1,
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
