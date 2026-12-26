<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'http2-server-push',
	array(
		'default' => false,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'http2-server-push',
			array(
				'label'    => __( 'Use HTTP2 Server Push', 'snow-monkey' ),
				'priority' => 110,
			)
		);

		$section = Framework::get_section( 'page-speed-optimization' );
		$control->join( $section );
	}
);
