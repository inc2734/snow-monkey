<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/base-layout/controls/overlay-widget-area-max-width.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;
use Framework\Helper;

Framework::setting(
	'overlay-widget-area-max-width',
	array(
		'default' => 'false',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'overlay-widget-area-max-width',
			array(
				'label'           => __( 'Overlay widget area max width', 'snow-monkey' ),
				'description'     => __( 'You can set max width of overlay widget area', 'snow-monkey' ),
				'priority'        => 190,
				'choices'         => array(
					'false' => __( 'Wide width', 'snow-monkey' ),
					'true'  => __( 'Slim width', 'snow-monkey' ),
				),
				'active_callback' => new Control_Visibility(
					static function () {
						return Helper::is_active_sidebar( 'overlay-widget-area' );
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
