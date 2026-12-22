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

if ( is_admin() && 'customize.php' === $GLOBALS['pagenow'] && is_customize_preview() ) {
	add_action( 'snow_monkey_pre_load_customizer', array( Customizer::class, 'track_definitions' ), PHP_INT_MIN );
}
