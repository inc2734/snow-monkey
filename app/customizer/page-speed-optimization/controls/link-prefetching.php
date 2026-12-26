<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'use-link-prefetching',
	array(
		'default' => false,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'use-link-prefetching',
			array(
				'label'    => __( 'Use link prefetching', 'snow-monkey' ),
				'priority' => 180,
			)
		);

		$section = Framework::get_section( 'page-speed-optimization' );
		$control->join( $section );
	}
);
