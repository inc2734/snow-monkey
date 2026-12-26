<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'post-entries-gap',
	array(
		'default' => '',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'post-entries-gap',
			array(
				'label'    => __( 'The gap between each item in the entries', 'snow-monkey' ),
				'priority' => 110,
				'choices'  => array(
					''  => __( 'Default', 'snow-monkey' ),
					's' => __( 'S', 'snow-monkey' ),
					'm' => __( 'M', 'snow-monkey' ),
					'l' => __( 'L', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'entries' );
		$control->join( $section )->join( $panel );
	}
);
