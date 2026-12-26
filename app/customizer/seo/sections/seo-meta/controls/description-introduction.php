<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/seo-meta/controls/description-introduction.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'content',
			'description-introduction',
			array(
				'label'    => __( 'Meta description', 'snow-monkey' ),
				'priority' => 90,
				'content'  => __( 'The meta description is normally output only when "meta description" in the page edit screen is entered.', 'snow-monkey' ) . __( 'When "Automatically output meta description" is enabled, even if "meta description" is not entered, meta description is automatically generated from the excerpt etc. and output (excluding the archive page)', 'snow-monkey' ),
			)
		);

		$panel   = Framework::get_panel( 'seo' );
		$section = Framework::get_section( 'seo-meta' );
		$control->join( $section )->join( $panel );
	}
);
