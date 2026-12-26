<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'cache-nav-menus',
	array(
		'default' => false,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'cache-nav-menus',
			array(
				'label'    => __( 'Caching nav menus', 'snow-monkey' ),
				'priority' => 220,
			)
		);

		$section = Framework::get_section( 'page-speed-optimization' );
		$control->join( $section );
	}
);
