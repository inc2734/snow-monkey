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

$custom_post_types = Helper::get_custom_post_types();

foreach ( $custom_post_types as $custom_post_type ) {
	Framework::setting(
		$custom_post_type . '-entries-display-item-date-icon',
		array(
			'default'           => false,
			'sanitize_callback' => function ( $value ) use ( $custom_post_type ) {
				$archive_view = get_theme_mod( $custom_post_type . '-archive-view' );
				if ( 'post' === $archive_view ) {
					return '';
				}

				return $value;
			},
		)
	);
}

Framework::register_ui(
	static function () use ( $custom_post_types ) {
		$panel = Framework::get_panel( 'design' );

		foreach ( $custom_post_types as $custom_post_type ) {
			$control = Framework::control(
				'checkbox',
				$custom_post_type . '-entries-display-item-date-icon',
				array(
					'label'           => __( 'Display the date icon for each item in the entries', 'snow-monkey' ),
					'priority'        => 210,
					'active_callback' => new Control_Visibility(
						static function () use ( $custom_post_type ) {
							$archive_view = get_theme_mod( $custom_post_type . '-archive-view' );
							if ( 'post' === $archive_view ) {
								return false;
							}

							$display_published_date = get_theme_mod( $custom_post_type . '-entries-display-item-published' );
							$display_modified_date  = get_theme_mod( $custom_post_type . '-entries-display-item-modified' );

							return $display_published_date || $display_modified_date;
						}
					),
				)
			);

			$section = Framework::get_section( 'design-' . $custom_post_type . '-archive' );
			$control->join( $section )->join( $panel );
		}
	}
);
