<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'infobar-font-color',
	array(
		'default' => '#fff',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'color',
			'infobar-font-color',
			array(
				'label'    => __( 'Text color', 'snow-monkey' ),
				'priority' => 120,
			)
		);

		$section = Framework::get_section( 'infobar' );
		$control->join( $section );
	}
);
