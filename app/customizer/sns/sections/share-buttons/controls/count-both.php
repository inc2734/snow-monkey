<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/share-buttons/controls/count-both.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Model\Customizer\Control_Visibility;

Framework::setting(
	'mwt-share-buttons-count-both',
	array(
		'type'    => 'option',
		'default' => true,
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'checkbox',
			'mwt-share-buttons-count-both',
			array(
				'label'           => __( 'Count both http and https', 'snow-monkey' ),
				'description'     => __( 'In the case of the http site, only http will be counted regardless of the setting.', 'snow-monkey' ),
				'priority'        => 140,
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
