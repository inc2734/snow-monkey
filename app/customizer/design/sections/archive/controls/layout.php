<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/archive-page/controls/layout.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::setting(
	'archive-post-layout',
	array(
		'default' => 'one-column',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'archive-post-layout',
			array(
				'label'       => __( 'Page layout', 'snow-monkey' ),
				'description' => sprintf(
					/* translators: 1: archive */
					__( 'Select page layout for %1$s page.', 'snow-monkey' ),
					__( 'archive', 'snow-monkey' )
				),
				'choices'     => Helper::get_wrapper_templates(),
				'priority'    => 100,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-archive' );
		$control->join( $section )->join( $panel );
	}
);
