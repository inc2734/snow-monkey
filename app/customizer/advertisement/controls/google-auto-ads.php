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
			'text',
			'mwt-google-auto-ads',
			array(
				'label'             => __( 'Google Adsense Auto Ads', 'snow-monkey' ),
				'description'       => __( 'Paste only the value of data-ad-client of script tag.', 'snow-monkey' ) . __( 'Authentication can also be performed by setting this option.', 'snow-monkey' ),
				'type'              => 'option',
				'priority'          => 105,
				'sanitize_callback' => function ( $value ) {
					return wp_strip_all_tags( $value );
				},
			)
		);

		$section = Framework::get_section( 'advertisement' );
		$control->join( $section );
	}
);
