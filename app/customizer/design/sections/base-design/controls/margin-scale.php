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
	'margin-scale',
	array(
		'default' => 1,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'number',
			'margin-scale',
			array(
				'label'       => __( 'White space size between elements', 'snow-monkey' ),
				'description' => __( 'Default: ', 'snow-monkey' ) . '1',
				'priority'    => 160,
				'input_attrs' => array(
					'min'  => .5,
					'max'  => 2,
					'step' => 0.1,
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
