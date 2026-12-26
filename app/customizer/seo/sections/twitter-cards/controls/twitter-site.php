<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/twitter-cards/controls/twitter-site.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::setting(
	'mwt-twitter-site',
	array(
		'default' => '@',
		'type'    => 'option',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'text',
			'mwt-twitter-site',
			array(
				'label'       => __( 'twitter:site', 'snow-monkey' ),
				'priority'    => 110,
				'description' => sprintf(
					/* translators: 1: @username */
					__( 'The Twitter account name of the site. Please enter in the form %1$s.', 'snow-monkey' ),
					'<code>@username</code>'
				),
			)
		);

		$panel   = Framework::get_panel( 'seo' );
		$section = Framework::get_section( 'twitter-cards' );
		$control->join( $section )->join( $panel );
	}
);
