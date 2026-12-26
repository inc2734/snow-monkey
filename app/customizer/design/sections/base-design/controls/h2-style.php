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

Framework::setting(
	'h2-style',
	array(
		'default' => 'standard',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'h2-style',
			array(
				// translators: %1$s: heading element.
				'label'           => sprintf( __( 'Design of the %1$s in articles', 'snow-monkey' ), 'h2' ),
				'priority'        => 270,
				'choices'         => array(
					''         => __( 'None', 'snow-monkey' ),
					'standard' => __( 'Standard', 'snow-monkey' ),
				),
				'active_callback' => new Control_Visibility(
					static function () {
						$handle = Helper::get_main_style_handle() . '-theme';
						return wp_style_is( $handle ) && wp_styles()->registered[ $handle ]->src;
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
