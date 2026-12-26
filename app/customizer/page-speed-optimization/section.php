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
			'page-speed-optimization',
			array(
				'title'       => __( 'Page speed optimization', 'snow-monkey' ),
				'description' => __( 'This feature is a beta version.', 'snow-monkey' ),
				'priority'    => 1070,
			)
		);
	}
);
