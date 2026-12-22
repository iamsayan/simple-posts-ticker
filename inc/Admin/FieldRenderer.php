<?php
/**
 * Form fields of the settings screen.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Admin;

use SimplePostsTicker\Settings\Schema;
use SimplePostsTicker\Settings\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Prints one settings row: label, control and help text.
 */
final class FieldRenderer {

	/**
	 * Settings by option key.
	 *
	 * @var array<string, mixed>
	 */
	private array $settings;

	/**
	 * Create a renderer.
	 *
	 * @param array<string, mixed> $settings Clean settings by option key.
	 */
	public function __construct( array $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Print a row.
	 *
	 * @param string               $key  Setting key.
	 * @param array<string, mixed> $text Texts from Layout.
	 */
	public function row( string $key, array $text ): void {
		$id    = $this->id( $key );
		$type  = Schema::FIELDS[ $key ]['type'];
		$group = 'terms' === $type;
		?>
		<div class="spt-field spt-field--<?php echo esc_attr( $type ); ?>"<?php $this->condition( $text ); ?>>
			<div class="spt-field__label">
				<?php if ( $group ) : ?>
					<span id="<?php echo esc_attr( $id ); ?>-label"><?php echo esc_html( $text['label'] ); ?></span>
				<?php else : ?>
					<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $text['label'] ); ?></label>
				<?php endif; ?>
			</div>
			<div class="spt-field__control">
				<?php $this->control( $key, $text ); ?>
				<?php if ( ! empty( $text['help'] ) ) : ?>
					<p class="spt-field__help" id="<?php echo esc_attr( $id ); ?>-help"><?php echo esc_html( $text['help'] ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Print the attribute that admin.js uses to show and hide the row.
	 *
	 * @param array<string, mixed> $text Texts from Layout.
	 */
	private function condition( array $text ): void {
		if ( isset( $text['show_if'] ) ) {
			printf(
				' data-show-if="%1$s" data-show-values="%2$s"',
				esc_attr( $this->id( $text['show_if'][0] ) ),
				esc_attr( implode( ',', $text['show_if'][1] ) )
			);
		}
	}

	/**
	 * Print the control.
	 *
	 * @param string               $key  Setting key.
	 * @param array<string, mixed> $text Texts from Layout.
	 */
	private function control( string $key, array $text ): void {
		$field = Schema::FIELDS[ $key ];

		switch ( $field['type'] ) {
			case 'choice':
			case 'post_types':
				$this->select( $key, $text );
				break;
			case 'switch':
				$this->toggle( $key, $field, $text );
				break;
			case 'terms':
				$this->categories( $key );
				break;
			case 'css':
				printf(
					'<textarea %1$s rows="10" class="large-text code" spellcheck="false" placeholder="%2$s">%3$s</textarea>',
					$this->attributes( $key, $text ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in attributes().
					esc_attr( $text['placeholder'] ?? '' ),
					esc_textarea( $this->settings[ $key ] )
				);
				break;
			default:
				$this->input( $key, $field, $text );
		}
	}

	/**
	 * Print a text, number or color input.
	 *
	 * @param string               $key   Setting key.
	 * @param array<string, mixed> $field Field from the schema.
	 * @param array<string, mixed> $text  Texts from Layout.
	 */
	private function input( string $key, array $field, array $text ): void {
		$placeholder = $text['placeholder'] ?? ( 'size' === $field['type'] ? $field['default'] : '' );

		printf(
			'<input %1$s type="%2$s" class="%3$s" value="%4$s"%5$s%6$s%7$s />',
			$this->attributes( $key, $text ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in attributes().
			'integer' === $field['type'] ? 'number' : 'text',
			'color' === $field['type'] ? 'spt-color' : 'spt-input',
			esc_attr( (string) $this->settings[ $key ] ),
			'' !== $placeholder ? ' placeholder="' . esc_attr( $placeholder ) . '"' : '',
			isset( $field['min'] ) ? ' min="' . (int) $field['min'] . '"' : '',
			isset( $field['max'] ) ? ' max="' . (int) $field['max'] . '"' : ''
		);

		if ( isset( $text['unit'] ) ) {
			echo ' <span class="spt-field__unit">' . esc_html( $text['unit'] ) . '</span>';
		}
	}

	/**
	 * Print a select.
	 *
	 * @param string               $key  Setting key.
	 * @param array<string, mixed> $text Texts from Layout.
	 */
	private function select( string $key, array $text ): void {
		$value   = (string) $this->settings[ $key ];
		$choices = $text['choices'];

		// Keep a value set by an import, or of a post type whose plugin is off.
		if ( ! isset( $choices[ $value ] ) ) {
			$choices[ $value ] = $value;
		}

		echo '<select class="spt-input" ' . $this->attributes( $key, $text ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in attributes().
		foreach ( $choices as $choice => $label ) {
			printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( (string) $choice ), selected( $value, (string) $choice, false ), esc_html( $label ) );
		}
		echo '</select>';
	}

	/**
	 * Print an on/off switch. The hidden input sends the "off" value.
	 *
	 * @param string               $key   Setting key.
	 * @param array<string, mixed> $field Field from the schema.
	 * @param array<string, mixed> $text  Texts from Layout.
	 */
	private function toggle( string $key, array $field, array $text ): void {
		[ $on, $off ] = $field['choices'];

		printf(
			'<input type="hidden" name="%1$s" value="%2$s" /><span class="spt-toggle"><input %3$s type="checkbox" role="switch" value="%4$s"%5$s /><span class="spt-toggle__track" aria-hidden="true"></span></span>',
			esc_attr( $this->name( $key ) ),
			esc_attr( $off ),
			$this->attributes( $key, $text ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in attributes().
			esc_attr( $on ),
			checked( $this->settings[ $key ], $on, false )
		);
	}

	/**
	 * Print the category checklist.
	 *
	 * @param string $key Setting key.
	 */
	private function categories( string $key ): void {
		$categories = get_terms(
			[
				'taxonomy'   => 'category',
				'hide_empty' => false,
				'orderby'    => 'name',
			]
		);
		$id         = $this->id( $key );

		echo '<div class="spt-checklist" role="group" aria-labelledby="' . esc_attr( $id ) . '-label" aria-describedby="' . esc_attr( $id ) . '-help">';
		foreach ( is_array( $categories ) ? $categories : [] as $category ) {
			printf(
				'<label><input type="checkbox" name="%1$s[]" value="%2$d"%3$s /> %4$s <span class="spt-checklist__count">%5$s</span></label>',
				esc_attr( $this->name( $key ) ),
				(int) $category->term_id,
				checked( in_array( $category->term_id, $this->settings[ $key ], true ), true, false ),
				esc_html( $category->name ),
				esc_html( number_format_i18n( $category->count ) )
			);
		}
		echo '</div>';
	}

	/**
	 * Escaped id, name and aria-describedby attributes.
	 *
	 * @param string               $key  Setting key.
	 * @param array<string, mixed> $text Texts from Layout.
	 */
	private function attributes( string $key, array $text ): string {
		$id = $this->id( $key );

		return sprintf(
			'id="%1$s" name="%2$s"%3$s',
			esc_attr( $id ),
			esc_attr( $this->name( $key ) ),
			empty( $text['help'] ) ? '' : ' aria-describedby="' . esc_attr( $id ) . '-help"'
		);
	}

	/**
	 * Element ID of a setting.
	 *
	 * @param string $key Setting key.
	 */
	private function id( string $key ): string {
		return str_replace( '_', '-', $key );
	}

	/**
	 * Form name of a setting.
	 *
	 * @param string $key Setting key.
	 */
	private function name( string $key ): string {
		return Settings::OPTION . '[' . $key . ']';
	}
}
