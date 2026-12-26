<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/design/sections/base-design/controls/display-drawer-nav-search-box.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

Framework::setting(
	'display-drawer-nav-search-box',
	array(
		'default' => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'display-drawer-nav-search-box',
			array(
				'label'           => __( 'Display the search box in drawer navigation', 'snow-monkey' ),
				'priority'        => 140,
				'active_callback' => new Control_Visibility(
					static function () {
						return has_nav_menu( 'drawer-nav' ) || has_nav_menu( 'drawer-sub-nav' );
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'drawer-nav' );
		$control->join( $section )->join( $panel );
	}
);
