<?php
/**
 * Settings screen.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Admin;

use SimplePostsTicker\Frontend\Assets;
use SimplePostsTicker\Plugin;
use SimplePostsTicker\Service;
use SimplePostsTicker\Settings\Sanitizer;
use SimplePostsTicker\Settings\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Settings → Simple Posts Ticker.
 */
final class SettingsPage implements Service {

	public const SLUG       = 'simple-posts-ticker';
	public const CAPABILITY = 'manage_options';

	private const GROUP  = 'spt_plugin_settings_fields';
	private const HANDLE = 'simple-posts-ticker-admin';

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'admin_menu', [ $this, 'add_page' ] );
		add_action( 'admin_init', [ $this, 'register_setting' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
	}

	/**
	 * Address of the screen.
	 *
	 * @param string $tab Tab to open.
	 */
	public static function url( string $tab = '' ): string {
		return admin_url( 'options-general.php?page=' . self::SLUG ) . ( '' !== $tab ? "#{$tab}" : '' );
	}

	/**
	 * Add the menu item.
	 */
	public function add_page(): void {
		$title = __( 'Simple Posts Ticker', 'simple-posts-ticker' );

		add_options_page( $title, $title, self::CAPABILITY, self::SLUG, [ $this, 'render' ] );
	}

	/**
	 * Register the option, so options.php saves it (with nonce and permission checks).
	 */
	public function register_setting(): void {
		register_setting(
			self::GROUP,
			Settings::OPTION,
			[
				'type'              => 'object',
				'sanitize_callback' => [ Sanitizer::class, 'settings' ],
				'show_in_rest'      => false,
			]
		);
	}

	/**
	 * Load the files of this screen.
	 *
	 * @param string $hook Current screen.
	 */
	public function enqueue( string $hook ): void {
		if ( 'settings_page_' . self::SLUG !== $hook ) {
			return;
		}

		Assets::enqueue();
		wp_enqueue_style( self::HANDLE, Plugin::asset( 'css/admin', 'css' ), [ 'wp-color-picker' ], SPT_PLUGIN_VERSION );
		wp_enqueue_script( self::HANDLE, Plugin::asset( 'js/admin', 'js' ), [ 'jquery', 'wp-color-picker' ], SPT_PLUGIN_VERSION, true );
		wp_add_inline_script(
			self::HANDLE,
			'window.sptAdmin = ' . wp_json_encode(
				[
					'ajaxUrl' => admin_url( 'admin-ajax.php' ),
					'nonce'   => wp_create_nonce( Preview::ACTION ),
					'action'  => Preview::ACTION,
					// False when the user turned off syntax highlighting in their profile.
					'editor'  => wp_enqueue_code_editor( [ 'type' => 'text/css' ] ),
					'text'    => [
						'unsaved' => __( 'Unsaved changes', 'simple-posts-ticker' ),
						'saving'  => __( 'Saving…', 'simple-posts-ticker' ),
						'saved'   => __( 'Settings saved', 'simple-posts-ticker' ),
						'fixed'   => __( 'Settings saved. Values that are not valid were replaced.', 'simple-posts-ticker' ),
						'failed'  => __( 'Not saved. Reload the page and try again.', 'simple-posts-ticker' ),
						'preview' => __( 'The preview could not be loaded.', 'simple-posts-ticker' ),
						'copied'  => __( 'Copied', 'simple-posts-ticker' ),
					],
				],
				JSON_HEX_TAG
			) . ';',
			'before'
		);
	}

	/**
	 * Print the screen.
	 */
	public function render(): void {
		$settings = Settings::all();
		$fields   = new FieldRenderer( $settings );
		$tabs     = Layout::tabs();
		$group    = self::GROUP;
		$preview  = Preview::html( $settings );

		require Plugin::path( 'templates/settings.php' );
	}
}
