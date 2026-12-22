<?php
/**
 * Activation, deactivation and uninstall.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker;

use SimplePostsTicker\Admin\Notices;
use SimplePostsTicker\Content\LinkMetaBox;
use SimplePostsTicker\Content\TickerPostType;
use SimplePostsTicker\Settings\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * What happens when the plugin is turned on, turned off or deleted.
 */
final class Lifecycle {

	/**
	 * Show the welcome notice on the next admin page.
	 */
	public static function activate(): void {
		set_transient( Notices::WELCOME_TRANSIENT, true, MINUTE_IN_SECONDS );
	}

	/**
	 * Forget the notice flags, so the waiting time starts again.
	 */
	public static function deactivate(): void {
		Notices::forget();
	}

	/**
	 * Clean up every site of the network, or the only site.
	 */
	public static function uninstall(): void {
		if ( ! is_multisite() ) {
			self::uninstall_site();
			return;
		}

		$sites = get_sites(
			[
				'fields' => 'ids',
				'number' => 0,
			]
		);

		foreach ( $sites as $site_id ) {
			switch_to_blog( (int) $site_id );
			self::uninstall_site();
			restore_current_blog();
		}
	}

	/**
	 * Clean up the current site.
	 */
	private static function uninstall_site(): void {
		Notices::forget();

		if ( '1' !== Settings::all()['spt_delete_data'] ) {
			return;
		}

		delete_option( Settings::OPTION );

		// The post type is not registered now, so ask for every status by name.
		$tickers = get_posts(
			[
				'post_type'   => TickerPostType::NAME,
				'post_status' => [ 'publish', 'future', 'draft', 'pending', 'private', 'trash', 'auto-draft' ],
				'numberposts' => -1,
				'fields'      => 'ids',
			]
		);

		foreach ( $tickers as $ticker_id ) {
			wp_delete_post( $ticker_id, true );
		}

		delete_post_meta_by_key( LinkMetaBox::META_KEY );
	}
}
