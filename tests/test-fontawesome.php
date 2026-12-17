<?php

use Snow_Monkey\FontAwesome;

class FontAwesome_Test extends WP_UnitTestCase {

	public function set_up() {
		parent::set_up();
		delete_option( 'snow_monkey_fontawesome_initialized' );
		remove_theme_mods();
	}

	public function test_upgrade_and_explicit_selection() {
		$this->assertSame( 'all', FontAwesome\loading_method() );
		set_theme_mod( 'use-lightweight-fontawesome', false );
		$this->assertSame( 'all', FontAwesome\loading_method() );
		set_theme_mod( 'use-lightweight-fontawesome', true );
		$this->assertSame( 'lightweight', FontAwesome\loading_method() );

		foreach ( array( 'svg', 'svg-all', 'all', 'lightweight' ) as $method ) {
			set_theme_mod( 'fontawesome-loading-method', $method );
			$this->assertSame( $method, FontAwesome\loading_method() );
		}
	}

	public function test_full_svg_assets_on_front_end() {
		set_theme_mod( 'fontawesome-loading-method', 'svg-all' );
		do_action( 'wp_enqueue_scripts' );
		$this->assert_full_svg_assets();
	}

	public function test_full_svg_assets_in_block_editor() {
		set_current_screen( 'post' );
		set_theme_mod( 'fontawesome-loading-method', 'svg-all' );
		do_action( 'enqueue_block_assets' );
		$this->assert_full_svg_assets();
	}

	private function assert_full_svg_assets() {
		$handle = \Framework\Helper::get_main_script_handle() . '-fontawesome';
		$this->assertTrue( wp_style_is( $handle ) );
		$this->assertStringEndsWith( '/fontawesome-all.css', wp_styles()->registered[ $handle ]->src );
		$this->assertFalse( wp_script_is( $handle ) );
		$this->assertFalse( wp_script_is( 'fontawesome6' ) );
	}

	public function test_new_activation_and_reactivation() {
		$themes = array( get_template() => wp_get_theme() );
		set_theme_mod( 'nav_menu_locations', array() );
		set_theme_mod( 'custom_css_post_id', -1 );
		set_theme_mod( 'post-entries-layout', false );
		set_theme_mod( 'archive-post-layout', '' );
		set_theme_mod( 'post-layout', false );

		FontAwesome\initialize( 'previous', $themes, false );
		$this->assertSame( 'svg', get_theme_mod( 'fontawesome-loading-method' ) );
		FontAwesome\initialize( 'previous', $themes, true );
		$this->assertSame( 'svg', FontAwesome\loading_method() );

		remove_theme_mods();
		FontAwesome\initialize( 'previous', $themes, false );
		$this->assertSame( 'all', FontAwesome\loading_method() );
	}

	public function test_customizer_choices_can_be_saved() {
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$id      = 'fontawesome-loading-method';
		$control = \Inc2734\WP_Customizer_Framework\Framework::get_control( $id );
		$manager = new WP_Customize_Manager();
		$setting = $manager->add_setting( $id, $control->get_setting_args() );
		$choices = array_keys( $control->get_arg( 'choices' ) );
		$this->assertSame( array( 'svg', 'svg-all', 'lightweight', 'all' ), $choices );

		foreach ( $choices as $method ) {
			$manager->set_post_value( $id, $method );
			$setting->save();
			$this->assertSame( $method, get_theme_mods()[ $id ] );
		}
	}

	public function test_existing_installations_keep_their_settings() {
		$themes = array( get_template() => wp_get_theme() );
		$child  = new class() {
			public function get( $header ) {
				return 'Template' === $header ? get_template() : '';
			}
		};

		foreach ( array(
			array( 'previous', $themes, true ),
			array( 'previous', $themes + array( 'custom-directory' => $child ), false ),
			array( get_template(), $themes, false ),
			array( '', $themes, false ),
		) as $args ) {
			delete_option( 'snow_monkey_fontawesome_initialized' );
			FontAwesome\initialize( ...$args );
			$this->assertSame( 'existing', get_option( 'snow_monkey_fontawesome_initialized' ) );
			$this->assertArrayNotHasKey( 'fontawesome-loading-method', get_theme_mods() );
		}

		foreach ( array( 'use-lightweight-fontawesome', 'unrelated-setting' ) as $key ) {
			delete_option( 'snow_monkey_fontawesome_initialized' );
			set_theme_mod( $key, false );
			FontAwesome\initialize( 'previous', $themes, false );
			$this->assertSame( 'all', FontAwesome\loading_method() );
			remove_theme_mod( $key );
		}
	}
}
