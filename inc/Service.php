<?php
/**
 * Contract for classes that add WordPress hooks.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker;

defined( 'ABSPATH' ) || exit;

/**
 * A part of the plugin that hooks into WordPress.
 */
interface Service {

	/**
	 * Add the hooks.
	 */
	public function register(): void;
}
