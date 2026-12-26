<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::register_ui(
	static function () {
		$terms = Helper::get_terms(
			array(
				'taxonomy'   => 'category',
				'hide_empty' => false,
			)
		);

		$panel = Framework::get_panel( 'design' );

		foreach ( $terms as $_term ) {
			$control = Framework::control(
				'color',
				$_term->taxonomy . '-' . $_term->term_id . '-accent-color',
				array(
					'label'    => __( 'Accent color', 'snow-monkey' ),
					'priority' => 100,
				)
			);

			$section = Framework::get_section( 'design-' . $_term->taxonomy . '-' . $_term->term_id );
			$control->join( $section )->join( $panel );
		}
	}
);
