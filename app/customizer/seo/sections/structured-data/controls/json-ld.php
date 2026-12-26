<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/structured-data/controls/json-ld.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'mwt-json-ld',
	array(
		'type'    => 'option',
		'default' => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'mwt-json-ld',
			array(
				'label'    => __( 'Output structred data (JSON+LD)', 'snow-monkey' ),
				'priority' => 100,
			)
		);

		$panel   = Framework::get_panel( 'seo' );
		$section = Framework::get_section( 'json-ld' );
		$control->join( $section )->join( $panel );
	}
);
