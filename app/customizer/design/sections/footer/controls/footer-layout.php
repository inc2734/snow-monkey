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
	'footer-layout',
	array(
		'default' => 'footer',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'footer-layout',
			array(
				'label'    => __( 'Footer layout', 'snow-monkey' ),
				'priority' => 100,
				'choices'  => Helper::get_footer_templates(),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'footer' );
		$control->join( $section )->join( $panel );
	}
);
