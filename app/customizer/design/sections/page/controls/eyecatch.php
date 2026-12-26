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
	'page-eyecatch',
	array(
		'default' => 'page-header',
	)
);

Framework::register_ui(
	static function () {
		$wp_post_type = get_post_type_object( 'page' );

		$control = Framework::control(
			'select',
			'page-eyecatch',
			array(
				'label'       => __( 'Featured image position', 'snow-monkey' ),
				'description' => sprintf(
					/* translators: 1: Post type label */
					__( 'Select how to display the featured image in %1$s page.', 'snow-monkey' ),
					$wp_post_type->label
				),
				'priority'    => 110,
				'choices'     => Helper::eyecatch_position_choices(),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'design-page' );
		$control->join( $section )->join( $panel );
	}
);
