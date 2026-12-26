<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Framework\Helper;
use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

$font_family_settings = Helper::get_font_family_settings();
foreach ( $font_family_settings as $font_family => $font_family_setting ) {
	if ( ! isset( $font_family_setting['default'] ) || ! isset( $font_family_setting['variation'] ) ) {
		continue;
	}

	Framework::setting(
		$font_family . '-font-weight',
		array(
			'default'           => $font_family_setting['default'],
			'sanitize_callback' => function ( $value ) use ( $font_family_setting ) {
				return $value ? $value : $font_family_setting['default'];
			},
		)
	);

	Framework::register_ui(
		static function () use ( $font_family, $font_family_setting ) {
			$choices = array();
			foreach ( $font_family_setting['variation'] as $weight => $variation ) {
				$choices[ $weight ] = $variation['label'];
			}
			ksort( $choices );

			$control = Framework::control(
				'multiple-checkbox',
				$font_family . '-font-weight',
				array(
					'label'           => __( 'Font weight', 'snow-monkey' ),
					'priority'        => 121,
					'choices'         => $choices,
					'active_callback' => new Control_Visibility(
						static function () use ( $font_family ) {
							return get_theme_mod( 'base-font' ) === $font_family;
						}
					),
				)
			);

			$panel   = Framework::get_panel( 'design' );
			$section = Framework::get_section( 'base-design' );
			$control->join( $section )->join( $panel );
		}
	);
}
