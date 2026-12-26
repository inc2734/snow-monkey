<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::setting(
	'home-page-header-position',
	array(
		'default' => 'inherit',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'home-page-header-position',
			array(
				'label'    => __( 'Overwrite header position for mobile', 'snow-monkey' ),
				'priority' => 140,
				'choices'  => array_merge(
					array(
						'inherit' => __( 'Do not overwrite', 'snow-monkey' ),
					),
					Helper::header_position_choices()
				),
			)
		);

		$section = Framework::get_section( 'static_front_page' );
		$control->join( $section );
	}
);
