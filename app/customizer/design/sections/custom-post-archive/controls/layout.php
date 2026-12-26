<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

$custom_post_types = Helper::get_custom_post_types();

foreach ( $custom_post_types as $custom_post_type ) {
	Framework::setting(
		'archive-' . $custom_post_type . '-layout',
		array(
			'default' => '',
		)
	);
}

Framework::register_ui(
	static function () use ( $custom_post_types ) {
		$panel = Framework::get_panel( 'design' );

		foreach ( $custom_post_types as $custom_post_type ) {
			$custom_post_type_object = get_post_type_object( $custom_post_type );
			$control                 = Framework::control(
				'select',
				'archive-' . $custom_post_type . '-layout',
				array(
					'label'       => __( 'Page layout', 'snow-monkey' ),
					'description' => sprintf(
						/* translators: 1: archive */
						__( 'Select page layout for %1$s page.', 'snow-monkey' ),
						sprintf(
							/* translators: 1: Custom post type label */
							__( '%1$s archive', 'snow-monkey' ),
							$custom_post_type_object->label
						)
					),
					'priority'    => 110,
					'choices'     => array_merge(
						array(
							'' => __( 'Same as the post archive page layout', 'snow-monkey' ),
						),
						Helper::get_wrapper_templates()
					),
				)
			);

			$section = Framework::get_section( 'design-' . $custom_post_type . '-archive' );
			$control->join( $section )->join( $panel );
		}
	}
);
