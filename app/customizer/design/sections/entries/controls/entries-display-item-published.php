<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/design/sections/base-design/controls/entries-display-item-published.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'post-entries-display-item-published',
	array(
		'default' => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'post-entries-display-item-published',
			array(
				'label'    => __( 'Display the published date for each item in the entries', 'snow-monkey' ),
				'priority' => 130,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'entries' );
		$control->join( $section )->join( $panel );
	}
);
