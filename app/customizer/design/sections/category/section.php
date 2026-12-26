<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer;
use Framework\Helper;

Framework::register_ui(
	static function () {
		$terms = Helper::get_terms(
			array(
				'taxonomy'   => 'category',
				'hide_empty' => false,
			)
		);

		foreach ( $terms as $_term ) {
			Framework::section(
				'design-' . $_term->taxonomy . '-' . $_term->term_id,
				array(
					'title'           => sprintf(
						/* translators: 1: Category name */
						__( '[ %1$s ] category pages settings', 'snow-monkey' ),
						$_term->name
					),
					'priority'        => 140,
					'active_callback' => function ( $section = null ) use ( $_term ) {
						if ( Customizer::is_listing_section( $section ) ) {
							return true;
						}

						return is_category( $_term->term_id );
					},
				)
			);
		}
	}
);
