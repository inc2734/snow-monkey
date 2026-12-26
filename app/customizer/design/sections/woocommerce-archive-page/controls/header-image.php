<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'image',
			'woocommerce-archive-header-image',
			array(
				'label'    => __( 'Featured Image', 'snow-monkey' ),
				'priority' => 110,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-woocommerce-archive-page' );
		$control->join( $section )->join( $panel );
	}
);
