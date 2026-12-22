<?php
/**
 * Ticker markup.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Frontend;

use SimplePostsTicker\Content\LinkMetaBox;
use SimplePostsTicker\Content\TickerPostType;
use SimplePostsTicker\Support\Css;
use SimplePostsTicker\Support\Text;
use WP_Post;

defined( 'ABSPATH' ) || exit;

/**
 * Turns posts into the ticker's HTML. Class names and data attributes are
 * public: sites style them with custom CSS.
 */
final class Renderer {

	/**
	 * HTML that may stay in a post title.
	 */
	private const TITLE_TAGS = [
		'b'      => [],
		'strong' => [],
		'i'      => [],
		'em'     => [],
		'sub'    => [],
		'sup'    => [],
		'mark'   => [],
		'code'   => [],
		'span'   => [ 'class' => true ],
	];

	/**
	 * Clean shortcode options.
	 *
	 * @var array<string, mixed>
	 */
	private array $options;

	/**
	 * Create a renderer.
	 *
	 * @param array<string, mixed> $options Clean shortcode options.
	 */
	public function __construct( array $options ) {
		$this->options = $options;
	}

	/**
	 * Get the HTML.
	 *
	 * @param WP_Post[] $posts Posts to show.
	 * @return string Empty when there is nothing to show.
	 */
	public function render( array $posts ): string {
		if ( ! $posts && 'none' === $this->options['no_content'] ) {
			return '';
		}

		$classes = [ 'spt-container', 'spt-border', 'spt-label-' . $this->options['label_position'] ];
		$label   = '' !== $this->options['label_text'] ? $this->options['label_text'] : __( 'Latest Posts', 'simple-posts-ticker' );

		if ( is_rtl() ) {
			$classes[] = 'spt-rtl';
		}

		return sprintf(
			'<div class="%1$s" role="group" aria-label="%2$s" style="%3$s">%4$s<div class="%5$s"%6$s><div class="spt-track"><div class="spt-group">%7$s</div></div></div></div>',
			esc_attr( implode( ' ', $classes ) ),
			esc_attr( $label ),
			esc_attr( $this->style() ),
			'yes' === $this->options['show_label'] ? '<div class="spt-label">' . esc_html( $label ) . '</div>' : '',
			esc_attr( implode( ' ', array_unique( array_merge( [ 'spt-marquee' ], $this->options['css_class'] ) ) ) ),
			$this->data_attributes(),
			$posts ? $this->items( $posts ) : $this->empty_item()
		);
	}

	/**
	 * CSS variables with the chosen look; ticker.css uses them.
	 */
	private function style(): string {
		$options = $this->options;
		$border  = '';

		if ( 'none' !== $options['ticker_border'] ) {
			$color  = $options['ticker_border_colour'] ? $options['ticker_border_colour'] : $options['label_bg_colour'];
			$color  = 'inherit' === strtolower( $color ) ? '' : $color;
			$border = trim( "{$options['ticker_border_width']} {$options['ticker_border']} {$color}" );
		}

		return Css::variables(
			[
				'border'        => $border,
				'radius'        => $options['ticker_border_radius'],
				'label-size'    => $options['label_text_size'],
				'label-margin'  => $options['label_margin'],
				'label-padding' => $options['label_padding'],
				'label-color'   => $options['label_colour'],
				'label-bg'      => $options['label_bg_colour'],
				'size'          => $options['content_size'],
				'margin'        => $options['content_margin'],
				'padding'       => $options['content_padding'],
				'color'         => $options['content_colour'],
				'link-color'    => $options['content_colour'] ? $options['content_colour'] : '#333333',
				'bg'            => $options['content_bg_colour'],
				'item-padding'  => $options['content_link_padding'],
				'info-color'    => $options['post_info_colour'],
			]
		);
	}

	/**
	 * Data attributes that ticker.js reads.
	 */
	private function data_attributes(): string {
		$data = [
			'direction'        => $this->options['ticker_direction'],
			'duplicated'       => $this->options['ticker_cflow'],
			'loop'             => $this->options['ticker_loop'],
			'duration'         => $this->options['ticker_duration'],
			'speed'            => $this->options['ticker_speed'],
			'pauseonhover'     => $this->options['ticker_pause'],
			'delaybeforestart' => $this->options['ticker_delay'],
			'startvisible'     => $this->options['ticker_visible'],
		];
		$html = '';

		foreach ( $data as $name => $value ) {
			$html .= sprintf( ' data-%s="%s"', $name, esc_attr( (string) $value ) );
		}

		return $html;
	}

	/**
	 * The message shown when no posts match.
	 */
	private function empty_item(): string {
		$text = '' !== $this->options['no_content_text'] ? $this->options['no_content_text'] : __( 'There are no matching posts to show', 'simple-posts-ticker' );

		return '<span class="spt-item">' . esc_html( $text ) . '</span>';
	}

	/**
	 * All items. Each post is made the current one, so that title and excerpt
	 * filters of themes and plugins see the right post.
	 *
	 * @param WP_Post[] $posts Posts.
	 */
	private function items( array $posts ): string {
		$previous = $GLOBALS['post'] ?? null;
		$html     = '';

		try {
			foreach ( $posts as $post ) {
				$this->set_current_post( $post );
				$html .= $this->item( $post );
			}
		} finally {
			$this->set_current_post( $previous );
		}

		return $html;
	}

	/**
	 * Set the global post.
	 *
	 * @param mixed $post Post, or whatever was there before the ticker.
	 */
	private function set_current_post( $post ): void {
		$GLOBALS['post'] = $post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Restored after the loop.

		if ( $post instanceof WP_Post ) {
			setup_postdata( $post );
		}
	}

	/**
	 * One item.
	 *
	 * @param WP_Post $post Post.
	 */
	private function item( WP_Post $post ): string {
		$content = $this->title( $post );
		$info    = $this->info( $post );

		if ( '' !== $info ) {
			$separator = '<span class="spt-separator">' . esc_html( $this->options['post_info_sep'] ) . '</span>';
			$info      = '<span class="spt-postinfo">' . esc_html( $this->options['post_info_start'] . $info . $this->options['post_info_end'] ) . '</span>';
			$content   = 'left' === $this->options['post_info_position'] ? $info . $separator . $content : $content . $separator . $info;
		}

		$link = 'yes' === $this->options['hyperlink'] ? $this->link( $post ) : '';

		if ( '' !== $link ) {
			$content = $this->open_link( $link ) . $content . '</a>';
		}

		return '<span class="spt-item">' . $content . '</span>';
	}

	/**
	 * The opening link tag.
	 *
	 * @param string $url Escaped URL.
	 */
	private function open_link( string $url ): string {
		$rel   = 'yes' === $this->options['no_follow'] ? [ 'nofollow' ] : [];
		$blank = '_blank' === $this->options['target'];

		if ( $blank ) {
			$rel[] = 'noopener';
		}

		return sprintf(
			'<a class="%1$s" href="%2$s"%3$s%4$s>',
			esc_attr( implode( ' ', array_merge( [ 'spt-link' ], $this->options['link_class'] ) ) ),
			$url,
			$blank ? ' target="_blank"' : '',
			$rel ? ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"' : ''
		);
	}

	/**
	 * Escaped URL of an item, or an empty string when it has none.
	 *
	 * @param WP_Post $post Post.
	 */
	private function link( WP_Post $post ): string {
		if ( TickerPostType::NAME === $post->post_type ) {
			$url = (string) get_post_meta( $post->ID, LinkMetaBox::META_KEY, true );
		} else {
			$url = is_post_type_viewable( $post->post_type ) ? (string) get_permalink( $post ) : '';
		}

		if ( '' === $url ) {
			return '';
		}

		/**
		 * Filters the link of a ticker item.
		 *
		 * @since 2.0.0 The `$post` parameter was added.
		 *
		 * @param string  $url  URL.
		 * @param WP_Post $post Post.
		 */
		return esc_url( (string) apply_filters( 'spt_post_custom_redir_link', $url, $post ) );
	}

	/**
	 * Safe HTML of the title.
	 *
	 * @param WP_Post $post Post.
	 */
	private function title( WP_Post $post ): string {
		$title = get_the_title( $post );
		$plain = Text::plain( $title );

		/**
		 * Filters the most characters shown of a title.
		 *
		 * @param int $length Characters. Default 120.
		 */
		$short = Text::shorten( $plain, (int) apply_filters( 'spt_post_title_length', 120 ) );
		$html  = $short === $plain ? wp_kses( $title, self::TITLE_TAGS ) : esc_html( $short );

		/**
		 * Filters HTML put before each title.
		 *
		 * @param string $prefix HTML. Default empty.
		 */
		$prefix = (string) apply_filters( 'spt_post_title_prefix', '' );

		/**
		 * Filters HTML put after each title.
		 *
		 * @param string $postfix HTML. Default empty.
		 */
		$postfix = (string) apply_filters( 'spt_post_title_postfix', '' );

		return $prefix . '<span class="spt-title">' . $html . '</span>' . $postfix;
	}

	/**
	 * Plain text of the chosen post info.
	 *
	 * @param WP_Post $post Post.
	 */
	private function info( WP_Post $post ): string {
		switch ( $this->options['post_info'] ) {
			case 'pub_date':
				return Text::plain( (string) get_the_date( '', $post ) );
			case 'mod_date':
				return Text::plain( (string) get_the_modified_date( '', $post ) );
			case 'pub_author':
				return Text::plain( (string) get_the_author() );
			case 'mod_author':
				return Text::plain( (string) get_the_modified_author() );
			case 'excerpt':
				return $this->excerpt( $post );
			default:
				return '';
		}
	}

	/**
	 * Shortened plain excerpt. Empty for posts with a password.
	 *
	 * @param WP_Post $post Post.
	 */
	private function excerpt( WP_Post $post ): string {
		if ( '' !== $post->post_password ) {
			return '';
		}

		/**
		 * Filters the most characters shown of an excerpt.
		 *
		 * @param int $length Characters. Default 250.
		 */
		return Text::shorten( Text::plain( get_the_excerpt( $post ) ), (int) apply_filters( 'spt_post_excerpt_length', 250 ) );
	}
}
