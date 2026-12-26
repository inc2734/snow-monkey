<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/google-analytics/controls/for-logged-in.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'mwt-google-analytics-for-loggedin',
	array(
		'default' => true,
		'type'    => 'option',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'mwt-google-analytics-for-loggedin',
			array(
				'label'    => __( 'Don\'t output tags to logged-in users', 'snow-monkey' ),
				'priority' => 110,
			)
		);

		$panel   = Framework::get_panel( 'seo' );
		$section = Framework::get_section( 'google-analytics' );
		$control->join( $section )->join( $panel );
	}
);
