<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.2.2
 */

use Inc2734\WP_Awesome_Components\Awesome_Components;
use Framework\Helper;

/**
 * Activate WP Awesome components.
 */
if ( apply_filters( 'snow_monkey_use_awesome_components', false ) ) {
	new Awesome_Components();

	add_action(
		'wp_enqueue_scripts',
		function () {
			wp_enqueue_style(
				Helper::get_main_style_handle() . '-wpac',
				get_theme_file_uri( '/assets/css/wpac/app.css' ),
				array( Helper::get_main_style_handle() ),
				filemtime( get_theme_file_path( '/assets/css/wpac/app.css' ) )
			);
		}
	);

	add_action(
		'after_setup_theme',
		function () {
			add_editor_style( array( '/assets/css/wpac/app.css' ) );
		}
	);
}

/**
 * Customize for components of Awesome_Components.
 *
 * @param array $components Array of components.
 * @return array
 */
add_filter(
	'inc2734_wp_awesome_components_register_components',
	function ( $components ) {
		foreach ( $components as $key => $component ) {
			if ( ! isset( $component['html'] ) ) {
				continue;
			}

			$html = $component['html'];

			if ( 'btn' === $key || 'btn--full' === $key ) {
				$html = str_replace( 'wpac-btn', 'wpac-btn c-btn', $html );
			} elseif ( 0 === strpos( $key, 'columns-' ) ) {
				$html = Helper::add_wpac_content_classes( $html );
			} elseif ( 'section' === $key || 'section--inverse' === $key ) {
				$html = str_replace( 'wpac-section ', 'c-section wpac-section ', $html );
				$html = Helper::add_wpac_content_classes( $html );
				$html = str_replace( 'wpac-section__container', 'c-container', $html );
			}

			$components[ $key ]['html'] = $html;
		}
		return $components;
	},
	11
);
