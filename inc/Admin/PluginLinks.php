<?php
/**
 * Links on the Plugins screen.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Admin;

use SimplePostsTicker\Plugin;
use SimplePostsTicker\Service;

defined( 'ABSPATH' ) || exit;

/**
 * Adds links below the plugin's name and description.
 */
final class PluginLinks implements Service {

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_filter( 'plugin_action_links_' . plugin_basename( SPT_PLUGIN_FILE ), [ $this, 'action_links' ] );
		add_filter( 'plugin_row_meta', [ $this, 'row_meta' ], 10, 2 );
	}

	/**
	 * Add the Settings link.
	 *
	 * @param string[] $links Links.
	 * @return string[]
	 */
	public function action_links( array $links ): array {
		array_unshift( $links, sprintf( '<a href="%1$s">%2$s</a>', esc_url( SettingsPage::url() ), esc_html__( 'Settings', 'simple-posts-ticker' ) ) );

		return $links;
	}

	/**
	 * Add the help links.
	 *
	 * @param string[] $links Links.
	 * @param string   $file  Plugin of this row.
	 * @return string[]
	 */
	public function row_meta( array $links, string $file = '' ): array {
		if ( plugin_basename( SPT_PLUGIN_FILE ) !== $file ) {
			return $links;
		}

		$extra = [
			Plugin::docs_url()                => __( 'Documentation', 'simple-posts-ticker' ),
			'https://wordpress.org/support/plugin/simple-posts-ticker/' => __( 'Support', 'simple-posts-ticker' ),
			'https://www.paypal.me/iamsayan/' => __( 'Donate', 'simple-posts-ticker' ),
		];

		foreach ( $extra as $url => $label ) {
			$links[] = sprintf( '<a href="%1$s" target="_blank" rel="noopener">%2$s</a>', esc_url( $url ), esc_html( $label ) );
		}

		return $links;
	}
}
