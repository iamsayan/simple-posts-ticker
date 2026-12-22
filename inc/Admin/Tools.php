<?php
/**
 * Export, import and reset.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Admin;

use SimplePostsTicker\Service;
use SimplePostsTicker\Settings\Sanitizer;
use SimplePostsTicker\Settings\Schema;
use SimplePostsTicker\Settings\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Handles the forms on the Tools tab. Each has its own nonce.
 */
final class Tools implements Service {

	public const EXPORT = 'spt_export';
	public const IMPORT = 'spt_import';
	public const RESET  = 'spt_reset';

	private const MAX_FILE_SIZE = 512 * KB_IN_BYTES;
	private const RESULT        = 'spt_result';

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'admin_post_' . self::EXPORT, [ $this, 'export' ] );
		add_action( 'admin_post_' . self::IMPORT, [ $this, 'import' ] );
		add_action( 'admin_post_' . self::RESET, [ $this, 'reset' ] );
		add_action( 'admin_notices', [ $this, 'notice' ] );
		add_filter( 'removable_query_args', [ $this, 'removable_query_args' ] );
	}

	/**
	 * Send the settings as a file.
	 */
	public function export(): void {
		$this->authorize( self::EXPORT );

		$site = sanitize_title( (string) preg_replace( '#^https?://#', '', home_url() ) );

		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( sprintf( 'Content-Disposition: attachment; filename="%s-spt-export-%s.json"', $site, wp_date( 'Y-m-d' ) ) );

		echo wp_json_encode( Settings::all(), JSON_PRETTY_PRINT );
		exit;
	}

	/**
	 * Replace the settings with those of an uploaded file.
	 */
	public function import(): void {
		$this->authorize( self::IMPORT );

		$settings = $this->uploaded_settings();

		if ( null === $settings ) {
			$this->finish( 'invalid' );
		}

		update_option( Settings::OPTION, Sanitizer::settings( $settings ) );
		$this->finish( 'imported' );
	}

	/**
	 * Delete the settings. Tickers are content, so they stay.
	 */
	public function reset(): void {
		$this->authorize( self::RESET );

		delete_option( Settings::OPTION );
		$this->finish( 'reset' );
	}

	/**
	 * Show what happened.
	 */
	public function notice(): void {
		$screen = get_current_screen();
		$result = isset( $_GET[ self::RESULT ] ) ? sanitize_key( $_GET[ self::RESULT ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only picks a message.

		if ( '' === $result || ! $screen || 'settings_page_' . SettingsPage::SLUG !== $screen->id ) {
			return;
		}

		$messages = [
			'imported' => __( 'Settings imported.', 'simple-posts-ticker' ),
			'reset'    => __( 'Settings reset to the defaults.', 'simple-posts-ticker' ),
			'invalid'  => __( 'Nothing was imported. Choose a .json file exported from Simple Posts Ticker.', 'simple-posts-ticker' ),
		];

		if ( isset( $messages[ $result ] ) ) {
			printf(
				'<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>',
				'invalid' === $result ? 'error' : 'success',
				esc_html( $messages[ $result ] )
			);
		}
	}

	/**
	 * Remove the result from the address bar, so a reload does not repeat it.
	 *
	 * @param string[] $args Query arguments.
	 * @return string[]
	 */
	public function removable_query_args( array $args ): array {
		$args[] = self::RESULT;

		return $args;
	}

	/**
	 * Read the uploaded file.
	 *
	 * @return array<string, mixed>|null Null when it is not a settings file.
	 */
	private function uploaded_settings(): ?array {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput -- Nonce checked in authorize(); the file is checked below.
		$file = $_FILES['import_file'] ?? null;

		if ( ! is_array( $file ) || ! isset( $file['tmp_name'], $file['error'], $file['size'] ) || UPLOAD_ERR_OK !== $file['error'] ) {
			return null;
		}

		if ( $file['size'] > self::MAX_FILE_SIZE || ! is_uploaded_file( $file['tmp_name'] ) ) {
			return null;
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A local upload.
		$settings = json_decode( (string) file_get_contents( $file['tmp_name'] ), true );

		return is_array( $settings ) && array_intersect_key( $settings, Schema::FIELDS ) ? $settings : null;
	}

	/**
	 * Stop unless the form is genuine and the user may change settings.
	 *
	 * @param string $action Action, also the nonce action.
	 */
	private function authorize( string $action ): void {
		check_admin_referer( $action );

		if ( ! current_user_can( SettingsPage::CAPABILITY ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'simple-posts-ticker' ), '', [ 'response' => 403 ] );
		}
	}

	/**
	 * Go back to the settings screen.
	 *
	 * @param string $result Key of the message to show.
	 * @return never
	 */
	private function finish( string $result ): void {
		wp_safe_redirect( add_query_arg( self::RESULT, $result, SettingsPage::url() ) . '#tools' );
		exit;
	}
}
