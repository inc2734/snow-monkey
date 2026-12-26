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
	'home-page-header-position-lg',
	array(
		'default' => 'inherit',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'home-page-header-position-lg',
			array(
				'label'           => __( 'Overwrite header position for PC', 'snow-monkey' ),
				'priority'        => 141,
				'choices'         => array_merge(
					array(
						'inherit' => __( 'Do not overwrite', 'snow-monkey' ),
					),
					Helper::header_position_choices()
				),
				'active_callback' => new Control_Visibility(
					static function () {
						return 'left' !== get_theme_mod( 'header-layout' );
					}
				),
			)
		);

		$section = Framework::get_section( 'static_front_page' );
		$control->join( $section );
	}
);
