<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

Framework::setting(
	'drawer-nav-search-box-position',
	array(
		'default' => 'bottom',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'drawer-nav-search-box-position',
			array(
				'label'           => __( 'Search box position', 'snow-monkey' ),
				'priority'        => 150,
				'choices'         => array(
					'top'    => __( 'Top', 'snow-monkey' ),
					'bottom' => __( 'Bottom', 'snow-monkey' ),
				),
				'active_callback' => new Control_Visibility(
					static function () {
						return get_theme_mod( 'display-drawer-nav-search-box' );
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'drawer-nav' );
		$control->join( $section )->join( $panel );
	}
);
