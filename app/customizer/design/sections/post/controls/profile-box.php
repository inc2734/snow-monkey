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
	'mwt-display-profile-box',
	array(
		'transport' => 'postMessage',
		'type'      => 'option',
		'default'   => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'mwt-display-profile-box',
			array(
				'label'    => __( 'Display profile box in posts', 'snow-monkey' ),
				'priority' => 120,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-post' );
		$control->join( $section )->join( $panel );
		$control->partial(
			array(
				'selector'            => '.wp-profile-box',
				'container_inclusive' => true,
				'render_callback'     => function () {
					if ( get_option( 'mwt-display-profile-box' ) ) {
						Helper::get_template_part( 'template-parts/common/profile-box' );
					}
				},
			)
		);
	}
);
