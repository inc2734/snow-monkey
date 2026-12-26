<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/like-me-box/controls/facebook-page-name.php
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'text',
			'mwt-facebook-page-name',
			array(
				'transport'   => 'postMessage',
				'type'        => 'option',
				'label'       => __( 'Facebook page name', 'snow-monkey' ),
				'description' => sprintf(
					/* translators: 1: Facebook page slug, 2: Facebook page URL */
					_x( 'Please enter %1$s of %2$s', 'facebook-page-name', 'snow-monkey' ),
					'<code>xxxxx</code>',
					'<code>https://www.facebook.com/xxxxx</code>'
				),
			)
		);

		$panel   = Framework::get_panel( 'sns' );
		$section = Framework::get_section( 'like-me-box' );
		$control->join( $section )->join( $panel );
		$control->partial(
			array(
				'selector'            => '.wp-like-me-box',
				'container_inclusive' => true,
				'render_callback'     => function () {
					if ( get_option( 'mwt-facebook-page-name' ) ) {
						Helper::get_template_part( 'template-parts/common/like-me-box' );
					}
				},
			)
		);
	}
);
