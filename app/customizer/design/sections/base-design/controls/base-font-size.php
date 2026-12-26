<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'base-font-size',
	array(
		'default' => 16,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'number',
			'base-font-size',
			array(
				'label'    => __( 'Base font size(px)', 'snow-monkey' ),
				'priority' => 110,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
