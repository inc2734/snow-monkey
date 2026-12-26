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
	'posts-page-display-title',
	array(
		'default' => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'posts-page-display-title',
			array(
				'label'           => __( 'Display posts page title', 'snow-monkey' ),
				'priority'        => 210,
				'active_callback' => new Control_Visibility(
					static function () {
						$page_on_front = get_option( 'page_on_front' );
						return 'page' === get_option( 'show_on_front' ) && ! empty( $page_on_front );
					}
				),
			)
		);

		$section = Framework::get_section( 'static_front_page' );
		$control->join( $section );
	}
);
