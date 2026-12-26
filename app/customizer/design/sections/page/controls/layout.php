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
	'page-layout',
	array(
		'default' => '',
	)
);

Framework::register_ui(
	static function () {
		$wp_post_type = get_post_type_object( 'page' );

		$control = Framework::control(
			'select',
			'page-layout',
			array(
				'label'       => __( 'Page layout', 'snow-monkey' ),
				'description' => sprintf(
					/* translators: 1: Post type label */
					__( 'Select page layout for %1$s page.', 'snow-monkey' ),
					$wp_post_type->label
				),
				'priority'    => 100,
				'choices'     => array_merge(
					array(
						'' => __( 'Same as the post page layout', 'snow-monkey' ),
					),
					Helper::get_wrapper_templates()
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-page' );
		$control->join( $section )->join( $panel );
	}
);
