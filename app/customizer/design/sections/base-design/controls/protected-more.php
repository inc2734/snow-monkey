<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'mwt-protected-more',
	array(
		'type'    => 'option',
		'default' => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'mwt-protected-more',
			array(
				'label'    => __( 'If the post using more tag and password protect at the same time, display contents before more tag', 'snow-monkey' ),
				'priority' => 240,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
