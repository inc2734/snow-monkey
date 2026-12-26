<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Bootstrap;
use Framework\Helper;
use Framework\Model\Customizer;

new Bootstrap(
	array(
		'handle' => Helper::get_main_style_handle(),
	)
);

add_action( 'snow_monkey_pre_load_customizer', array( Customizer::class, 'track_definitions' ), PHP_INT_MIN );
add_action( 'snow_monkey_post_load_customizer', array( Customizer::class, 'finish_definitions' ), PHP_INT_MAX );
add_action( 'inc2734_wp_customizer_framework_ui_loaded', array( Customizer::class, 'ui_loaded' ) );
