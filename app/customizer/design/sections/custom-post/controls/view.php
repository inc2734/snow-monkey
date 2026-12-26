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
		$custom_post_type . '-view',
		array(
			'default' => '',
		)
	);
}

Framework::register_ui(
	static function () use ( $custom_post_types ) {
		$panel = Framework::get_panel( 'design' );

		foreach ( $custom_post_types as $custom_post_type ) {
			$control = Framework::control(
				'select',
				$custom_post_type . '-view',
				array(
					'label'       => __( 'View template', 'snow-monkey' ),
					'description' => __( 'Select the view template to use.', 'snow-monkey' ),
					'priority'    => 110,
					'choices'     => array(
						''     => __( 'Default', 'snow-monkey' ),
						'post' => __( 'The view template of the post', 'snow-monkey' ),
						'page' => __( 'The view template of the page', 'snow-monkey' ),
					),
				)
			);

			$section = Framework::get_section( 'design-' . $custom_post_type );
			$control->join( $section )->join( $panel );
		}
	}
);
