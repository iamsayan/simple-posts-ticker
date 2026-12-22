<?php
/**
 * Link of a ticker message.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Content;

use SimplePostsTicker\Service;
use WP_Post;

defined( 'ABSPATH' ) || exit;

/**
 * The "Custom URL" box on the ticker edit screen.
 */
final class LinkMetaBox implements Service {

	public const META_KEY = '_spt_ticker_custom_link';

	private const NONCE_ACTION = 'spt_save_ticker_link';
	private const NONCE_NAME   = 'spt_ticker_link_nonce';
	private const FIELD        = 'spt_ticker_custom_link';

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'add_meta_boxes_' . TickerPostType::NAME, [ $this, 'add' ] );
		add_action( 'save_post_' . TickerPostType::NAME, [ $this, 'save' ] );
	}

	/**
	 * Add the box.
	 */
	public function add(): void {
		add_meta_box( 'spt-ticker-link', __( 'Custom URL', 'simple-posts-ticker' ), [ $this, 'render' ], TickerPostType::NAME, 'normal', 'high' );
	}

	/**
	 * Print the box.
	 *
	 * @param WP_Post $post Ticker.
	 */
	public function render( WP_Post $post ): void {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME );
		?>
		<p>
			<label class="screen-reader-text" for="spt-ticker-link-field"><?php esc_html_e( 'Custom URL', 'simple-posts-ticker' ); ?></label>
			<input type="url" class="widefat" id="spt-ticker-link-field" name="<?php echo esc_attr( self::FIELD ); ?>" value="<?php echo esc_url( (string) get_post_meta( $post->ID, self::META_KEY, true ) ); ?>" placeholder="https://" />
		</p>
		<p class="description"><?php esc_html_e( 'Where the message links to. Leave empty for a message without a link.', 'simple-posts-ticker' ); ?></p>
		<?php
	}

	/**
	 * Save the link.
	 *
	 * @param int $post_id Ticker ID.
	 * @phpstan-param int<1, max> $post_id
	 */
	public function save( int $post_id ): void {
		$nonce = isset( $_POST[ self::NONCE_NAME ] ) ? sanitize_key( $_POST[ self::NONCE_NAME ] ) : '';

		if ( ! wp_verify_nonce( $nonce, self::NONCE_ACTION ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}

		$link = isset( $_POST[ self::FIELD ] ) ? esc_url_raw( wp_unslash( $_POST[ self::FIELD ] ) ) : '';

		if ( '' === $link ) {
			delete_post_meta( $post_id, self::META_KEY );
		} else {
			update_post_meta( $post_id, self::META_KEY, wp_slash( $link ) );
		}
	}
}
