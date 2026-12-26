<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/woocommerce-archive-page/section.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer;

Framework::register_ui(
	static function () {
		Framework::section(
			'design-woocommerce-archive-page',
			array(
				'title'           => __( 'WooCommerce products page settings', 'snow-monkey' ),
				'priority'        => 140,
				'active_callback' => function ( $section = null ) {
					if ( ! class_exists( '\woocommerce' ) ) {
						return false;
					}
					if ( Customizer::is_listing_section( $section ) ) {
						return true;
					}

					return is_shop() || is_product_category() || is_product_tag();
				},
			)
		);
	}
);
