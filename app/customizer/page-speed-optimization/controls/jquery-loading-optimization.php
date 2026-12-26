<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'jquery-loading-optimization',
	array(
		'default' => false,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'jquery-loading-optimization',
			array(
				'label'       => __( 'Optimize the jQuery loading', 'snow-monkey' ),
				'description' => __( 'Load jQuery and other scripts as defer + head as much as possible. Depending on your plugins and child theme, JavaScript error may occur.', 'snow-monkey' ),
				'priority'    => 105,
			)
		);

		$section = Framework::get_section( 'page-speed-optimization' );
		$control->join( $section );
	}
);
