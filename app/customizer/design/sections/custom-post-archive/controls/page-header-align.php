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
		'archive-' . $custom_post_type . '-page-header-align',
		array(
			'default' => 'center',
		)
	);
}

Framework::register_ui(
	static function () use ( $custom_post_types ) {
		$panel = Framework::get_panel( 'design' );

		foreach ( $custom_post_types as $custom_post_type ) {
			$control = Framework::control(
				'select',
				'archive-' . $custom_post_type . '-page-header-align',
				array(
					'label'           => __( 'Page header alignment', 'snow-monkey' ),
					'priority'        => 140,
					'choices'         => Helper::page_header_align_choices(),
					'active_callback' => new Control_Visibility(
						static function () use ( $custom_post_type ) {
							return 'title-on-page-header' === get_theme_mod( 'archive-' . $custom_post_type . '-eyecatch' );
						}
					),
				)
			);

			$section = Framework::get_section( 'design-' . $custom_post_type . '-archive' );
			$control->join( $section )->join( $panel );
		}
	}
);
