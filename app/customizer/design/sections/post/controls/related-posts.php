<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::setting(
	'mwt-display-related-posts',
	array(
		'type'    => 'option',
		'default' => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'mwt-display-related-posts',
			array(
				'label'    => __( 'Display related posts in posts', 'snow-monkey' ),
				'priority' => 130,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-post' );
		$control->join( $section )->join( $panel );
	}
);
