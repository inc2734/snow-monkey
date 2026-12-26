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
	'gnav-current-effect',
	array(
		'default' => 'same-hover-effect',
	)
);

Framework::register_ui(
	static function () {
		$control = Framework::control(
			'select',
			'gnav-current-effect',
			array(
				'label'    => __( 'Global navigation current view effect', 'snow-monkey' ),
				'priority' => 165,
				'choices'  => array(
					'same-hover-effect' => __( 'Same as hover effect', 'snow-monkey' ),
					'text-color'        => __( 'Text color reversal', 'snow-monkey' ),
					'underline'         => __( 'Underline', 'snow-monkey' ),
					''                  => __( 'None', 'snow-monkey' ),
				),
			)
		);

		$panel   = Framework::get_panel( 'design' );
		$section = Framework::get_section( 'header' );
		$control->join( $section )->join( $panel );
	}
);
