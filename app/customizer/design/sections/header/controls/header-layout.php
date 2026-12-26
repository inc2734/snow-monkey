<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/header/controls/header-layout.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::setting(
	'header-layout',
	array(
		'default' => 'center',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'header-layout',
			array(
				'label'    => __( 'Header layout', 'snow-monkey' ),
				'priority' => 100,
				'choices'  => Helper::get_header_templates(),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'header' );
		$control->join( $section )->join( $panel );
	}
);
