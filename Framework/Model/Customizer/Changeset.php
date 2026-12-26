<?php
/**
 * @package snow-monkey
 * @license GPL-2.0+
 * @version 31.3.0
 */

namespace Framework\Model\Customizer;

use WP_Customize_Manager;
use WP_Error;

/**
 * Apply Snow Monkey changes outside the Customizer screen.
 */
trait Changeset {

	/**
	 * Validate proposed values together without publishing them.
	 *
	 * @param array $values Values keyed by setting ID.
	 * @return true|WP_Error
	 */
	public static function validate_settings( array $values ) {
		return self::apply_settings( $values, false );
	}

	/**
	 * Validate and publish a new changeset for the active theme.
	 *
	 * @param array $values Values keyed by setting ID.
	 * @return true|WP_Error
	 */
	public static function update_settings( array $values ) {
		return self::apply_settings( $values, true );
	}

	/**
	 * @param array $values  Proposed values.
	 * @param bool  $publish Whether to save the changes.
	 * @return true|WP_Error
	 */
	private static function apply_settings( $values, $publish ) {
		global $wp_customize;

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Reject posted preview data without reading it.
		if ( isset( $wp_customize ) || isset( $_POST['customized'] ) ) {
			return new WP_Error( 'customizer_preview_values' );
		}
		if ( ! $values ) {
			return new WP_Error( 'empty_settings' );
		}
		$settings = self::get_settings();
		if ( is_wp_error( $settings ) ) {
			return $settings;
		}
		foreach ( $values as $id => $value ) {
			if ( ! is_string( $id ) || ! isset( $settings[ $id ] ) || false !== strpos( $id, '[' ) ) {
				return new WP_Error( 'unrecognized', '', $id );
			}
			if ( null === $value || $settings[ $id ]['sensitive'] ) {
				return new WP_Error( 'invalid_value', '', $id );
			}
		}

		$caps = get_post_type_object( 'customize_changeset' )->cap;
		if ( ! current_user_can( $caps->create_posts ) || ( $publish && ! current_user_can( $caps->publish_posts ) ) ) {
			return new WP_Error( 'unauthorized' );
		}

		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';

		// Registration installs manager-specific hooks and removes core actions.
		// Keep the original callbacks so a later call gets a clean manager.
		$before = self::hook_callbacks();

		try {
			// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Core publishes through the global manager.
			$wp_customize = new WP_Customize_Manager(
				array(
					'theme'              => get_stylesheet(),
					'settings_previewed' => false,
					'messenger_channel'  => '',
				)
			);
			// Match core's late registration order in _wp_customize_publish_changeset().
			remove_action( 'customize_register', array( $wp_customize, 'register_controls' ) );
			$wp_customize->register_controls();
			do_action( 'customize_register', $wp_customize );

			foreach ( $values as $id => $value ) {
				$control = $wp_customize->get_control( $id );
				$setting = $wp_customize->get_setting( $id );
				if ( ! $control || ! $setting || $setting !== $control->setting || ! $control->check_capabilities()
					|| $settings[ $id ]['setting_type'] !== $setting->type || ! $setting->check_capabilities() ) {
					return new WP_Error( 'unrecognized', '', $id );
				}
				$error = self::check_input( $control, $value );
				if ( $error ) {
					return new WP_Error( $error, '', $id );
				}
			}

			foreach ( $values as $id => $value ) {
				$wp_customize->set_post_value( $id, $value );
			}
			foreach ( array_keys( $values ) as $id ) {
				$setting = $wp_customize->get_setting( $id );
				$setting->preview();
				// Save hooks need the previous stored value of this setting.
				add_action(
					'customize_save_' . $id,
					static function () use ( $setting ) {
						$prefix = 'option' === $setting->type ? 'pre_option_' : 'theme_mod_';
						remove_filter( $prefix . $setting->id, array( $setting, '_preview_filter' ) );
					},
					PHP_INT_MIN
				);
			}
			$registered = self::registered_settings( null, $values );
			foreach ( $values as $id => $value ) {
				if ( ! isset( $registered[ $id ] ) || $registered[ $id ]['sensitive'] ) {
					return new WP_Error( 'unrecognized', '', $id );
				}
				if ( ! $registered[ $id ]['active'] ) {
					return new WP_Error( 'inactive_setting', '', $id );
				}
			}

			if ( $wp_customize->unsanitized_post_values() !== $values ) {
				return new WP_Error( 'customizer_preview_values' );
			}
			$registration = self::hook_callbacks();
			if ( $publish ) {
				// Core validates before publishing a changeset with an explicit status.
				$saves  = did_action( 'customize_save_after' );
				$result = $wp_customize->save_changeset_post( array( 'status' => 'publish' ) );
				if ( ! is_wp_error( $result ) ) {
					return did_action( 'customize_save_after' ) > $saves ? true : new WP_Error( 'changeset_not_published' );
				}
				if ( 'transaction_fail' !== $result->get_error_code() ) {
					return $result;
				}
				$results = $result->get_error_data()['setting_validities'];
			} else {
				do_action( 'customize_save_validation_before', $wp_customize );
				$results = $wp_customize->validate_setting_values(
					$values,
					array(
						'validate_capability' => true,
						'validate_existence'  => true,
					)
				);
			}
			foreach ( $results as $id => $validity ) {
				if ( is_wp_error( $validity ) ) {
					return new WP_Error( $validity->get_error_code(), $validity->get_error_message(), $id );
				}
			}
			return $publish ? $result : true;
		} finally {
			// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Release the temporary manager.
			$wp_customize = null;
			self::restore_hooks( $before, $registration ?? self::hook_callbacks() );
		}
	}

	/**
	 * @return array
	 */
	private static function hook_callbacks() {
		global $wp_filter;
		$callbacks = array();
		foreach ( $wp_filter as $tag => $hook ) {
			$callbacks[ $tag ] = $hook->callbacks;
		}
		return $callbacks;
	}

	/**
	 * Undo registration and preview callbacks, preserving hooks added during publication.
	 *
	 * @param array $before Original callbacks.
	 * @param array $after  Callbacks with the temporary manager.
	 */
	private static function restore_hooks( $before, $after ) {
		foreach ( $after + $before as $tag => $unused ) {
			$old = $before[ $tag ] ?? array();
			$new = $after[ $tag ] ?? array();
			if ( $old === $new ) {
				continue;
			}
			foreach ( $new + $old as $priority => $callbacks ) {
				foreach ( array_diff_key( $new[ $priority ] ?? array(), $old[ $priority ] ?? array() ) as $callback ) {
					remove_filter( $tag, $callback['function'], $priority );
				}
				foreach ( array_diff_key( $old[ $priority ] ?? array(), $new[ $priority ] ?? array() ) as $callback ) {
					add_filter( $tag, $callback['function'], $priority, $callback['accepted_args'] );
				}
			}
		}
	}

	/**
	 * Enforce constraints that core leaves to the UI.
	 *
	 * @param \WP_Customize_Control $control Registered control.
	 * @param mixed                 $value   Proposed value.
	 * @return string|null
	 */
	private static function check_input( $control, $value ) {
		$type = $control->type;
		if ( 'multiple-checkbox' === $type ) {
			$items = is_string( $value ) ? explode( ',', $value ) : $value;
			if ( ! is_array( $items ) ) {
				return 'invalid_value';
			}
			foreach ( $items as $item ) {
				if ( ! is_string( $item ) || ( '' !== $value && ! array_key_exists( $item, $control->choices ) ) ) {
					return 'invalid_choice';
				}
			}
			return null;
		}
		if ( ! is_scalar( $value ) ) {
			return 'invalid_value';
		}
		if ( in_array( $type, array( 'select', 'radio' ), true )
			&& ( is_bool( $value ) || ! array_key_exists( (string) $value, $control->choices ) ) ) {
			return 'invalid_choice';
		}
		if ( 'checkbox' === $type && ! in_array( $value, array( true, false, 0, 1, '', 'true', 'false' ), true ) ) {
			return 'invalid_value';
		}
		if ( in_array( $type, array( 'range', 'number' ), true ) ) {
			$attrs = $control->input_attrs;
			if ( ! is_numeric( $value ) || ! is_finite( (float) $value )
				|| ( isset( $attrs['min'] ) && $value < $attrs['min'] )
				|| ( isset( $attrs['max'] ) && $value > $attrs['max'] ) ) {
				return 'invalid_value';
			}
			if ( isset( $attrs['step'] ) && is_numeric( $attrs['step'] ) && $attrs['step'] > 0 ) {
				$steps = ( $value - ( $attrs['min'] ?? 0 ) ) / $attrs['step'];
				if ( abs( $steps - round( $steps ) ) > 1e-8 ) {
					return 'invalid_value';
				}
			}
		}
		return null;
	}
}
