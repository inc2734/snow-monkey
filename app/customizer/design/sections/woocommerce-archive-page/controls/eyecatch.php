<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::setting(
	'woocommerce-archive-eyecatch',
	array(
		'default' => 'none',
	)
);

Framework::register_ui(
	static function () {
		$eyecatch_position_choices = Helper::eyecatch_position_choices();
		unset( $eyecatch_position_choices['content-top'] );

		$control = Framework::control(
			'select',
			'woocommerce-archive-eyecatch',
			array(
				'label'       => __( 'Featured image position', 'snow-monkey' ),
				'description' => sprintf(
					/* translators: 1: WooCommerce product */
					__( 'Select how to display the featured image in %1$s page.', 'snow-monkey' ),
					__( 'WooCommerce products', 'snow-monkey' )
				),
				'priority'    => 120,
				'choices'     => $eyecatch_position_choices,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-woocommerce-archive-page' );
		$control->join( $section )->join( $panel );
	}
);
