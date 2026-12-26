<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'infobar-position',
	array(
		'default' => 'header-bottom',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'infobar-position',
			array(
				'label'       => __( 'Infobar position', 'snow-monkey' ),
				'description' => __( 'Depending on the "Header position" setting, it may not appear in the specified position.', 'snow-monkey' ),
				'priority'    => 150,
				'choices'     => array(
					'header-top'    => esc_html__( 'Header top', 'snow-monkey' ),
					'header-bottom' => esc_html__( 'Header bottom', 'snow-monkey' ),
				),
			)
		);

		$section = Framework::get_section( 'infobar' );
		$control->join( $section );
	}
);
