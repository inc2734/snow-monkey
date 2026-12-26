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
	'lg-container-margin',
	array(
		'default' => '',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'lg-container-margin',
			array(
				'label'    => __( 'Container left/right spaces on PC', 'snow-monkey' ),
				'priority' => 151,
				'choices'  => array(
					''  => __( 'Standard', 'snow-monkey' ),
					'l' => __( 'Wide', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
