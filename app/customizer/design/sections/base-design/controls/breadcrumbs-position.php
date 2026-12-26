<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/base-layout/controls/breadcrumbs-position.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'breadcrumbs-position',
	array(
		'default' => 'default',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'breadcrumbs-position',
			array(
				'label'    => __( 'Breadcrumbs display position', 'snow-monkey' ),
				'priority' => 170,
				'choices'  => array(
					'default'              => __( 'Top of contents', 'snow-monkey' ),
					'content-width'        => __( 'Top of contents ( Fit to content width )', 'snow-monkey' ),
					'bottom'               => __( 'Bottom of contents', 'snow-monkey' ),
					'bottom-content-width' => __( 'Bottom of contents ( Fit to content width )', 'snow-monkey' ),
					'none'                 => __( 'None', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
		$control->partial(
			array(
				'selector' => '.c-breadcrumbs',
			)
		);
	}
);
