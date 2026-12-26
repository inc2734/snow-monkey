<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::register_ui(
	static function () {
		Framework::section(
			'drawer-nav',
			array(
				'title'    => __( 'Drawer navigation', 'snow-monkey' ),
				'priority' => 125,
			)
		);
	}
);
