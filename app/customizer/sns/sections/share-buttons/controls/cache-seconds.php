<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/share-buttons/controls/cache-seconds.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

Framework::setting(
	'mwt-share-buttons-cache-seconds',
	array(
		'default' => 300,
		'type'    => 'option',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'text',
			'mwt-share-buttons-cache-seconds',
			array(
				'label'           => __( 'Share counts cache time (seconds)', 'snow-monkey' ),
				'priority'        => 130,
				'active_callback' => new Control_Visibility(
					static function () {
						return 'official' !== get_option( 'mwt-share-buttons-type' );
					}
				),
			)
		);

		$panel   = Framework::get_panel( 'sns' );
		$section = Framework::get_section( 'share-buttons' );
		$control->join( $section )->join( $panel );
	}
);
