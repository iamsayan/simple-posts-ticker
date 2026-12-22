<?php
/**
 * Plugin bootstrap.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker;

defined( 'ABSPATH' ) || exit;

/**
 * Starts the services and knows where things are.
 */
final class Plugin {

	private const DOCS_URL = 'https://github.com/iamsayan/simple-posts-ticker/blob/master/docs/';

	private const SERVICES = [
		Content\TickerPostType::class,
		Frontend\Assets::class,
		Frontend\Shortcode::class,
	];

	private const ADMIN_SERVICES = [
		Content\LinkMetaBox::class,
		Admin\SettingsPage::class,
		Admin\Preview::class,
		Admin\Tools::class,
		Admin\Notices::class,
		Admin\PluginLinks::class,
	];

	/**
	 * Register every service. Admin ones only load in wp-admin (AJAX included).
	 */
	public static function boot(): void {
		$services = is_admin() ? array_merge( self::SERVICES, self::ADMIN_SERVICES ) : self::SERVICES;

		foreach ( $services as $service ) {
			( new $service() )->register();
		}
	}

	/**
	 * URL of a file in the plugin folder.
	 *
	 * @param string $path Path from the plugin folder.
	 */
	public static function url( string $path ): string {
		return plugins_url( $path, SPT_PLUGIN_FILE );
	}

	/**
	 * URL of a script or stylesheet: minified, or the source with SCRIPT_DEBUG.
	 *
	 * @param string $name Path below assets/ without extension, e.g. js/ticker.
	 * @param string $type File extension: js or css.
	 * @return non-empty-string
	 */
	public static function asset( string $name, string $type ): string {
		$suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		return self::url( '' ) . "/assets/{$name}{$suffix}.{$type}";
	}

	/**
	 * Absolute path of a file in the plugin folder.
	 *
	 * @param string $path Path from the plugin folder.
	 */
	public static function path( string $path ): string {
		return plugin_dir_path( SPT_PLUGIN_FILE ) . $path;
	}

	/**
	 * URL of a documentation page.
	 *
	 * @param string $page Page below docs/, e.g. help/faq.md.
	 */
	public static function docs_url( string $page = 'README.md' ): string {
		return self::DOCS_URL . $page;
	}
}
