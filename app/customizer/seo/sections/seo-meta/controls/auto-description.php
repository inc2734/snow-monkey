<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/seo-meta/controls/auto-description.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'mwt-auto-description',
	array(
		'type'    => 'option',
		'default' => false,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'mwt-auto-description',
			array(
				'label'    => __( 'Automatically output meta description', 'snow-monkey' ),
				'priority' => 100,
			)
		);

		$panel   = Framework::get_panel( 'seo' );
		$section = Framework::get_section( 'seo-meta' );
		$control->join( $section )->join( $panel );
	}
);
