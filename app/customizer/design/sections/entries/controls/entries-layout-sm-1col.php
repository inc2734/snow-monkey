<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/design/sections/base-design/controls/entries-layout-sm-1col.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

Framework::setting(
	'post-entries-layout-sm-1col',
	array(
		'default'           => false,
		'sanitize_callback' => function ( $value ) {
			$is_multi_cols_pattern = in_array( get_theme_mod( 'post-entries-layout' ), array( 'rich-media', 'panel' ), true );
			return $is_multi_cols_pattern && $value ? $value : '';
		},
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'post-entries-layout-sm-1col',
			array(
				'label'           => __( 'Make the entries one column on mobile device', 'snow-monkey' ),
				'priority'        => 170,
				'active_callback' => new Control_Visibility(
					static function () {
						$is_multi_cols_pattern = in_array( get_theme_mod( 'post-entries-layout' ), array( 'rich-media', 'panel' ), true );
						return $is_multi_cols_pattern;
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'entries' );
		$control->join( $section )->join( $panel );
	}
);
