<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'footer-alignfull',
	array(
		'default' => false,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'footer-alignfull',
			array(
				'label'    => __( 'Make footer full width', 'snow-monkey' ),
				'priority' => 150,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'footer' );
		$control->join( $section )->join( $panel );
	}
);
