<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/structured-data/controls/post-date.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'post-date',
	array(
		'default' => 'published-date',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'radio',
			'post-date',
			array(
				'label'       => __( 'Date for the search engine', 'snow-monkey' ),
				'description' => __( 'This feature is a beta version.', 'snow-monkey' ),
				'priority'    => 110,
				'choices'     => array(
					'published-date'     => __( 'Published date', 'snow-monkey' ) . __( '(Display published date and modifiled date)', 'snow-monkey' ),
					'modified-date'      => __( 'Only modified date', 'snow-monkey' ) . __( '(Only modified date displayed when updating post)', 'snow-monkey' ),
					'modified-date-high' => __( 'Prioritize display of modified date', 'snow-monkey' ) . __( '(Display modifiled date and published date)', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'seo' );
		$section = Framework::get_section( 'json-ld' );
		$control->join( $section )->join( $panel );
	}
);
