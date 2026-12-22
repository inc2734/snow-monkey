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

		// The test bootstrap has already run init without a preview.
		add_action( 'snow_monkey_pre_load_customizer', array( Customizer::class, 'track_definitions' ), PHP_INT_MIN );
		do_action( 'snow_monkey_pre_load_customizer' );
		Helper::load_files( 'get_template_parts', get_template_directory() . '/app/customizer', true );
		do_action( 'snow_monkey_post_load_customizer' );
		$wp_customize->wp_loaded();
		do_action( 'load-customize.php' );

		return $wp_customize;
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
		$this->assertSame( 'customizer_not_ready', Customizer::get_settings()->get_error_code() );
		$this->assertSame( 0, $calls );
		$this->assertFalse( is_customize_preview() );
		$this->assertSame( 0, did_action( 'customize_register' ) );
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
