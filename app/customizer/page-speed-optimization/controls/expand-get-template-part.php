<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'expand-get-template-part',
	array(
		'default' => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'expand-get-template-part',
			array(
				'label'       => __( 'Extends get_template_part()', 'snow-monkey' ),
				'description' => __( 'When disabled, customization by code may not be reflected. For details, please refer to the manual on the official website.', 'snow-monkey' ),
				'priority'    => 240,
			)
		);

		$section = Framework::get_section( 'page-speed-optimization' );
		$control->join( $section );
	}
);
