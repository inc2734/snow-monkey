<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/design/sections/base-design/controls/custom-logo-scale.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;
use Framework\Helper;

Framework::setting(
	'sm-logo-scale',
	array(
		'default' => 25,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'number',
			'sm-logo-scale',
			array(
				'label'           => __( 'Custom logo scale (%) on mobile device', 'snow-monkey' ),
				'priority'        => 130,
				'input_attrs'     => array(
					'min' => 1,
					'max' => 50,
				),
				'active_callback' => new Control_Visibility(
					static function () {
						if ( ! Helper::use_auto_custom_logo_size() ) {
							return false;
						}

						$custom_logo = get_custom_logo();
						if ( ! $custom_logo ) {
							return false;
						}

						preg_match( '/height="(\d+(\.\d+)?)"/', $custom_logo, $reg );
						if ( ! isset( $reg[1] ) ) {
							return false;
						}

						return true;
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
