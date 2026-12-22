<?php
/**
 * Live preview on the settings screen.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Admin;

use SimplePostsTicker\Frontend\Shortcode;
use SimplePostsTicker\Service;
use SimplePostsTicker\Settings\Sanitizer;
use SimplePostsTicker\Settings\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the ticker with settings that are not saved yet.
 */
final class Preview implements Service {

	public const ACTION = 'spt_preview';

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'wp_ajax_' . self::ACTION, [ $this, 'respond' ] );
	}

	/**
	 * Send the preview of the posted form.
	 */
	public function respond(): void {
		check_ajax_referer( self::ACTION, 'nonce' );

		if ( ! current_user_can( SettingsPage::CAPABILITY ) ) {
			wp_send_json_error( null, 403 );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitizer cleans every field.
		$raw = isset( $_POST[ Settings::OPTION ] ) ? wp_unslash( $_POST[ Settings::OPTION ] ) : [];

		wp_send_json_success( self::html( Sanitizer::settings( $raw ) ) );
	}

	/**
	 * The ticker, or a note when it is empty.
	 *
	 * @param array<string, mixed> $settings Clean settings by option key.
	 */
	public static function html( array $settings ): string {
		$html = ( new Shortcode() )->build( [], $settings );

		return '' !== $html ? $html : '<p class="spt-preview__empty">' . esc_html__( 'No published posts match these settings, so the ticker is hidden.', 'simple-posts-ticker' ) . '</p>';
	}
}
