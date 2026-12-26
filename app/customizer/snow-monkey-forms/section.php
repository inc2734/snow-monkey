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
			'snow-monkey-forms',
			array(
				'title'           => __( 'Snow Monkey Forms', 'snow-monkey' ),
				'priority'        => 1080,
				'active_callback' => function () {
					return defined( 'SNOW_MONKEY_FORMS_PATH' );
				},
			)
		);
	}
);
