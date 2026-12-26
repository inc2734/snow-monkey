<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/singular-post/controls/layout.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::setting(
	'post-layout',
	array(
		'default' => 'right-sidebar',
	)
);

Framework::register_ui(
	static function () {
		$wp_post_type = get_post_type_object( 'post' );

		$control = Framework::control(
			'select',
			'post-layout',
			array(
				'label'       => __( 'Page layout', 'snow-monkey' ),
				'description' => sprintf(
					/* translators: 1: Post type label */
					__( 'Select page layout for %1$s page.', 'snow-monkey' ),
					$wp_post_type->label
				),
				'priority'    => 100,
				'choices'     => Helper::get_wrapper_templates(),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-post' );
		$control->join( $section )->join( $panel );
	}
);
