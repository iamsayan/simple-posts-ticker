<?php
/**
 * Text helpers.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Support;

defined( 'ABSPATH' ) || exit;

/**
 * Cleans and shortens one-line texts.
 */
final class Text {

	/**
	 * Plain text on one line. Unlike sanitize_text_field(), spaces at the start
	 * and end stay, because separators such as " - " need them.
	 *
	 * @param string $text Text.
	 */
	public static function phrase( string $text ): string {
		$text = wp_check_invalid_utf8( $text );
		$text = (string) preg_replace( '/[\r\n\t\0]+/', ' ', $text );

		return wp_strip_all_tags( "|{$text}|" ) === "|{$text}|" ? $text : sanitize_text_field( $text );
	}

	/**
	 * Decode entities and drop tags, for text that is escaped later.
	 *
	 * @param string $html HTML.
	 */
	public static function plain( string $html ): string {
		return trim( html_entity_decode( wp_strip_all_tags( $html, true ), ENT_QUOTES, 'UTF-8' ) );
	}

	/**
	 * Shorten a text without cutting a character in half.
	 *
	 * @param string $text   Plain text.
	 * @param int    $length Most characters to keep.
	 */
	public static function shorten( string $text, int $length ): string {
		if ( $length < 1 || mb_strlen( $text ) <= $length ) {
			return $text;
		}

		return rtrim( mb_substr( $text, 0, $length ) ) . '…';
	}
}
