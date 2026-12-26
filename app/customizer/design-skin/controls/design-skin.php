<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'design-skin',
	array(
		'default' => 'none',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'design-skin',
			array(
				'label'       => __( 'Design skin', 'snow-monkey' ),
				'description' => __( 'If set this, please save and reload.', 'snow-monkey' ),
				'choices'     => apply_filters(
					'snow_monkey_design_skin_choices',
					array(
						'none' => __( 'None', 'snow-monkey' ),
					)
				),
			)
		);

		$section = Framework::get_section( 'design-skin' );
		$control->join( $section );
	}
);
