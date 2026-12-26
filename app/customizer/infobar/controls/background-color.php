<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

// Resolve the accent color only after its default has been registered.
add_action(
	'snow_monkey_post_load_customizer',
	static function () {
		Framework::setting(
			'infobar-background-color',
			array(
				'default' => (string) get_theme_mod( 'accent-color' ),
			)
		);
	},
	PHP_INT_MIN
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'color',
			'infobar-background-color',
			array(
				'label'    => __( 'Background color', 'snow-monkey' ),
				'priority' => 130,
			)
		);

		$section = Framework::get_section( 'infobar' );
		$control->join( $section );
	}
);
