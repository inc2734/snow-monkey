<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/share-buttons/controls/buttons.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'mwt-share-buttons-buttons',
	array(
		'type'    => 'option',
		'default' => '',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'multiple-checkbox',
			'mwt-share-buttons-buttons',
			array(
				'label'    => __( 'Display buttons', 'snow-monkey' ),
				'priority' => 100,
				'choices'  => array(
					'facebook'  => __( 'Facebook', 'snow-monkey' ),
					'twitter'   => __( 'Twitter', 'snow-monkey' ),
					'x'         => __( 'X', 'snow-monkey' ),
					'threads'   => __( 'Threads', 'snow-monkey' ),
					'hatena'    => __( 'Hatena Bookmark', 'snow-monkey' ),
					'feedly'    => __( 'Feedly', 'snow-monkey' ),
					'line'      => __( 'LINE', 'snow-monkey' ),
					'pinterest' => __( 'Pinterest', 'snow-monkey' ),
					'feed'      => __( 'Feed', 'snow-monkey' ),
					'copy'      => __( 'Copy', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'sns' );
		$section = Framework::get_section( 'share-buttons' );
		$control->join( $section )->join( $panel );
	}
);
