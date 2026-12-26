<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/twitter-cards/controls/twitter-cards.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'mwt-twitter-card',
	array(
		'default' => 'summary',
		'type'    => 'option',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'mwt-twitter-card',
			array(
				'label'       => __( 'twitter:card', 'snow-monkey' ),
				'description' => __( 'Twitter Cards format', 'snow-monkey' ),
				'priority'    => 100,
				'choices'     => array(
					''                    => __( 'Do not use', 'snow-monkey' ),
					'summary'             => 'Summary Card',
					'summary_large_image' => 'Summary Card with Large Image',
				),
			)
		);

		$panel   = Framework::get_panel( 'seo' );
		$section = Framework::get_section( 'twitter-cards' );
		$control->join( $section )->join( $panel );
	}
);
