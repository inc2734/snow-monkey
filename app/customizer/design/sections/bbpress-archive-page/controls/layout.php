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
	'bbpress-archive-page-layout',
	array(
		'default' => '',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'bbpress-archive-page-layout',
			array(
				'label'    => __( 'bbPress archive page layout', 'snow-monkey' ),
				'priority' => 100,
				'choices'  => array_merge(
					array(
						'' => __( 'Same as the page layout', 'snow-monkey' ),
					),
					Helper::get_wrapper_templates()
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-bbpress-archive-page' );
		$control->join( $section )->join( $panel );
	}
);
