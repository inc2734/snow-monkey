<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 *
 * renamed: app/customizer/seo-sns/sections/crawler/section.php
 */

use Inc2734\WP_Customizer_Framework\Framework;

Framework::register_ui(
	static function () {
		Framework::section(
			'crawler',
			array(
				'title'    => __( 'Crawler', 'snow-monkey' ),
				'priority' => 180,
			)
		);
	}
);
