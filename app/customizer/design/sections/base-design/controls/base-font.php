<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Framework\Helper;
use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'base-font',
	array(
		'default' => 'sans-serif',
	)
);

Framework::register_ui(
	static function () {
		$font_family_settings = Helper::get_font_family_settings();
		$choices              = array();
		foreach ( $font_family_settings as $font_family => $font_family_setting ) {
			$choices[ $font_family ] = $font_family_setting['label'];
		}

		$control = Framework::control(
			'select',
			'base-font',
			array(
				'label'    => __( 'Base font', 'snow-monkey' ),
				'priority' => 120,
				'choices'  => $choices,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
