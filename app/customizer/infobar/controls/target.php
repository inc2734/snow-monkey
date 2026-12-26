<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

Framework::setting(
	'infobar-link-target',
	array(
		'default'           => '_self',
		'validate_callback' => static function ( $validity, $value, $setting ) {
			$control = $setting->manager->get_control( $setting->id );
			if ( ! $control || ! is_string( $value ) || ! array_key_exists( $value, (array) $control->choices ) ) {
				$validity->add( 'invalid_choice', __( 'Please select a valid infobar link target.', 'snow-monkey' ) );
			}
			return $validity;
		},
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'infobar-link-target',
			array(
				'label'           => __( 'Infobar link target', 'snow-monkey' ),
				'priority'        => 111,
				'choices'         => array(
					'_self'   => esc_html__( 'Open in the same window', 'snow-monkey' ),
					'_target' => esc_html__( 'Open in new window', 'snow-monkey' ),
				),
				'active_callback' => new Control_Visibility(
					static function () {
						return ! empty( get_theme_mod( 'infobar-url' ) );
					}
				),
			)
		);

		$section = Framework::get_section( 'infobar' );
		$control->join( $section );
	}
);
