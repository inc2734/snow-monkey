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
	'home-page-container',
	array(
		'default' => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'home-page-container',
			array(
				'label'           => __( 'Add side padding to content area of homepage', 'snow-monkey' ),
				'priority'        => 110,
				'active_callback' => new Control_Visibility(
					static function () {
						$page_on_front        = get_option( 'page_on_front' );
						$use_static_frontpage = 'page' === get_option( 'show_on_front' ) && ! empty( $page_on_front );
						$is_one_column_full   = 'one-column-full' === \Inc2734\WP_View_Controller\Bootstrap::get_layout();

						$active = $is_one_column_full && $use_static_frontpage;

						return $active;
					}
				),
			)
		);

		$section = Framework::get_section( 'static_front_page' );
		$control->join( $section );
	}
);
