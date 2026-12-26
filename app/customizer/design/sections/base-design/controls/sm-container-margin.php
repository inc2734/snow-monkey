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
	'sm-container-margin',
	array(
		'default' => '',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'sm-container-margin',
			array(
				'label'    => __( 'Container left/right spaces on mobile device', 'snow-monkey' ),
				'priority' => 150,
				'choices'  => array(
					's' => __( 'Narrow', 'snow-monkey' ),
					''  => __( 'Standard', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
