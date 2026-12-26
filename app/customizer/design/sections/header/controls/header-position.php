<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/header/controls/header-position.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::setting(
	'header-position',
	array(
		'default' => 'sticky',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'header-position',
			array(
				'label'    => __( 'Header position for mobile', 'snow-monkey' ),
				'priority' => 110,
				'choices'  => Helper::header_position_choices(),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'header' );
		$control->join( $section )->join( $panel );
	}
);
