<?php
use Framework\Helper;
use Framework\Model\Customizer;
use Inc2734\WP_Customizer_Framework\Framework as Customizer_Framework;

/**
 * The framework registry and WordPress preview filters live for a whole request.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class Customizer_Test extends WP_UnitTestCase {

	private function prepare_request() {
		global $pagenow, $wp_customize;

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		set_current_screen( 'customize' );
		$pagenow = 'customize.php';

		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager( array( 'settings_previewed' => false ) );
		$wp_customize->start_previewing_theme();
		$this->reload_definitions();
		$wp_customize->wp_loaded();
		do_action( 'load-customize.php' );

		return $wp_customize;
	}

	private function reload_definitions() {
		// Discard the test bootstrap's pending non-preview registrations before replaying init.
		$queue = new ReflectionProperty( Customizer_Framework::class, 'ui_callbacks' );
		if ( PHP_VERSION_ID < 80100 ) {
			$queue->setAccessible( true );
		}
		$queue->setValue( null, array() );
		do_action( 'snow_monkey_pre_load_customizer' );
		Helper::load_files( 'get_template_parts', get_template_directory() . '/app/customizer', true );
		do_action( 'snow_monkey_post_load_customizer' );
	}

	public function test_ordinary_request_does_not_start_a_preview() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$calls = 0;
		$definition = Customizer_Framework::control(
			'text',
			'qa-lazy',
			array(
				'ui_args_callback' => function () use ( &$calls ) {
					++$calls;
					return array( 'label' => 'Lazy' );
				},
			)
		);
		$definition->get_setting_args();
		$this->assertNull( Customizer_Framework::get_control( 'accent-color' ) );
		$this->assertSame( '#cd162c', get_theme_mod( 'accent-color' ) );
		$settings = Customizer::get_settings();
		$this->assertArrayNotHasKey( 'qa-lazy', $settings );
		$this->assertSame( $settings['accent-color'], Customizer::get_setting( 'accent-color' ) );
		$this->assertFalse( $settings['infobar-link-target']['active'] );
		set_theme_mod( 'infobar-url', 'https://example.org/' );
		$this->assertTrue( Customizer::get_setting( 'infobar-link-target' )['active'] );
		$this->assertSame( 1, did_action( 'snow_monkey_post_load_customizer_ui' ) );
		$this->assertSame( 0, $calls );
		$this->assertFalse( is_customize_preview() );
		$this->assertSame( 0, did_action( 'customize_register' ) );
	}

	public function test_unauthorized_read_does_not_load_ui() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->assertSame( 'unauthorized', Customizer::get_settings()->get_error_code() );
		$this->assertSame( 'unauthorized', Customizer::get_setting( 'accent-color' )->get_error_code() );
		$this->assertSame( 0, did_action( 'inc2734_wp_customizer_framework_ui_loaded' ) );
	}

	/**
	 * Follow core's late registration order in _wp_customize_publish_changeset().
	 * Keep the manager and its filters in this isolated test process.
	 */
	private function prepare_changeset() {
		global $wp_customize;

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$this->assertIsArray( Customizer::get_settings() );
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager( array( 'settings_previewed' => false ) );
		remove_action( 'customize_register', array( $wp_customize, 'register_controls' ) );
		$wp_customize->register_controls();
		do_action( 'customize_register', $wp_customize );
		return $wp_customize;
	}

	public function test_validate_update_and_restore_defaults() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$defaults = Customizer::get_settings();
		$this->assertSame( $defaults['accent-color']['default'], $defaults['infobar-background-color']['default'] );
		$values = array(
			'infobar-link-target' => '_target',
			'infobar-url'         => 'https://example.org/',
			'accent-color'        => '#123456',
			'mwt-json-ld'         => false,
		);
		$this->assertTrue( Customizer::validate_settings( $values ) );
		$this->assertSame( '#cd162c', get_theme_mod( 'accent-color' ) );
		$this->assertSame( '_self', get_theme_mod( 'infobar-link-target' ) );
		$this->assertTrue( get_option( 'mwt-json-ld' ) );
		$this->assertSame( 0, did_action( 'customize_save' ) );
		$this->assertTrue( Customizer::update_settings( $values ) );
		$this->assertSame( '#123456', get_theme_mod( 'accent-color' ) );
		$this->assertSame( '_target', get_theme_mod( 'infobar-link-target' ) );
		$this->assertSame( '', get_option( 'mwt-json-ld' ) );
		$this->assertTrue( Customizer::update_settings( array(
			'accent-color' => $defaults['accent-color']['default'],
			'mwt-json-ld'  => $defaults['mwt-json-ld']['default'],
		) ) );
		$this->assertSame( '#cd162c', get_theme_mods()['accent-color'] );
		$this->assertSame( 1, (int) get_option( 'mwt-json-ld' ) );
		$this->assertSame( 2, did_action( 'customize_save_after' ) );
		$this->assertSame( 2, did_action( 'customize_save_mwt-json-ld' ) );
		$this->assertFalse( is_customize_preview() );
		$this->assertIsArray( Customizer::get_setting( 'accent-color' ) );
	}

	public function test_invalid_batches_do_not_change_settings() {
		$this->assertSame( 'unauthorized', Customizer::update_settings( array( 'accent-color' => '#123456' ) )->get_error_code() );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		foreach ( array(
			array( 'admin_email', 'foo', 'unrecognized' ),
			array( 'facebook-app-token', null, 'invalid_value' ),
			array( 'infobar-link-target', '_target', 'inactive_setting' ),
			array( 'infobar-link-target', 'unknown', 'invalid_choice' ),
			array( 'base-line-height', 1.05, 'invalid_value' ),
			array( 'base-line-height', 4, 'invalid_value' ),
			array( 'infobar-font-color', 'bad-value', 'invalid_value' ),
		) as list( $id, $value, $code ) ) {
			$values = array( 'accent-color' => '#123456', $id => $value );
			foreach ( array( 'validate_settings', 'update_settings' ) as $method ) {
				$result = Customizer::$method( $values );
				$this->assertWPError( $result );
				$this->assertSame( $code, $result->get_error_code(), $id );
				$this->assertSame( '#cd162c', get_theme_mod( 'accent-color' ) );
			}
		}
		$this->assertSame( 0, did_action( 'customize_save' ) );
	}

	public function test_changes_respect_final_controls_and_ignore_posted_values() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		add_action(
			'customize_register',
			static function ( $manager ) {
				$manager->remove_control( 'accent-color' );
				$manager->get_setting( 'infobar-font-color' )->capability = 'do_not_allow';
				$manager->get_section( 'design-post' )->active_callback = '__return_false';
			},
			999
		);
		foreach ( array( 'accent-color', 'infobar-font-color', 'post-layout' ) as $id ) {
			$this->assertWPError( Customizer::update_settings( array( $id => '#123456' ) ) );
		}
		$_POST['customized'] = '{"blogname":"unexpected"}';
		$this->assertSame( 'customizer_preview_values', Customizer::update_settings( array( 'infobar-url' => 'https://example.org/' ) )->get_error_code() );
		unset( $_POST['customized'] );
		$this->assertSame( 0, did_action( 'customize_save' ) );
	}

	/**
	 * @dataProvider changeset_order
	 */
	public function test_updates_use_proposed_layout_in_either_order( $reverse ) {
		register_post_type( 'qa_book', array( 'public' => true, 'has_archive' => true ) );
		wp_cache_flush();
		$this->reload_definitions();
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$layout  = 'qa_book-entries-layout';
		$excerpt = 'qa_book-entries-display-item-excerpt';
		set_theme_mod( $layout, 'text' );
		$values = array( $layout => 'simple', $excerpt => true );
		if ( $reverse ) {
			$values = array_reverse( $values, true );
		}
		$this->assertTrue( Customizer::validate_settings( $values ) );
		$this->assertSame( 'text', get_theme_mod( $layout ) );
		$this->assertTrue( Customizer::update_settings( $values ) );
		$this->assertSame( 'simple', get_theme_mods()[ $layout ] );
		$this->assertTrue( get_theme_mods()[ $excerpt ] );
	}

	public function test_changeset_draft_publish_and_reset_outside_preview() {
		$manager = $this->prepare_changeset();
		$values = array(
			'infobar-link-target' => '_target',
			'infobar-url'         => 'https://example.org/',
			'mwt-json-ld'         => false,
		);
		$this->assertFalse( $manager->get_control( 'infobar-link-target' )->active() );
		foreach ( $values as $id => $value ) {
			$manager->set_post_value( $id, $value );
		}
		$draft = $manager->save_changeset_post( array( 'status' => 'draft' ) );
		$this->assertNotWPError( $draft );
		$this->assertSame( 'draft', get_post_status( $manager->changeset_post_id() ) );
		$this->assertSame( '_self', get_theme_mod( 'infobar-link-target' ) );
		$this->assertTrue( get_option( 'mwt-json-ld' ) );
		$this->assertSame( 0, did_action( 'customize_save' ) );
		$manager->get_setting( 'infobar-url' )->preview();
		$this->assertTrue( $manager->get_control( 'infobar-link-target' )->active() );
		$this->assertArrayNotHasKey( 'infobar-url', get_theme_mods() );
		$this->assertNotWPError( $manager->save_changeset_post( array( 'status' => 'publish' ) ) );
		$this->assertSame( '_target', get_theme_mod( 'infobar-link-target' ) );
		$this->assertSame( $values['infobar-url'], get_theme_mods()['infobar-url'] );
		$this->assertSame( '', get_option( 'mwt-json-ld' ) );
		foreach ( array( 'customize_save', 'customize_save_infobar-link-target', 'customize_save_mwt-json-ld', 'customize_save_after' ) as $hook ) {
			$this->assertSame( 1, did_action( $hook ), $hook );
		}
		remove_theme_mod( 'infobar-link-target' );
		delete_option( 'mwt-json-ld' );
		$this->assertSame( '_self', get_theme_mod( 'infobar-link-target' ) );
		$this->assertTrue( get_option( 'mwt-json-ld' ) );
		$this->assertSame( 1, did_action( 'customize_save_after' ) );
	}

	public function test_infobar_link_target_validates_choices_even_when_hidden() {
		$manager = $this->prepare_changeset();
		$id      = 'infobar-link-target';
		$this->assertFalse( $manager->get_control( $id )->active() );
		foreach ( array( '_self', '_target' ) as $value ) {
			$this->assertTrue( $manager->validate_setting_values( array( $id => $value ) )[ $id ] );
		}
		foreach ( array( 'not-a-choice', '', true, array( '_self' ) ) as $value ) {
			$validity = $manager->validate_setting_values( array( $id => $value ) )[ $id ];
			$this->assertWPError( $validity );
			$this->assertSame( 'invalid_choice', $validity->get_error_code() );
		}

		$manager->set_post_value( $id, 'not-a-choice' );
		$error = $manager->save_changeset_post( array( 'status' => 'publish' ) );
		$this->assertWPError( $error );
		$this->assertSame( 'transaction_fail', $error->get_error_code() );
		$this->assertSame( '_self', get_theme_mod( $id ) );
	}

	public function test_infobar_link_target_respects_customized_choices() {
		add_action(
			'snow_monkey_post_load_customizer_ui',
			static function () {
				Customizer_Framework::get_control( 'infobar-link-target' )->set_arg( 'choices', array( '_blank' => 'New tab' ) );
			}
		);
		$manager = $this->prepare_changeset();
		$id      = 'infobar-link-target';
		$setting = $manager->get_setting( $id );
		$this->assertTrue( $setting->validate( '_blank' ) );
		$this->assertWPError( $setting->validate( '_target' ) );
		$manager->remove_control( $id );
		$this->assertWPError( $setting->validate( '_blank' ) );
	}

	public function test_invalid_changeset_does_not_publish_any_setting() {
		add_action(
			'snow_monkey_post_load_customizer_ui',
			static function () {
				Customizer_Framework::get_setting( 'infobar-align' )->set_arg(
					'validate_callback',
					static function ( $validity, $value ) {
						if ( 'invalid' === $value ) {
							$validity->add( 'invalid_alignment', 'Invalid alignment.' );
						}
						return $validity;
					}
				);
			}
		);
		$manager = $this->prepare_changeset();
		$manager->get_setting( 'infobar-url' )->capability = 'do_not_allow';
		$manager->set_post_value( 'infobar-align', 'invalid' );
		$manager->set_post_value( 'infobar-url', 'https://example.org/' );
		$manager->set_post_value( 'not-a-setting', 'foo' );
		$manager->set_post_value( 'infobar-font-color', 'invalid-color' );
		$manager->set_post_value( 'accent-color', '#123456' );
		$error = $manager->save_changeset_post( array( 'status' => 'publish' ) );
		$this->assertWPError( $error );
		$this->assertSame( 'transaction_fail', $error->get_error_code() );
		$results = $error->get_error_data()['setting_validities'];
		$this->assertSame( 'invalid_alignment', $results['infobar-align']->get_error_code() );
		$this->assertSame( 'unauthorized', $results['infobar-url']->get_error_code() );
		$this->assertSame( 'unrecognized', $results['not-a-setting']->get_error_code() );
		$this->assertSame( 'invalid_value', $results['infobar-font-color']->get_error_code() );
		$this->assertTrue( $results['accent-color'] );
		$this->assertSame( '#cd162c', get_theme_mod( 'accent-color' ) );
		$this->assertSame( 0, did_action( 'customize_save_after' ) );
	}

	public static function changeset_order() {
		return array(
			'layout first'  => array( false ),
			'excerpt first' => array( true ),
		);
	}

	/**
	 * @dataProvider changeset_order
	 */
	public function test_changeset_dependencies_use_proposed_layout_in_either_order( $reverse ) {
		register_post_type( 'qa_book', array( 'public' => true, 'has_archive' => true ) );
		wp_cache_flush();
		$this->reload_definitions();
		$layout  = 'qa_book-entries-layout';
		$excerpt = 'qa_book-entries-display-item-excerpt';
		set_theme_mod( $layout, 'text' );
		$this->assertSame( 'text', get_theme_mod( $layout ) );
		$manager = $this->prepare_changeset();
		$this->assertFalse( $manager->get_control( $excerpt )->active() );
		$this->assertSame( '', $manager->get_setting( $excerpt )->sanitize( true ) );
		$values = array( $layout => 'simple', $excerpt => true );
		if ( $reverse ) {
			$values = array_reverse( $values, true );
		}
		foreach ( $values as $id => $value ) {
			$manager->set_post_value( $id, $value );
		}
		foreach ( array_keys( $values ) as $id ) {
			$manager->get_setting( $id )->preview();
		}
		$this->assertTrue( $manager->get_control( $excerpt )->active() );
		$this->assertTrue( $manager->get_setting( $excerpt )->sanitize( true ) );
		$this->assertNotWPError( $manager->save_changeset_post( array( 'status' => 'publish' ) ) );
		$this->assertSame( 'simple', get_theme_mods()[ $layout ] );
		$this->assertTrue( get_theme_mods()[ $excerpt ] );
	}

	public function test_deferred_ui_respects_theme_customizations_and_ignores_unrelated_controls() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		set_theme_mod( 'facebook-app-token', 'private-value' );
		Customizer_Framework::register_ui(
			static function () {
				Customizer_Framework::control( 'text', 'admin_email', array( 'type' => 'option' ) )
					->join( Customizer_Framework::get_section( 'infobar' ) );
			}
		);
		add_action(
			'snow_monkey_post_load_customizer_ui',
			static function () {
				Customizer_Framework::get_control( 'infobar-link-target' )->set_args(
					array( 'label' => 'Edited', 'choices' => array( 'test' => 'Test' ) )
				);
				Customizer_Framework::get_setting( 'infobar-link-target' )->set_args( array( 'default' => 'test' ) );
				Customizer_Framework::get_control( 'infobar-position' )->set_arg( 'active_callback', static function () {
					return false;
				} );
				Customizer_Framework::get_setting( 'infobar-align' )->set_arg( 'capability', 'do_not_allow' );
				Customizer_Framework::get_setting( 'infobar-font-color' )->set_arg( 'theme_supports', 'qa-missing-feature' );
				Customizer_Framework::get_control( 'infobar-content' )->set_arg(
					'active_callback',
					static function ( WP_Customize_Control $control ) {
						return 'infobar-content' === $control->id;
					}
				);
				$disabled = Customizer_Framework::section( 'disabled', array( 'active_callback' => '__return_false' ) );
				Customizer_Framework::get_control( 'post-layout' )->join( $disabled );
				Customizer_Framework::control( 'text', 'extra-field', array( 'label' => 'Extra' ) )
					->join( Customizer_Framework::get_section( 'infobar' ) );
			}
		);
		$settings = Customizer::get_settings();
		$this->assertSame( 'Extra', $settings['extra-field']['label'] );
		$this->assertSame( 'Edited', $settings['infobar-link-target']['label'] );
		$this->assertSame( 'test', $settings['infobar-link-target']['default'] );
		$this->assertSame( array( 'test' => 'Test' ), $settings['infobar-link-target']['choices'] );
		$this->assertStringNotContainsString( 'private-value', wp_json_encode( $settings ) );
		foreach ( array( 'infobar-position', 'infobar-align', 'infobar-font-color', 'infobar-content', 'post-layout', 'admin_email', 'official-website' ) as $id ) {
			$this->assertArrayNotHasKey( $id, $settings );
			$this->assertSame( 'unrecognized', Customizer::get_setting( $id )->get_error_code() );
		}
	}

	public function test_list_and_single_setting_use_the_same_final_registry() {
		set_theme_mod( 'accent-color', '#123456' );
		set_theme_mod( 'facebook-app-token', 'private-value' );
		$unrelated = Customizer_Framework::section( 'unrelated', array( 'title' => 'Unrelated' ) );
		Customizer_Framework::control( 'text', 'admin_email', array( 'type' => 'option' ) )->join( $unrelated );
		add_action(
			'snow_monkey_post_load_customizer',
			function () {
				$section = Customizer_Framework::get_section( 'infobar' );
				Customizer_Framework::control( 'text', 'extra-field', array( 'label' => 'Extra' ) )->join( $section );
				$target = Customizer_Framework::get_control( 'infobar-link-target' );
				$target->set_arg( 'choices', array( 'test' => 'Test' ) );
				$target->set_setting_arg( 'default', 'test' );
			}
		);
		add_action(
			'customize_register',
			function ( $manager ) {
				$manager->get_control( 'accent-color' )->label = 'Edited';
			},
			999
		);
		$this->prepare_request();
		$settings = Customizer::get_settings();
		$this->assertIsArray( $settings );
		$this->assertSame( $settings['accent-color'], Customizer::get_setting( 'accent-color' ) );
		$this->assertSame( 1, did_action( 'customize_controls_init' ) );
		$this->assertSame( 'Edited', $settings['accent-color']['label'] );
		$this->assertSame( '#123456', $settings['accent-color']['value'] );
		$this->assertSame( 'theme_mod', $settings['accent-color']['setting_type'] );
		$this->assertSame( 'design', $settings['accent-color']['panel']['id'] );
		$this->assertSame( 'base-design', $settings['accent-color']['section']['id'] );
		$this->assertSame( 'option', $settings['set-browser-cache']['setting_type'] );
		$this->assertSame( 'Extra', $settings['extra-field']['label'] );
		$this->assertSame( array( 'test' => 'Test' ), $settings['infobar-link-target']['choices'] );
		$this->assertSame( 'test', $settings['infobar-link-target']['default'] );
		$this->assertFalse( $settings['infobar-link-target']['active'] );
		$this->assertTrue( $settings['facebook-app-token']['sensitive'] );
		$this->assertNull( $settings['facebook-app-token']['value'] );
		$this->assertNull( $settings['facebook-app-token']['default'] );
		$this->assertStringNotContainsString( 'private-value', wp_json_encode( $settings ) );
		foreach ( array( 'official-website', 'blogname', 'unknown', 'admin_email' ) as $id ) {
			$this->assertArrayNotHasKey( $id, $settings );
			$this->assertSame( 'unrecognized', Customizer::get_setting( $id )->get_error_code() );
		}
	}

	public function test_page_visibility_is_ignored_only_while_listing() {
		register_post_type( 'qa_book', array( 'public' => true, 'has_archive' => true ) );
		register_taxonomy( 'qa_genre', 'qa_book', array( 'public' => true, 'hierarchical' => true ) );
		$genre = self::factory()->term->create( array( 'taxonomy' => 'qa_genre' ) );
		$cat = self::factory()->category->create();
		wp_cache_flush();
		$manager = $this->prepare_request();
		$id = 'category-' . $cat . '-accent-color';
		$section = $manager->get_section( 'design-category-' . $cat );
		$this->assertFalse( $section->active() );
		$settings = Customizer::get_settings();
		$this->assertArrayHasKey( $id, $settings );
		$this->assertArrayHasKey( 'qa_book-entries-layout', $settings );
		$this->assertArrayHasKey( 'qa_genre-' . $genre . '-header-image', $settings );
		$this->assertFalse( $section->active() );
		add_filter(
			'customize_section_active',
			function ( $active, $candidate ) use ( $section ) {
				return $section === $candidate ? false : $active;
			},
			10,
			2
		);
		$this->assertArrayNotHasKey( $id, Customizer::get_settings() );
		$this->assertWPError( Customizer::get_setting( $id ) );
	}

	public function test_removals_and_replacements_cannot_be_bypassed_by_id() {
		set_theme_mod( 'accent-color', '#123456' );
		add_action(
			'customize_register',
			function ( $manager ) {
				if ( is_admin() && 'customize.php' === $GLOBALS['pagenow'] ) {
					$manager->remove_control( 'accent-color' );
				}
				$manager->remove_setting( 'infobar-font-color' );
				$manager->get_control( 'infobar-position' )->active_callback = '__return_false';
				$manager->get_setting( 'infobar-align' )->capability = 'do_not_allow';
			},
			999
		);
		add_action(
			'customize_controls_init',
			function () {
				$GLOBALS['wp_customize']->remove_control( 'infobar-url' );
			},
			99
		);
		add_filter(
			'customize_control_active',
			function ( $active, $control ) {
				return 'infobar-content' === $control->id ? false : $active;
			},
			10,
			2
		);
		$manager = $this->prepare_request();
		$settings = Customizer::get_settings();
		$this->assertNotNull( $manager->get_setting( 'accent-color' ) );
		foreach ( array( 'accent-color', 'infobar-font-color', 'infobar-position', 'infobar-align', 'infobar-url', 'infobar-content' ) as $id ) {
			$this->assertArrayNotHasKey( $id, $settings );
			$this->assertWPError( Customizer::get_setting( $id ) );
		}
	}

	public function test_permissions_and_pending_values_are_checked_on_each_read() {
		$manager = $this->prepare_request();
		$this->assertIsArray( Customizer::get_setting( 'accent-color' ) );
		$manager->get_panel( 'design' )->capability = 'do_not_allow';
		$this->assertWPError( Customizer::get_setting( 'accent-color' ) );
		$manager->set_post_value( 'infobar-url', 'https://example.org/' );
		$this->assertSame( 'customizer_preview_values', Customizer::get_settings()->get_error_code() );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->assertSame( 'unauthorized', Customizer::get_settings()->get_error_code() );
		$this->assertSame( 'unauthorized', Customizer::get_setting( 'accent-color' )->get_error_code() );
	}

	public function test_suppressed_template_and_disabled_section_stay_unavailable() {
		set_theme_mod( 'infobar-position', 'header-bottom' );
		add_filter(
			'snow_monkey_pre_template_part_render',
			function ( $html, $slug ) {
				return 'app/customizer/infobar/controls/position' === $slug ? '' : $html;
			},
			10,
			2
		);
		add_action(
			'customize_register',
			function ( $manager ) {
				$manager->get_section( 'design-post' )->active_callback = '__return_false';
			},
			999
		);
		$manager = $this->prepare_request();
		$this->assertNotNull( $manager->get_control( 'post-layout' ) );
		$this->assertWPError( Customizer::get_setting( 'post-layout' ) );
		$this->assertWPError( Customizer::get_setting( 'infobar-position' ) );
		$this->assertIsArray( Customizer::get_setting( 'infobar-align' ) );
	}
}
