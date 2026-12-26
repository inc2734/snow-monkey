<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'sub-accent-color',
	array(
		'default' => '#707593',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'color',
			'sub-accent-color',
			array(
				'label'    => __( 'Sub accent color', 'snow-monkey' ),
				'priority' => 101,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
