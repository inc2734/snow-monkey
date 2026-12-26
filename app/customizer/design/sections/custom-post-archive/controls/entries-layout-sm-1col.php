<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;
use Framework\Helper;

$custom_post_types = Helper::get_custom_post_types();

foreach ( $custom_post_types as $custom_post_type ) {
	Framework::setting(
		$custom_post_type . '-entries-layout-sm-1col',
		array(
			'default'           => false,
			'sanitize_callback' => function ( $value ) use ( $custom_post_type ) {
				$is_multi_cols_pattern = in_array(
					get_theme_mod( $custom_post_type . '-entries-layout' ),
					array( 'rich-media', 'panel' ),
					true
				);
				return $is_multi_cols_pattern && $value ? $value : '';
			},
		)
	);
}

Framework::register_ui(
	static function () use ( $custom_post_types ) {
		$panel = Framework::get_panel( 'design' );

		foreach ( $custom_post_types as $custom_post_type ) {
			$control = Framework::control(
				'checkbox',
				$custom_post_type . '-entries-layout-sm-1col',
				array(
					'label'           => __( 'Make the entries one column on mobile device', 'snow-monkey' ),
					'priority'        => 170,
					'active_callback' => new Control_Visibility(
						static function () use ( $custom_post_type ) {
							$is_multi_cols_pattern = in_array(
								get_theme_mod( $custom_post_type . '-entries-layout' ),
								array( 'rich-media', 'panel' ),
								true
							);
							return $is_multi_cols_pattern;
						}
					),
				)
			);

			$section = Framework::get_section( 'design-' . $custom_post_type . '-archive' );
			$control->join( $section )->join( $panel );
		}
	}
);
