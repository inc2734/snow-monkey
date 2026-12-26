<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/header/controls/vertial-global-nav.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

Framework::setting(
	'vertical-global-nav',
	array(
		'default' => false,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'vertical-global-nav',
			array(
				'label'           => __( 'Make global navigation vertical', 'snow-monkey' ),
				'priority'        => 105,
				'active_callback' => new Control_Visibility(
					static function () {
						return '2row' !== get_theme_mod( 'header-layout' )
								&& 'left' !== get_theme_mod( 'header-layout' );
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'header' );
		$control->join( $section )->join( $panel );
	}
);
