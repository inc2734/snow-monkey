<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/ogp/controls/og-image.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'image',
			'mwt-default-og-image',
			array(
				'label'       => __( 'Default OGP image', 'snow-monkey' ),
				'description' => __( 'If a featured image is set in an article, that the featured image is used, if not set, this image will be used.', 'snow-monkey' ),
				'priority'    => 110,
				'type'        => 'option',
			)
		);

		$panel   = Framework::get_panel( 'seo' );
		$section = Framework::get_section( 'ogp' );
		$control->join( $section )->join( $panel );
	}
);
