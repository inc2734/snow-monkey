<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.2.0
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::control(
	'select',
	'fontawesome-loading-method',
	array(
		'default'          => \Snow_Monkey\FontAwesome\legacy_method(),
		'ui_args_callback' => function () {
			return array(
				'label'       => __( 'Font Awesome loading method', 'snow-monkey' ),
				'description' => __( 'SVG + CSS supports the same icons as lightweight JavaScript. Choose standard JavaScript to use other icons in posts or customizations.', 'snow-monkey' ),
				'priority'    => 170,
				'choices'     => array(
					'svg'         => __( 'SVG + CSS (recommended)', 'snow-monkey' ),
					'lightweight' => __( 'JavaScript (lightweight)', 'snow-monkey' ),
					'all'         => __( 'JavaScript (standard)', 'snow-monkey' ),
				),
			);
		},
	)
);

if ( ! is_customize_preview() ) {
	return;
}

$section = Framework::get_section( 'page-speed-optimization' );
$control = Framework::get_control( 'fontawesome-loading-method' );
$control->join( $section );
