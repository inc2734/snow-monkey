<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

Framework::setting(
	'post-entries-display-item-date-icon',
	array(
		'default' => false,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'post-entries-display-item-date-icon',
			array(
				'label'           => __( 'Display the icons for each item in the entries publish date / modified date', 'snow-monkey' ),
				'priority'        => 150,
				'active_callback' => new Control_Visibility(
					static function () {
						$display_published_date = get_theme_mod( 'post-entries-display-item-published' );
						$display_modified_date  = get_theme_mod( 'post-entries-display-item-modified' );

						return $display_published_date || $display_modified_date;
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'entries' );
		$control->join( $section )->join( $panel );
	}
);
