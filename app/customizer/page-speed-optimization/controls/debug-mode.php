<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

Framework::setting(
	'debug-mode',
	array(
		'default' => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'debug-mode',
			array(
				'label'           => __( 'Enable Snow Monkey debug mode', 'snow-monkey' ),
				'description'     => __( 'For details, please refer to the manual on the official website.', 'snow-monkey' ),
				'priority'        => 245,
				'active_callback' => new Control_Visibility(
					static function () {
						return get_theme_mod( 'expand-get-template-part' ) && defined( 'WP_DEBUG' ) && WP_DEBUG;
					}
				),
			)
		);

		$section = Framework::get_section( 'page-speed-optimization' );
		$control->join( $section );
	}
);
