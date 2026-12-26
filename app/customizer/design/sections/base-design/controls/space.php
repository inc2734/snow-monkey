<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::setting(
	'space',
	array(
		'default' => 1.8,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'number',
			'space',
			array(
				'label'       => __( 'White space size', 'snow-monkey' ),
				'description' => __( 'Default: ', 'snow-monkey' ) . '1.8',
				'priority'    => 161,
				'input_attrs' => array(
					'min'  => .8,
					'max'  => 2.8,
					'step' => 0.1,
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
