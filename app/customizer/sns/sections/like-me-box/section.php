<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/like-me-box/section.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::register_ui(
	static function () {
		Framework::section(
			'like-me-box',
			array(
				'title'    => __( 'Like me box', 'snow-monkey' ),
				'priority' => 110,
			)
		);
	}
);
