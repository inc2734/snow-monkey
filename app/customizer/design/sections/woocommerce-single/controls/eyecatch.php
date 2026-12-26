<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Framework\Helper;
use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'woocommerce-single-eyecatch',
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
			'woocommerce-single-eyecatch',
			array(
				'label'       => __( 'Featured image position', 'snow-monkey' ),
				'description' => sprintf(
					/* translators: 1: WooCommerce product */
					__( 'Select how to display the featured image in %1$s page.', 'snow-monkey' ),
					__( 'WooCommerce product', 'snow-monkey' )
				),
				'priority'    => 110,
				'choices'     => $eyecatch_position_choices,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-woocommerce-single' );
		$control->join( $section )->join( $panel );
	}
);
