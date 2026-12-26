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
	'gnav-alignment',
	array(
		'default' => 'right',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'gnav-alignment',
			array(
				'label'           => __( 'Global navigation alignment', 'snow-monkey' ),
				'priority'        => 101,
				'choices'         => array(
					'right'  => __( 'Right', 'snow-monkey' ),
					'center' => __( 'Center', 'snow-monkey' ),
					'left'   => __( 'Left', 'snow-monkey' ),
				),
				'active_callback' => new Control_Visibility(
					static function () {
						return '1row' === get_theme_mod( 'header-layout' );
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'header' );
		$control->join( $section )->join( $panel );
	}
);
