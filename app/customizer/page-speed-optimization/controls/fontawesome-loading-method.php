<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.2.1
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
				'description' => __( 'Lightweight options include only the icons used by Snow Monkey. The other options include all Font Awesome Free icons. SVG + CSS displays icons without JavaScript.', 'snow-monkey' ),
				'priority'    => 170,
				'choices'     => array(
					'svg-lightweight' => __( 'SVG + CSS (recommended/lightweight)', 'snow-monkey' ),
					'svg'             => __( 'SVG + CSS (standard)', 'snow-monkey' ),
					'lightweight'     => __( 'JavaScript (lightweight)', 'snow-monkey' ),
					'all'             => __( 'JavaScript (standard)', 'snow-monkey' ),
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
