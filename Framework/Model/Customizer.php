<?php
/**
 * @package snow-monkey
 * @license GPL-2.0+
 * @version 31.3.0
 */

namespace Framework\Model;

use Inc2734\WP_Customizer_Framework\App\Manager\Control_Manager;
use WP_Customize_Section;
use WP_Error;

/**
 * Read Snow Monkey settings from the current user's Customizer controls.
 */
final class Customizer {

	/**
	 * Definitions contributed by the theme and its customization hooks.
	 *
	 * @var array
	 */
	private static $definitions = array();

	/**
	 * Section whose page-specific visibility is being evaluated.
	 *
	 * @var WP_Customize_Section|null
	 */
	private static $listing_section;

	/**
	 * Other plugins can use the same global Framework registry. Record only
	 * controls added or replaced during the Snow Monkey loading phase.
	 */
	public static function track_definitions() {
		$before = Control_Manager::get_controls();
		add_action(
			'snow_monkey_post_load_customizer',
			static function () use ( $before ) {
				self::$definitions = array();
				foreach ( Control_Manager::get_controls() as $id => $definition ) {
					if ( ! isset( $before[ $id ] ) || $before[ $id ] !== $definition ) {
						self::$definitions[ $id ] = $definition;
					}
				}
			},
			PHP_INT_MAX
		);
	}

	/**
	 * Only the theme's page predicates opt out of filtering during enumeration.
	 *
	 * @param WP_Customize_Section|null $section Section being tested.
	 * @return bool
	 */
	public static function is_listing_section( $section ) {
		return null !== $section && self::$listing_section === $section;
	}

	/**
	 * Keep plugin requirements, replacement callbacks and WP filters in effect.
	 *
	 * @param WP_Customize_Section $section Registered section.
	 * @return bool
	 */
	private static function is_available( $section ) {
		$previous              = self::$listing_section;
		self::$listing_section = $section;
		try {
			return $section->check_capabilities() && $section->active();
		} finally {
			self::$listing_section = $previous;
		}
	}

	/**
	 * Read a single setting with the same visibility checks as the list.
	 *
	 * @param string $id Setting ID.
	 * @return array|WP_Error
	 */
	public static function get_setting( $id ) {
		if ( ! is_string( $id ) || '' === $id ) {
			return new WP_Error( 'unrecognized' );
		}

		$settings = self::collect( $id );
		if ( is_wp_error( $settings ) ) {
			return $settings;
		}

		return $settings[ $id ] ?? new WP_Error( 'unrecognized' );
	}

	/**
	 * Read settings keyed by ID. Requires an isolated Customizer admin request.
	 *
	 * @return array|WP_Error
	 */
	public static function get_settings() {
		return self::collect();
	}

	/**
	 * Prepare the control registry after wp-admin/admin.php in a headless request.
	 * Never replay theme setup or prepare_controls() in an existing preview.
	 *
	 * @return true|WP_Error
	 */
	private static function prepare() {
		global $wp_customize, $pagenow;

		if ( ! current_user_can( 'customize' ) ) {
			return new WP_Error( 'unauthorized' );
		}

		if ( ! is_admin() || 'customize.php' !== $pagenow || ! is_customize_preview()
			|| ! $wp_customize->is_theme_active() || ! did_action( 'customize_register' )
			|| ! did_action( 'load-customize.php' ) || doing_action( 'load-customize.php' )
			|| doing_action( 'customize_controls_init' ) || doing_action( 'customize_controls_enqueue_scripts' ) ) {
			return new WP_Error( 'customizer_not_ready' );
		}

		// A draft or posted preview would substitute unsaved values.
		if ( $wp_customize->changeset_post_id() || $wp_customize->unsanitized_post_values() ) {
			return new WP_Error( 'customizer_preview_values' );
		}

		if ( ! did_action( 'customize_controls_init' ) ) {
			// Follow wp-admin/customize.php up to the point before rendering.
			do_action( 'customize_controls_init' );
			wp_enqueue_script( 'heartbeat' );
			wp_enqueue_script( 'customize-controls' );
			wp_enqueue_style( 'customize-controls' );
			do_action( 'customize_controls_enqueue_scripts' );
		}

		if ( ! did_action( 'customize_controls_enqueue_scripts' ) ) {
			return new WP_Error( 'customizer_not_ready' );
		}

		return true;
	}

	/**
	 * Read the final registry, never replaying theme setup in an ordinary request.
	 *
	 * @param string|null $id Optional setting ID.
	 * @return array|WP_Error
	 */
	private static function collect( $id = null ) {
		global $wp_customize;

		$ready = self::prepare();
		if ( is_wp_error( $ready ) ) {
			return $ready;
		}

		// prepare_controls() moves nested sections out of the manager's list.
		$sections = $wp_customize->sections();
		foreach ( $wp_customize->panels() as $panel ) {
			$sections += $panel->sections;
		}

		$settings  = array();
		$available = array();
		foreach ( $wp_customize->controls() as $control ) {
			if ( null !== $id && $control->id !== $id ) {
				continue;
			}

			$definition = self::$definitions[ $control->id ] ?? null;
			if ( ! $definition || ! $definition->section() || in_array( $control->type, array( 'content', 'hidden' ), true )
				|| ! is_callable( $control->active_callback ) ) {
				continue;
			}

			// Core can retain a reference to a removed or replaced setting.
			$setting = $wp_customize->get_setting( $control->id );
			if ( ! $setting || $control->id !== $setting->id || Control_Manager::get( $setting->id ) !== $definition
				|| $setting !== $control->setting || array( 'default' => $setting ) !== $control->settings
				|| ! in_array( $setting->type, array( 'theme_mod', 'option' ), true )
				|| $definition->get_setting_arg( 'type' ) !== $setting->type
				|| ! $setting->check_capabilities() || ! $control->check_capabilities() ) {
				continue;
			}

			$section = $sections[ $control->section ] ?? null;
			if ( ! $section ) {
				continue;
			}

			$panel = $section->panel ? $wp_customize->get_panel( $section->panel ) : null;
			if ( ! isset( $available[ $section->id ] ) ) {
				$available[ $section->id ] = ( ! $section->panel || ( $panel && $panel->check_capabilities() && $panel->active() ) )
					&& self::is_available( $section );
			}
			if ( ! $available[ $section->id ] ) {
				continue;
			}

			// Keep the two stages of WP_Customize_Control::active() separate.
			// A filter may explicitly disable an otherwise available control.
			$enabled = call_user_func( $control->active_callback, $control );
			$active  = apply_filters( 'customize_control_active', $enabled, $control );
			if ( ! $active && ( $enabled || $definition->get_arg( 'active_callback' ) !== $control->active_callback ) ) {
				continue;
			}

			$settings[ $setting->id ] = self::describe( $setting, $control, $section, $panel, $active );
		}

		return $settings;
	}

	/**
	 * Return plain metadata without exporting callbacks or Customizer objects.
	 *
	 * @param \WP_Customize_Setting    $setting Setting.
	 * @param \WP_Customize_Control    $control Control.
	 * @param WP_Customize_Section     $section Section.
	 * @param \WP_Customize_Panel|null $panel   Optional panel.
	 * @param bool                     $active Current control state.
	 * @return array
	 */
	private static function describe( $setting, $control, $section, $panel, $active ) {
		$sensitive = 'password' === $control->type || 'password' === ( $control->input_attrs['type'] ?? '' )
			|| preg_match( '/(?:token|secret|password|api[-_]?key|verification)/i', $setting->id )
			|| apply_filters( 'snow_monkey_customizer_sensitive_setting', false, $setting->id );

		return array(
			'id'           => $setting->id,
			'label'        => $control->label,
			'description'  => $control->description,
			'panel'        => $panel ? array(
				'id'    => $panel->id,
				'title' => $panel->title,
			) : null,
			'section'      => array(
				'id'    => $section->id,
				'title' => $section->title,
			),
			'control_type' => $control->type,
			'setting_type' => $setting->type,
			'default'      => $sensitive ? null : $setting->default,
			'value'        => $sensitive ? null : $setting->value(),
			'choices'      => $sensitive ? array() : $control->choices,
			'input_attrs'  => $sensitive ? array() : $control->input_attrs,
			'active'       => (bool) $active,
			'capability'   => $setting->capability,
			'sensitive'    => (bool) $sensitive,
		);
	}
}
