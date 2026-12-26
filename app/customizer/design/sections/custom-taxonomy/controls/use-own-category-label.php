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

		$panel = Framework::get_panel( 'design' );

		foreach ( $taxonomies as $taxonomy_name ) {
			$taxonomy_object   = get_taxonomy( $taxonomy_name );
			$custom_post_types = ! empty( $taxonomy_object->object_type ) ? $taxonomy_object->object_type : array();

			$terms = Helper::get_terms(
				array(
					'taxonomy'   => $taxonomy_name,
					'hide_empty' => false,
				)
			);

			foreach ( $terms as $_term ) {
				$control = Framework::control(
					'checkbox',
					$_term->taxonomy . '-' . $_term->term_id . '-use-own-category-label',
					array(
						'label'           => __( 'Use the category label set for itself', 'snow-monkey' ),
						'description'     => __( 'By default, category labels are displayed according to the current archive page', 'snow-monkey' ),
						'priority'        => 110,
						'active_callback' => new Control_Visibility(
							static function () use ( $_term ) {
								return is_taxonomy_hierarchical( $_term->taxonomy );
							}
						),
					)
				);

				$section = Framework::get_section( 'design-' . $_term->taxonomy . '-' . $_term->term_id );
				$control->join( $section )->join( $panel );
			}
		}
	}
);
