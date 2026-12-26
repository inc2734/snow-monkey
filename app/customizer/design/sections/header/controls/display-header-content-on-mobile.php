<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/header/controls/display-header-content-on-mobile.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'display-header-content-on-mobile',
	array(
		'default' => false,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'display-header-content-on-mobile',
			array(
				'label'    => __( 'Display header content on mobile too.', 'snow-monkey' ),
				'priority' => 140,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'header' );
		$control->join( $section )->join( $panel );
	}
);
