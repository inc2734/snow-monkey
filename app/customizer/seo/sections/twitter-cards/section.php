<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/twitter-cards/section.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::register_ui(
	static function () {
		Framework::section(
			'twitter-cards',
			array(
				'title'    => __( 'Twitter Cards', 'snow-monkey' ),
				'priority' => 150,
			)
		);
	}
);
