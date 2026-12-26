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
	'md-footer-widget-area-column-size',
	array(
		'default' => '1-1',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'md-footer-widget-area-column-size',
			array(
				'label'           => __( 'Number of columns in the footer widget area on tablet', 'snow-monkey' ),
				'priority'        => 111,
				'choices'         => array(
					'1-1' => __( '1 column', 'snow-monkey' ),
					'1-2' => __( '2 columns', 'snow-monkey' ),
					'1-3' => __( '3 columns', 'snow-monkey' ),
					'1-4' => __( '4 columns', 'snow-monkey' ),
				),
				'active_callback' => new Control_Visibility(
					static function () {
						return Helper::is_active_sidebar( 'footer-widget-area' );
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'footer' );
		$control->join( $section )->join( $panel );
	}
);
