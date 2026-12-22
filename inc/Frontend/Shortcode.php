<?php
/**
 * The ticker shortcode.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Frontend;

use SimplePostsTicker\Service;
use SimplePostsTicker\Settings\Sanitizer;
use SimplePostsTicker\Settings\Schema;
use SimplePostsTicker\Settings\Settings;
use SimplePostsTicker\Support\Text;

defined( 'ABSPATH' ) || exit;

/**
 * [spt-posts-ticker]: the settings, changed by the attributes.
 */
final class Shortcode implements Service {

	public const TAG = 'spt-posts-ticker';

	/**
	 * Attributes without a setting.
	 */
	private const EXTRA = [
		'category_name'   => '',
		'include'         => '',
		'exclude'         => '',
		'post_info_start' => '',
		'post_info_end'   => '',
		'link_class'      => '',
		'css_class'       => '',
	];

	/**
	 * Whether a ticker is being built now.
	 *
	 * @var bool
	 */
	private static bool $building = false;

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_shortcode( self::TAG, [ $this, 'render' ] );
	}

	/**
	 * Render the shortcode.
	 *
	 * @param array<string, mixed>|string $atts Attributes; an empty string when there are none.
	 */
	public function render( $atts ): string {
		$html = $this->build( is_array( $atts ) ? $atts : [], Settings::all() );

		if ( '' !== $html ) {
			Assets::enqueue();
		}

		return $html;
	}

	/**
	 * Build the ticker from settings and attributes, without loading its files.
	 *
	 * An automatic excerpt runs the content filters. If one of those adds a
	 * ticker, that inner ticker stays empty; it would never end otherwise.
	 *
	 * @param array<string, mixed> $atts     Attributes as typed.
	 * @param array<string, mixed> $settings Clean settings by option key.
	 */
	public function build( array $atts, array $settings ): string {
		if ( self::$building ) {
			return '';
		}

		self::$building = true;

		try {
			$options = $this->options( $atts, $settings );

			return ( new Renderer( $options ) )->render( ( new PostQuery() )->get( $options ) );
		} finally {
			self::$building = false;
		}
	}

	/**
	 * Combine attributes and settings. An attribute that is not valid is ignored.
	 *
	 * @param array<string, mixed> $atts     Attributes as typed.
	 * @param array<string, mixed> $settings Clean settings by option key.
	 * @return array<string, mixed>
	 */
	private function options( array $atts, array $settings ): array {
		$defaults = Settings::to_attributes( $settings );
		$atts     = shortcode_atts( $defaults + self::EXTRA, $atts, self::TAG );
		$options  = [];

		foreach ( Schema::FIELDS as $key => $field ) {
			if ( isset( $field['attribute'] ) ) {
				$name             = $field['attribute'];
				$options[ $name ] = Sanitizer::value( $key, $atts[ $name ], $defaults[ $name ] );
			}
		}

		foreach ( [ 'include', 'exclude' ] as $name ) {
			$options[ $name ] = array_values( array_filter( wp_parse_id_list( $atts[ $name ] ) ) );
		}

		// The saved categories are for posts only; an attribute always counts.
		if ( $atts['category'] === $defaults['category'] && 'post' !== ( $options['post_type'] ?? '' ) ) {
			$options['category'] = [];
		}

		foreach ( [ 'link_class', 'css_class' ] as $name ) {
			$options[ $name ] = array_filter( array_map( 'sanitize_html_class', explode( ' ', (string) $atts[ $name ] ) ) );
		}

		$options['category_name']   = sanitize_text_field( (string) $atts['category_name'] );
		$options['post_info_start'] = Text::phrase( (string) $atts['post_info_start'] );
		$options['post_info_end']   = Text::phrase( (string) $atts['post_info_end'] );

		return $options;
	}
}
