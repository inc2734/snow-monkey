<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/layout/sections/base-layout/controls/container-max-width.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'text',
			'container-max-width',
			array(
				'label'       => __( 'Container max width', 'snow-monkey' ),
				'description' => __( 'You can set the maximum width of the container.', 'snow-monkey' ) . __( 'Numeric values only are treated as px.', 'snow-monkey' ),
				'priority'    => 140,
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'base-design' );
		$control->join( $section )->join( $panel );
	}
);
