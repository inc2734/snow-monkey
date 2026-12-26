<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;
use Framework\Helper;

Framework::setting(
	'woocommerce-archive-page-header-align',
	array(
		'default' => 'center',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'woocommerce-archive-page-header-align',
			array(
				'label'           => __( 'Page header alignment', 'snow-monkey' ),
				'priority'        => 121,
				'choices'         => Helper::page_header_align_choices(),
				'active_callback' => new Control_Visibility(
					static function () {
						return 'title-on-page-header' === get_theme_mod( 'woocommerce-archive-eyecatch' );
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-woocommerce-archive-page' );
		$control->join( $section )->join( $panel );
	}
);
