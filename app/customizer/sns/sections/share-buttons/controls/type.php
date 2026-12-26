<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/share-buttons/controls/type.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'mwt-share-buttons-type',
	array(
		'type'    => 'option',
		'default' => 'balloon',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'mwt-share-buttons-type',
			array(
				'label'    => __( 'Type', 'snow-monkey' ),
				'priority' => 110,
				'choices'  => array(
					'balloon'    => __( 'Balloon', 'snow-monkey' ),
					'horizontal' => __( 'Horizontal', 'snow-monkey' ),
					'icon'       => __( 'Icon', 'snow-monkey' ),
					'block'      => __( 'Block', 'snow-monkey' ),
					'official'   => __( 'Official', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'sns' );
		$section = Framework::get_section( 'share-buttons' );
		$control->join( $section )->join( $panel );
	}
);
