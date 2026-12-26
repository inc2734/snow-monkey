<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/design/sections/base-design/controls/entries-display-item-author.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

$entries_layout = get_theme_mod( 'post-entries-layout' );
$default        = ! in_array(
	$entries_layout ? $entries_layout : 'rich-media',
	array( 'text', 'text2' ),
	true
);

Framework::setting(
	'post-entries-display-item-author',
	array(
		'default'           => $default,
		'sanitize_callback' => function ( $value ) {
			$is_display_item_author = ! in_array(
				get_theme_mod( 'post-entries-layout' ),
				array( 'text' ),
				true
			);

			return $is_display_item_author && $value ? $value : '';
		},
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'post-entries-display-item-author',
			array(
				'label'           => __( 'Display the author for each item in the entries', 'snow-monkey' ),
				'priority'        => 120,
				'active_callback' => new Control_Visibility(
					static function () {
						$is_display_item_author = ! in_array(
							get_theme_mod( 'post-entries-layout' ),
							array( 'text' ),
							true
						);

						return $is_display_item_author;
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'entries' );
		$control->join( $section )->join( $panel );
	}
);
