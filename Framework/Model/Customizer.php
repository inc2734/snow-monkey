<?php
/**
 * @package snow-monkey
 * @license GPL-2.0+
 * @version 31.3.0
 */

namespace Framework\Model;

use Framework\Model\Customizer\Control_Visibility;
use Framework\Model\Customizer\Changeset;
use Inc2734\WP_Customizer_Framework\App\Control;
use Inc2734\WP_Customizer_Framework\App\Manager\Control_Manager;
use Inc2734\WP_Customizer_Framework\Framework;
use WP_Customize_Section;
use WP_Error;

/**
 * Read Snow Monkey settings and publish validated changes.
 */
final class Customizer {

	use Changeset;

	/**
	 * Definitions contributed by the theme and its customization hooks.
	 *
	 * @var array
	 */
	private static $definitions = array();

	/**
	 * @var bool
	 */
	private static $ready = false;

	/**
	 * @var int|null
	 */
	private static $blog_id;

	/**
	 * Section whose page-specific visibility is being evaluated.
	 *
	 * @var object|null
	 */
	private static $listing_section;

	/**
	 * Control registries at the start of synchronous and queued registration.
	 *
	 * @var array
	 */
	private static $before = array();

	/**
	 * @var array
	 */
	private static $before_ui = array();

	/**
	 * Other plugins may register controls before or after the theme.
	 */
	public static function track_definitions() {
		self::$blog_id = get_current_blog_id();
		self::$before  = Control_Manager::get_controls();
		Framework::register_ui(
			static function () {
				self::$before_ui = Control_Manager::get_controls();
			}
		);
	}

	/**
	 * Include synchronous legacy definitions and deferred registrations.
	 */
	public static function finish_definitions() {
		self::record_controls( self::$before );
		self::$before = array();
		Framework::register_ui(
			static function () {
				self::record_controls( self::$before_ui );
				self::$before_ui = array();
			}
		);
		if ( did_action( 'inc2734_wp_customizer_framework_ui_loaded' ) ) {
			self::ui_loaded();
		}
	}

	/**
	 * @param array $before Registry before a Snow Monkey registration phase.
	 */
	private static function record_controls( $before ) {
		foreach ( Control_Manager::get_controls() as $id => $definition ) {
			if ( ( $before[ $id ] ?? null ) !== $definition ) {
				self::$definitions[ $id ] = $definition;
			}
		}
	}

	/**
	 * Allow the same customizations in a preview and a deferred UI.
	 */
	public static function ui_loaded() {
		if ( ! did_action( 'snow_monkey_post_load_customizer' ) || did_action( 'snow_monkey_post_load_customizer_ui' ) ) {
			return;
		}

		$before = Control_Manager::get_controls();
		do_action( 'snow_monkey_post_load_customizer_ui' );
		self::record_controls( $before );
		self::$ready = true;
	}

	/**
	 * Only the theme's page predicates opt out of filtering during enumeration.
	 *
	 * @param object|null $section Section being tested.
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
			if ( $section instanceof WP_Customize_Section ) {
				return $section->check_capabilities() && $section->active();
			}
			return self::node_available( $section );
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
	 * Read settings keyed by ID after the theme has registered its definitions.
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

		if ( ! current_user_can( 'customize' ) ) {
			return new WP_Error( 'unauthorized' );
		}
		if ( get_current_blog_id() !== self::$blog_id || ! did_action( 'wp_loaded' )
			|| doing_action( 'snow_monkey_post_load_customizer_ui' ) ) {
			return new WP_Error( 'customizer_not_ready' );
		}
		if ( ! isset( $wp_customize ) ) {
			Framework::load_ui();
			if ( ! self::$ready ) {
				return new WP_Error( 'customizer_not_ready' );
			}
			return self::collect_definitions( $id );
		}

		$ready = self::prepare();
		if ( is_wp_error( $ready ) ) {
			return $ready;
		}

		return self::registered_settings( $id );
	}

	/**
	 * @param string|null $id     Optional setting ID.
	 * @param array|null  $values Restrict checks to the proposed changes.
	 * @return array
	 */
	private static function registered_settings( $id, $values = null ) {
		global $wp_customize;

		// prepare_controls() moves nested sections out of the manager's list.
		$sections = $wp_customize->sections();
		foreach ( $wp_customize->panels() as $panel ) {
			$sections += $panel->sections;
		}

		$settings  = array();
		$available = array();
		foreach ( $wp_customize->controls() as $control ) {
			if ( ( null !== $id && $control->id !== $id ) || ( null !== $values && ! isset( $values[ $control->id ] ) ) ) {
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
			if ( ! $active && ( $enabled || ! $control->active_callback instanceof Control_Visibility ) ) {
				continue;
			}

			$settings[ $setting->id ] = self::describe( $setting, $control, $section, $panel, $active );
		}

		return $settings;
	}

	/**
	 * Apply the capability and theme support rules used by core.
	 *
	 * @param array $args Setting, section, panel or control arguments.
	 * @return bool
	 */
	private static function allowed( $args ) {
		$capability = $args['capability'] ?? 'edit_theme_options';
		return ( ! $capability || current_user_can( $capability ) )
			&& ( empty( $args['theme_supports'] ) || current_theme_supports( ...(array) $args['theme_supports'] ) );
	}

	/**
	 * The framework returns empty placeholders for missing parents. Only two
	 * sections used by the theme are provided by WordPress itself.
	 *
	 * @param object $node Framework section or panel.
	 * @return bool
	 */
	private static function node_available( $node ) {
		$args = $node->get_args();
		if ( ! $args && ( self::$listing_section !== $node || ! in_array( $node->get_id(), array( 'title_tagline', 'static_front_page' ), true ) ) ) {
			return false;
		}
		return self::allowed( $args ) && self::active( $args['active_callback'] ?? '__return_true', $node );
	}

	/**
	 * A callback that requires a core Customizer object cannot be evaluated
	 * against a framework definition. Omit that item from ordinary reads.
	 *
	 * @param mixed  $callback Active callback.
	 * @param object $node     Framework control, section or panel.
	 * @return bool
	 */
	private static function active( $callback, $node ) {
		try {
			return is_callable( $callback ) && call_user_func( $callback, $node );
		} catch ( \TypeError $error ) {
			return false;
		}
	}

	/**
	 * Return the same control types that the framework registers with core.
	 *
	 * @param object $control Framework control.
	 * @return string|null
	 */
	private static function control_type( $control ) {
		static $types = array(
			Control\Checkbox::class          => 'checkbox',
			Control\Color::class             => 'color',
			Control\Cropped_Image::class     => 'cropped_image',
			Control\Dropdown_Pages::class    => 'dropdown-pages',
			Control\Email::class             => 'email',
			Control\File::class              => 'upload',
			Control\Image::class             => 'media',
			Control\Multiple_Checkbox::class => 'multiple-checkbox',
			Control\Number::class            => 'number',
			Control\Radio::class             => 'radio',
			Control\Range::class             => 'range',
			Control\Select::class            => 'select',
			Control\Text::class              => 'text',
			Control\Textarea::class          => 'textarea',
			Control\Url::class               => 'url',
		);
		return $types[ get_class( $control ) ] ?? null;
	}

	/**
	 * Read the theme's own definitions without starting a preview or firing
	 * WordPress screen hooks. The global registry may contain unrelated options.
	 *
	 * @param string|null $id Optional setting ID.
	 * @return array
	 */
	private static function collect_definitions( $id ) {
		$result    = array();
		$available = array();
		foreach ( self::$definitions as $key => $control ) {
			if ( ( null !== $id && $key !== $id ) || Control_Manager::get( $key ) !== $control ) {
				continue;
			}
			$type    = self::control_type( $control );
			$section = $control->section();
			$setting = $control->get_setting_args();
			if ( ! $type || ! $section || ! in_array( $setting['type'], array( 'theme_mod', 'option' ), true )
				|| ! self::allowed( $setting ) ) {
				continue;
			}
			$panel = $section->panel();
			$index = spl_object_id( $section );
			if ( ! isset( $available[ $index ] ) ) {
				$available[ $index ] = ( ! $panel || self::node_available( $panel ) ) && self::is_available( $section );
			}
			if ( ! $available[ $index ] ) {
				continue;
			}
			$args = $control->get_args();
			if ( ! self::allowed( $args ) || in_array( $args['type'] ?? '', array( 'content', 'hidden' ), true ) ) {
				continue;
			}
			// Media and color controls copy core's empty callback during registration.
			$callback = empty( $args['active_callback'] ) ? '__return_true' : $args['active_callback'];
			$active   = self::active( $callback, $control );
			if ( ! $active && ! $callback instanceof Control_Visibility ) {
				continue;
			}

			$sensitive = self::sensitive( $key, $args['type'] ?? $type, $args['input_attrs'] ?? array() );
			$value     = null;
			if ( ! $sensitive ) {
				$value = 'option' === $setting['type'] ? get_option( $key, $setting['default'] ) : get_theme_mod( $key, $setting['default'] );
				if ( $control instanceof Control\Image ) {
					$value = $control->_url_to_id( $value );
				}
			}

			$title = $section->get_args()['title'] ?? '';
			if ( ! $section->get_args() ) {
				// phpcs:ignore WordPress.WP.I18n.MissingArgDomain -- Core section titles.
				$title = 'title_tagline' === $section->get_id() ? __( 'Site Identity' ) : __( 'Homepage Settings' );
			}
			$result[ $key ] = array(
				'id'           => $key,
				'label'        => $args['label'] ?? '',
				'description'  => $args['description'] ?? '',
				'panel'        => $panel ? array(
					'id'    => $panel->get_id(),
					'title' => $panel->get_args()['title'] ?? '',
				) : null,
				'section'      => array(
					'id'    => $section->get_id(),
					'title' => $title,
				),
				'control_type' => $type,
				'setting_type' => $setting['type'],
				'default'      => $sensitive ? null : $setting['default'],
				'value'        => $value,
				'choices'      => $sensitive ? array() : ( $args['choices'] ?? array() ),
				'input_attrs'  => $sensitive ? array() : ( $args['input_attrs'] ?? array() ),
				'active'       => (bool) $active,
				'capability'   => $setting['capability'],
				'sensitive'    => $sensitive,
			);
		}
		return $result;
	}

	/**
	 * @param string $id    Setting ID.
	 * @param string $type  Control type.
	 * @param array  $attrs Input attributes.
	 * @return bool
	 */
	private static function sensitive( $id, $type, $attrs ) {
		return 'password' === $type || 'password' === ( $attrs['type'] ?? '' )
			|| preg_match( '/(?:token|secret|password|api[-_]?key|verification)/i', $id )
			|| apply_filters( 'snow_monkey_customizer_sensitive_setting', false, $id );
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
		$sensitive = self::sensitive( $setting->id, $control->type, $control->input_attrs );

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
