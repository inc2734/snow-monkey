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
	'home-page-content-padding',
	array(
		'default' => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'home-page-content-padding',
			array(
				'label'           => __( 'Add vertical padding to content area of homepage', 'snow-monkey' ),
				'priority'        => 120,
				'active_callback' => new Control_Visibility(
					static function () {
						$page_on_front        = get_option( 'page_on_front' );
						$use_static_frontpage = 'page' === get_option( 'show_on_front' ) && ! empty( $page_on_front );

						return $use_static_frontpage;
					}
				),
			)
		);

		$section = Framework::get_section( 'static_front_page' );
		$control->join( $section );
		$control->partial(
			array(
				'selector' => '.p-section-front-page-content',
			)
		);
	}
);
