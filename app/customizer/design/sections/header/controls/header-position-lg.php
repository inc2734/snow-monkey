<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;
use Framework\Helper;

Framework::setting(
	'header-position-lg',
	array(
		'default' => '',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'header-position-lg',
			array(
				'label'           => __( 'Header position for PC', 'snow-monkey' ),
				'priority'        => 111,
				'choices'         => Helper::header_position_choices(),
				'active_callback' => new Control_Visibility(
					static function () {
						return 'left' !== get_theme_mod( 'header-layout' );
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'header' );
		$control->join( $section )->join( $panel );
	}
);
