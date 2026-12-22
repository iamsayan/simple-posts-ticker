<?php
/**
 * Saved settings.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Reads the plugin's option.
 */
final class Settings {

	public const OPTION = 'spt_plugin_settings';

	/**
	 * All settings by option key, with defaults for the missing ones.
	 *
	 * Values are cleaned here too: versions before 2.0 saved them unchecked.
	 *
	 * @return array<string, mixed>
	 */
	public static function all(): array {
		return Sanitizer::settings( get_option( self::OPTION ) );
	}

	/**
	 * Settings by shortcode attribute.
	 *
	 * @param array<string, mixed> $settings Settings by option key.
	 * @return array<string, mixed>
	 */
	public static function to_attributes( array $settings ): array {
		$attributes = [];

		foreach ( Schema::FIELDS as $key => $field ) {
			if ( isset( $field['attribute'] ) ) {
				$attributes[ $field['attribute'] ] = $settings[ $key ];
			}
		}

		return $attributes;
	}
}
