<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/header/controls/header-content.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'textarea',
			'header-content',
			array(
				'label'       => __( 'Header contents', 'snow-monkey' ),
				'description' => __( 'Displayed at only PC size.', 'snow-monkey' ),
				'priority'    => 130,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'header' );
		$control->join( $section )->join( $panel );
	}
);
