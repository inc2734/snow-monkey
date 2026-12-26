<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'accent-color',
	array(
		'default' => '#cd162c',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'color',
			'accent-color',
			array(
				'label'    => __( 'Accent color', 'snow-monkey' ),
				'priority' => 100,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
