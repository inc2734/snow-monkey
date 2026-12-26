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
			'entries',
			array(
				'title'       => __( 'Entries', 'snow-monkey' ),
				'description' => __( 'This is the setting for the entries section of "Posts".', 'snow-monkey' ),
				'priority'    => 130,
			)
		);
	}
);
