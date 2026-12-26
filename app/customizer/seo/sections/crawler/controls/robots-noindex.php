<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/crawler/controls/robots-noindex.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'mwt-robots-noindex',
	array(
		'type'    => 'option',
		'default' => '',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'multiple-checkbox',
			'mwt-robots-noindex',
			array(
				'label'    => __( 'noindex settings', 'snow-monkey' ),
				'priority' => 100,
				'choices'  => array(
					'category' => __( 'Set category pages to noindex', 'snow-monkey' ),
					'post_tag' => __( 'Set tag pages to noindex', 'snow-monkey' ),
					'author'   => __( 'Set author pages to noindex', 'snow-monkey' ),
					'year'     => __( 'Set year pages to noindex', 'snow-monkey' ),
					'month'    => __( 'Set month pages to noindex', 'snow-monkey' ),
					'day'      => __( 'Set day pages to noindex', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'seo' );
		$section = Framework::get_section( 'crawler' );
		$control->join( $section )->join( $panel );
	}
);
