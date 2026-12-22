<?php
/**
 * CSS value checks.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Support;

defined( 'ABSPATH' ) || exit;

/**
 * Lets through only CSS that is safe to print in a style attribute or tag.
 *
 * Shortcode attributes are written by authors, who must not be able to add
 * other CSS properties to the page.
 */
final class Css {

	/**
	 * Clean a size or a list of sizes: "10px", "0 1em", "calc(1em + 2px)".
	 *
	 * @param string $value Value to check.
	 * @return string|null The value, or null when it is not a size.
	 */
	public static function size( string $value ): ?string {
		$value = trim( $value );

		if ( ! preg_match( '/^[a-z0-9\s.%+\-*\/(),]+$/i', $value ) || substr_count( $value, '(' ) !== substr_count( $value, ')' ) || false !== strpos( $value, '/*' ) ) {
			return null;
		}

		if ( false !== strpos( $value, '(' ) ) {
			preg_match_all( '/([a-z-]*)\(/i', $value, $functions );
			$allowed = [ '', 'calc', 'min', 'max', 'clamp', 'var' ];

			return array_diff( array_map( 'strtolower', $functions[1] ), $allowed ) ? null : $value;
		}

		$number  = '[+-]?(?:\d+\.?\d*|\.\d+)(?:%|[a-z]{1,5})?';
		$keyword = 'auto|thin|medium|thick|smaller|larger|(?:xx?-)?small|(?:xx?x?-)?large|inherit|initial|unset|revert';

		if ( ! preg_match( "#^(?:{$number}|{$keyword})(?:(?:\s+|\s*/\s*)(?:{$number}|{$keyword}))*$#i", $value ) ) {
			return null;
		}

		// "10" is not valid CSS; read it as pixels.
		return preg_replace( '/(?<![\w.])(-?(?:\d*\.)?\d*[1-9]\d*|-?\d*[1-9]\d*\.\d+)(?=\s|$)/', '$1px', $value );
	}

	/**
	 * Clean a color: hex, a name, rgb(), hsl() or a CSS variable.
	 *
	 * @param string $value Value to check.
	 * @return string|null The value, or null when it is not a color.
	 */
	public static function color( string $value ): ?string {
		$value    = trim( $value );
		$patterns = [
			'#(?:[a-f0-9]{3,4}|[a-f0-9]{6}|[a-f0-9]{8})',
			'[a-z]+',
			'(?:rgb|hsl)a?\([\d\s.,%\/a-z]+\)',
			'var\(--[\w-]+\)',
		];

		return preg_match( '/^(?:' . implode( '|', $patterns ) . ')$/i', $value ) ? $value : null;
	}

	/**
	 * Clean a stylesheet, so it cannot close its style tag.
	 *
	 * Runs until nothing changes: removing one tag can create another one.
	 *
	 * @param string $css Stylesheet.
	 */
	public static function stylesheet( string $css ): string {
		$css = str_replace( "\0", '', wp_check_invalid_utf8( $css ) );

		do {
			$before = $css;
			$css    = (string) preg_replace( '#</?style[^>]*>?#i', '', $css );
		} while ( $before !== $css );

		return trim( $css );
	}

	/**
	 * Build the value of a style attribute from CSS variables.
	 *
	 * Empty values and keywords such as "inherit" are left out: a keyword would
	 * apply to the variable itself, not to the property that uses it.
	 *
	 * @param array<string, string> $variables Values by variable name, without the leading "--spt-".
	 */
	public static function variables( array $variables ): string {
		$style = '';

		foreach ( $variables as $name => $value ) {
			if ( '' !== $value && ! in_array( strtolower( $value ), [ 'inherit', 'initial', 'unset', 'revert' ], true ) ) {
				$style .= "--spt-{$name}:{$value};";
			}
		}

		return $style;
	}
}
