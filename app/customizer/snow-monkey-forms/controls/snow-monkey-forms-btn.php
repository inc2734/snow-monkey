<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'snow-monkey-forms-btn',
	array(
		'default' => false,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'snow-monkey-forms-btn',
			array(
				'label'    => __( 'Use accent colors for buttons.', 'snow-monkey' ),
				'priority' => 100,
			)
		);

		$section = Framework::get_section( 'snow-monkey-forms' );
		$control->join( $section );
	}
);
