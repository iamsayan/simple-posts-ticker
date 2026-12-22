<?php
/**
 * Setting value checks.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Settings;

use SimplePostsTicker\Support\Css;
use SimplePostsTicker\Support\Text;

defined( 'ABSPATH' ) || exit;

/**
 * Cleans settings from the form, an import file, the database or a shortcode.
 */
final class Sanitizer {

	/**
	 * Clean a full set of settings. Unknown keys are dropped and missing or
	 * invalid values become the default.
	 *
	 * @param mixed $raw Unslashed settings.
	 * @return array<string, mixed>
	 */
	public static function settings( $raw ): array {
		$raw   = is_array( $raw ) ? $raw : [];
		$clean = [];

		foreach ( Schema::FIELDS as $key => $field ) {
			$clean[ $key ] = self::value( $key, $raw[ $key ] ?? null, $field['default'] );
		}

		return $clean;
	}

	/**
	 * Clean one value.
	 *
	 * @param string $key      Setting key from Schema::FIELDS.
	 * @param mixed  $value    Unslashed value.
	 * @param mixed  $fallback Returned when the value is missing or not valid.
	 * @return mixed
	 */
	public static function value( string $key, $value, $fallback ) {
		$field = Schema::FIELDS[ $key ];

		if ( 'terms' === $field['type'] ) {
			return null === $value ? $fallback : self::terms( $value );
		}

		if ( ! is_scalar( $value ) ) {
			return $fallback;
		}

		$value = is_bool( $value ) ? ( $value ? 'true' : 'false' ) : (string) $value;

		switch ( $field['type'] ) {
			case 'integer':
				$clean = self::integer( $value, $field );
				break;
			case 'choice':
				$clean = self::choice( $value, $field );
				break;
			case 'switch':
				$state = filter_var( $value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE );
				$clean = null === $state ? null : $field['choices'][ $state ? 0 : 1 ];
				break;
			case 'size':
				$clean = Css::size( $value );
				break;
			case 'color':
				$clean = '' === trim( $value ) ? '' : Css::color( $value );
				break;
			case 'phrase':
				$clean = Text::phrase( $value );
				break;
			case 'post_types':
				$types = array_filter( array_map( 'sanitize_key', explode( ',', $value ) ) );
				$clean = $types ? implode( ',', $types ) : null;
				break;
			case 'css':
				$clean = Css::stylesheet( $value );
				break;
			default:
				$clean = sanitize_text_field( $value );
		}

		return $clean ?? $fallback;
	}

	/**
	 * Clean a whole number.
	 *
	 * @param string               $value Value.
	 * @param array<string, mixed> $field Field from the schema.
	 */
	private static function integer( string $value, array $field ): ?int {
		if ( ! is_numeric( trim( $value ) ) ) {
			return null;
		}

		$number = (int) $value;
		$number = isset( $field['min'] ) ? max( $field['min'], $number ) : $number;
		$number = isset( $field['max'] ) ? min( $field['max'], $number ) : $number;

		return isset( $field['not'] ) && $number === $field['not'] ? null : $number;
	}

	/**
	 * Match a value with one of the choices, whatever its case.
	 *
	 * @param string               $value Value.
	 * @param array<string, mixed> $field Field from the schema.
	 */
	private static function choice( string $value, array $field ): ?string {
		$value = strtolower( trim( $value ) );
		$value = $field['aliases'][ $value ] ?? $value;

		foreach ( $field['choices'] as $choice ) {
			if ( strtolower( $choice ) === $value ) {
				return $choice;
			}
		}

		return null;
	}

	/**
	 * Clean a list of term IDs. A negative ID leaves the category out.
	 *
	 * @param mixed $value Array, or IDs separated by commas.
	 * @return int[]
	 */
	private static function terms( $value ): array {
		$ids = is_array( $value ) ? array_filter( $value, 'is_scalar' ) : wp_parse_list( is_scalar( $value ) ? (string) $value : '' );

		return array_values( array_unique( array_filter( array_map( 'intval', $ids ) ) ) );
	}
}
