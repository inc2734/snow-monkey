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
use Framework\Controller\Controller;

Framework::register_ui(
	static function () {
		$taxonomies = Helper::get_taxonomies();
		if ( class_exists( '\woocommerce' ) ) {
			unset( $taxonomies['product_cat'] );
			unset( $taxonomies['product_tag'] );
		}

		if ( ! $taxonomies ) {
			return;
		}

		foreach ( $taxonomies as $taxonomy_name ) {
			$terms = Helper::get_terms(
				array(
					'taxonomy'   => $taxonomy_name,
					'hide_empty' => false,
				)
			);

			foreach ( $terms as $_term ) {
				Framework::section(
					'design-' . $_term->taxonomy . '-' . $_term->term_id,
					array(
						'title'           => sprintf(
							/* translators: 1: Taxonomy name */
							__( '[ %1$s ] taxonomy pages settings', 'snow-monkey' ),
							$_term->name
						),
						'priority'        => 140,
						'active_callback' => function ( $section = null ) use ( $_term ) {
							if ( Customizer::is_listing_section( $section ) ) {
								return true;
							}

							$view = Controller::get_view();
							$view = explode( '/', $view['slug'] );
							if ( ! $view ) {
								return false;
							}

							$view = $view[ count( $view ) - 1 ];

							return in_array( $view, array( 'archive', 'none' ), true )
									&& is_tax( $_term->taxonomy, $_term->term_id );
						},
					)
				);
			}
		}
	}
);
