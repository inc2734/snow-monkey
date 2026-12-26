<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.3.0
 */

use Inc2734\WP_Customizer_Framework\Framework;
use Framework\Helper;

Framework::setting(
	'gnav-hover-effect',
	array(
		'default' => 'text-color',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'gnav-hover-effect',
			array(
				'label'    => __( 'Global navigation hover effect', 'snow-monkey' ),
				'priority' => 160,
				'choices'  => array(
					'text-color'       => __( 'Text color reversal', 'snow-monkey' ),
					'underline'        => __( 'Underline', 'snow-monkey' ),
					'extend-underline' => __( 'Extend underline', 'snow-monkey' ),
					''                 => __( 'None', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'header' );
		$control->join( $section )->join( $panel );
	}
);
