<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'infobar-align',
	array(
		'default' => 'left',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'infobar-align',
			array(
				'label'    => __( 'Infobar text alignment', 'snow-monkey' ),
				'priority' => 140,
				'choices'  => array(
					'left'   => esc_html__( 'Left', 'snow-monkey' ),
					'center' => esc_html__( 'Center', 'snow-monkey' ),
					'right'  => esc_html__( 'Right', 'snow-monkey' ),
				),
			)
		);

		$section = Framework::get_section( 'infobar' );
		$control->join( $section );
	}
);
