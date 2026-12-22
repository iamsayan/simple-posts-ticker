<?php
/**
 * Scripts and styles of the ticker.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Frontend;

use SimplePostsTicker\Plugin;
use SimplePostsTicker\Service;
use SimplePostsTicker\Settings\Settings;
use WP_Post;

defined( 'ABSPATH' ) || exit;

/**
 * Loads the ticker's files only on pages that show a ticker.
 */
final class Assets implements Service {

	public const HANDLE = 'simple-posts-ticker';

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		// Block themes render the content before wp_enqueue_scripts, so register early.
		add_action( 'init', [ $this, 'register_files' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_early' ] );
	}

	/**
	 * Register the script and stylesheet.
	 */
	public function register_files(): void {
		wp_register_style( self::HANDLE, Plugin::asset( 'css/ticker', 'css' ), [], SPT_PLUGIN_VERSION );
		wp_register_script( self::HANDLE, Plugin::asset( 'js/ticker', 'js' ), [], SPT_PLUGIN_VERSION, true );
	}

	/**
	 * Load the stylesheet in the head when the page's content has the shortcode.
	 * For a ticker elsewhere (a widget, a template) it loads with the ticker.
	 */
	public function enqueue_early(): void {
		$post = is_singular() ? get_queried_object() : null;

		if ( $post instanceof WP_Post && has_shortcode( $post->post_content, Shortcode::TAG ) ) {
			self::enqueue();
		}
	}

	/**
	 * Load the files on this page.
	 */
	public static function enqueue(): void {
		if ( wp_style_is( self::HANDLE, 'enqueued' ) ) {
			return;
		}

		wp_enqueue_style( self::HANDLE );
		wp_enqueue_script( self::HANDLE );

		$css = Settings::all()['spt_custom_css'];

		if ( '' !== $css && ! is_admin() ) {
			wp_add_inline_style( self::HANDLE, $css );
		}
	}
}
