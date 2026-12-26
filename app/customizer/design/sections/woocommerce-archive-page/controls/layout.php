<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/woocommerce-archive-page/controls/layout.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::setting(
	'woocommerce-archive-page-layout',
	array(
		'default' => 'right-sidebar',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'woocommerce-archive-page-layout',
			array(
				'label'    => __( 'WooCommerce products page layout', 'snow-monkey' ),
				'priority' => 100,
				'choices'  => Helper::get_wrapper_templates(),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-woocommerce-archive-page' );
		$control->join( $section )->join( $panel );
	}
);
