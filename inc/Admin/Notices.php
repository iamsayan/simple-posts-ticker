<?php
/**
 * Admin notices.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Admin;

use SimplePostsTicker\Service;

defined( 'ABSPATH' ) || exit;

/**
 * The welcome notice, and the review and donation requests. The requests show
 * only on the Dashboard and Plugins screens, and only after some days.
 */
final class Notices implements Service {

	public const WELCOME_TRANSIENT = 'spt-admin-notice-on-activation';

	private const ACTION = 'spt_notice';

	/**
	 * Options and waiting times (in days) of each request. "later" hides it
	 * for "again" days, any other answer for good.
	 */
	private const REQUESTS = [
		'rating' => [
			'installed' => 'spt_plugin_installed_time',
			'hidden'    => 'spt_plugin_dismiss_rating_notice',
			'later'     => 'spt_plugin_no_thanks_rating_notice',
			'time'      => 'spt_plugin_dismissed_time',
			'filter'    => 'spt_plugin_hide_sticky_notice',
			'after'     => 10,
			'again'     => 14,
		],
		'donate' => [
			'installed' => 'spt_plugin_installed_time_donate',
			'hidden'    => 'spt_plugin_dismiss_donate_notice',
			'later'     => 'spt_plugin_no_thanks_donate_notice',
			'time'      => 'spt_plugin_dismissed_time_donate',
			'filter'    => 'spt_plugin_hide_sticky_donate_notice',
			'after'     => 15,
			'again'     => 30,
		],
	];

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'admin_notices', [ $this, 'welcome' ] );
		add_action( 'admin_notices', [ $this, 'requests' ] );
		add_action( 'admin_post_' . self::ACTION, [ $this, 'answer' ] );
	}

	/**
	 * Delete the stored answers and times.
	 */
	public static function forget(): void {
		delete_transient( self::WELCOME_TRANSIENT );

		foreach ( self::REQUESTS as $request ) {
			foreach ( [ 'installed', 'hidden', 'later', 'time' ] as $name ) {
				delete_option( $request[ $name ] );
			}
		}
	}

	/**
	 * Point to the settings after activation.
	 */
	public function welcome(): void {
		if ( ! current_user_can( SettingsPage::CAPABILITY ) || ! get_transient( self::WELCOME_TRANSIENT ) ) {
			return;
		}

		delete_transient( self::WELCOME_TRANSIENT );
		printf(
			'<div class="notice notice-success is-dismissible"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			esc_html__( 'Simple Posts Ticker is ready.', 'simple-posts-ticker' ),
			esc_url( SettingsPage::url() ),
			esc_html__( 'Set up your ticker', 'simple-posts-ticker' )
		);
	}

	/**
	 * Show at most one request.
	 */
	public function requests(): void {
		$screen = get_current_screen();

		if ( ! $screen || ! in_array( $screen->id, [ 'dashboard', 'plugins' ], true ) || ! current_user_can( SettingsPage::CAPABILITY ) ) {
			return;
		}

		if ( $this->is_due( 'rating' ) ) {
			$this->request(
				'rating',
				__( 'You have used Simple Posts Ticker for more than a week. Could you give it a 5-star rating on WordPress.org? It helps others find the plugin.', 'simple-posts-ticker' ),
				'https://wordpress.org/support/plugin/simple-posts-ticker/reviews/?filter=5#new-post',
				__( 'Rate the plugin', 'simple-posts-ticker' ),
				__( 'I already did', 'simple-posts-ticker' )
			);
		} elseif ( $this->is_due( 'donate' ) ) {
			$this->request(
				'donate',
				__( 'Do you like Simple Posts Ticker? A small donation helps to keep this free plugin supported.', 'simple-posts-ticker' ),
				'https://www.paypal.me/iamsayan',
				__( 'Donate', 'simple-posts-ticker' ),
				__( 'I already donated', 'simple-posts-ticker' )
			);
		}
	}

	/**
	 * Store the answer to a request.
	 */
	public function answer(): void {
		check_admin_referer( self::ACTION );

		if ( ! current_user_can( SettingsPage::CAPABILITY ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'simple-posts-ticker' ), '', [ 'response' => 403 ] );
		}

		$request = self::REQUESTS[ sanitize_key( $_GET['request'] ?? '' ) ] ?? null;

		if ( $request ) {
			update_option( $request['hidden'], '1', false );

			if ( 'later' === sanitize_key( $_GET['answer'] ?? '' ) ) {
				update_option( $request['later'], '1', false );
				update_option( $request['time'], time(), false );
			}
		}

		$back = wp_get_referer();
		wp_safe_redirect( $back ? $back : admin_url() );
		exit;
	}

	/**
	 * Whether it is time to show a request.
	 *
	 * @param string $name Key of self::REQUESTS.
	 */
	private function is_due( string $name ): bool {
		$request   = self::REQUESTS[ $name ];
		$installed = (int) get_option( $request['installed'] );

		if ( ! $installed ) {
			update_option( $request['installed'], time(), false );
			return false;
		}

		/**
		 * Filters whether to hide this request: spt_plugin_hide_sticky_notice
		 * (review) or spt_plugin_hide_sticky_donate_notice (donation).
		 *
		 * @param bool $hide Default false.
		 */
		if ( $installed > time() - $request['after'] * DAY_IN_SECONDS || apply_filters( $request['filter'], false ) ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- Both start with spt_.
			return false;
		}

		if ( '1' !== get_option( $request['hidden'] ) ) {
			return true;
		}

		return '1' === get_option( $request['later'] ) && (int) get_option( $request['time'] ) < time() - $request['again'] * DAY_IN_SECONDS;
	}

	/**
	 * Print a request.
	 *
	 * @param string $name    Key of self::REQUESTS.
	 * @param string $message Message.
	 * @param string $url     Address of the main button.
	 * @param string $button  Text of the main button.
	 * @param string $done    Text of the "already did" link.
	 */
	private function request( string $name, string $message, string $url, string $button, string $done ): void {
		$answer = wp_nonce_url( admin_url( 'admin-post.php?action=' . self::ACTION . '&request=' . $name ), self::ACTION );

		printf(
			'<div class="notice notice-info"><p>%1$s</p><p><a class="button button-primary" href="%2$s" target="_blank" rel="noopener">%3$s</a> <a class="button-link" style="margin:0 12px" href="%4$s">%5$s</a> <a class="button-link" href="%6$s">%7$s</a></p></div>',
			esc_html( $message ),
			esc_url( $url ),
			esc_html( $button ),
			esc_url( $answer ),
			esc_html( $done ),
			esc_url( add_query_arg( 'answer', 'later', $answer ) ),
			esc_html__( 'Maybe later', 'simple-posts-ticker' )
		);
	}
}
