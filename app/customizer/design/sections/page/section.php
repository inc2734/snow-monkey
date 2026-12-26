<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer;

Framework::register_ui(
	static function () {
		Framework::section(
			'design-page',
			array(
				'title'           => __( 'Pages settings', 'snow-monkey' ),
				'priority'        => 140,
				'active_callback' => function ( $section = null ) {
					if ( Customizer::is_listing_section( $section ) ) {
						return true;
					}

					return ( is_page() && ! is_front_page() );
				},
			)
		);
	}
);
