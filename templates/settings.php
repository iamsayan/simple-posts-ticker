<?php
/**
 * Settings screen markup, included by Admin\SettingsPage::render().
 *
 * @package SimplePostsTicker
 *
 * @var array<string, array<string, mixed>>           $tabs    Tabs with settings.
 * @var \SimplePostsTicker\Admin\FieldRenderer        $fields  Field renderer.
 * @var string                                        $group   Settings group.
 * @var string                                        $preview Escaped HTML of the ticker.
 */

use SimplePostsTicker\Admin\AttributeReference;
use SimplePostsTicker\Admin\Tools;
use SimplePostsTicker\Plugin;

defined( 'ABSPATH' ) || exit;

$spt_all_tabs = $tabs + [
	'shortcode' => [
		'label' => __( 'Shortcode', 'simple-posts-ticker' ),
		'icon'  => 'shortcode',
	],
	'tools'     => [
		'label' => __( 'Tools', 'simple-posts-ticker' ),
		'icon'  => 'admin-tools',
	],
];
$spt_action   = admin_url( 'admin-post.php' );
?>
<div class="spt-admin">
	<header class="spt-header">
		<div class="spt-header__bar">
			<div class="spt-brand">
				<span class="spt-brand__icon dashicons dashicons-megaphone" aria-hidden="true"></span>
				<span class="spt-brand__name">Simple Posts Ticker</span>
				<span class="spt-brand__version"><?php echo esc_html( SPT_PLUGIN_VERSION ); ?></span>
			</div>
			<div class="spt-header__links">
				<div class="spt-header__code">
					<code>[spt-posts-ticker]</code>
					<button type="button" class="button-link spt-copy" aria-label="<?php esc_attr_e( 'Copy the shortcode', 'simple-posts-ticker' ); ?>"><?php esc_html_e( 'Copy', 'simple-posts-ticker' ); ?></button>
				</div>
				<a href="<?php echo esc_url( Plugin::docs_url() ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-book" aria-hidden="true"></span><span class="spt-header__text"><?php esc_html_e( 'Documentation', 'simple-posts-ticker' ); ?></span></a>
				<a href="https://wordpress.org/support/plugin/simple-posts-ticker/" target="_blank" rel="noopener"><span class="dashicons dashicons-sos" aria-hidden="true"></span><span class="spt-header__text"><?php esc_html_e( 'Support', 'simple-posts-ticker' ); ?></span></a>
			</div>
		</div>
		<div class="spt-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'simple-posts-ticker' ); ?>">
			<?php foreach ( $spt_all_tabs as $spt_key => $spt_tab ) : ?>
				<a href="#<?php echo esc_attr( $spt_key ); ?>" class="spt-tab" role="tab" id="spt-tab-<?php echo esc_attr( $spt_key ); ?>" aria-controls="spt-panel-<?php echo esc_attr( $spt_key ); ?>" data-tab="<?php echo esc_attr( $spt_key ); ?>"><span class="dashicons dashicons-<?php echo esc_attr( $spt_tab['icon'] ); ?>" aria-hidden="true"></span><?php echo esc_html( $spt_tab['label'] ); ?></a>
			<?php endforeach; ?>
		</div>
	</header>

	<div class="wrap spt-wrap">
		<h1 class="screen-reader-text"><?php esc_html_e( 'Simple Posts Ticker', 'simple-posts-ticker' ); ?></h1>
		<hr class="wp-header-end" />

		<div class="spt-layout">
			<div class="spt-main">
				<form id="spt-form" method="post" action="options.php" novalidate>
					<?php settings_fields( $group ); ?>

					<section class="spt-preview" aria-labelledby="spt-preview-title">
						<div class="spt-preview__header">
							<h2 id="spt-preview-title"><?php esc_html_e( 'Preview', 'simple-posts-ticker' ); ?></h2>
							<p><?php esc_html_e( 'Updates as you change settings. Your theme can change fonts and colors.', 'simple-posts-ticker' ); ?></p>
							<button type="button" class="button-link" id="spt-replay"><?php esc_html_e( 'Replay', 'simple-posts-ticker' ); ?></button>
						</div>
						<div class="spt-preview__stage" id="spt-preview-stage"><?php echo $preview; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Frontend\Renderer. ?></div>
					</section>

					<?php foreach ( $tabs as $spt_key => $spt_tab ) : ?>
						<div class="spt-panel" id="spt-panel-<?php echo esc_attr( $spt_key ); ?>" role="tabpanel" aria-labelledby="spt-tab-<?php echo esc_attr( $spt_key ); ?>">
							<?php foreach ( $spt_tab['sections'] as $spt_section ) : ?>
								<section class="spt-section">
									<div class="spt-section__header">
										<h2><?php echo esc_html( $spt_section['title'] ); ?></h2>
										<?php if ( $spt_section['help'] ) : ?>
											<p><?php echo esc_html( $spt_section['help'] ); ?></p>
										<?php endif; ?>
									</div>
									<div class="spt-section__body">
										<?php
										foreach ( $spt_section['fields'] as $spt_field => $spt_text ) {
											$fields->row( $spt_field, $spt_text );
										}
										?>
									</div>
								</section>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>

					<div class="spt-savebar">
						<p class="spt-savebar__status" role="status"></p>
						<span class="spt-savebar__hint" hidden>
							<?php
							/* translators: %s: keyboard shortcut, Ctrl+S or ⌘S. */
							echo esc_html( sprintf( __( 'Press %s to save', 'simple-posts-ticker' ), 'Ctrl+S' ) );
							?>
						</span>
						<?php submit_button( __( 'Save Changes', 'simple-posts-ticker' ), 'primary', 'spt-save', false ); ?>
					</div>
				</form>

				<div class="spt-panel" id="spt-panel-shortcode" role="tabpanel" aria-labelledby="spt-tab-shortcode">
					<section class="spt-section">
						<div class="spt-section__header">
							<h2><?php esc_html_e( 'Add the ticker to your site', 'simple-posts-ticker' ); ?></h2>
							<p><?php esc_html_e( 'The shortcode uses the settings on this screen. Put it in a Shortcode block, a widget or a page builder.', 'simple-posts-ticker' ); ?></p>
						</div>
						<div class="spt-section__body spt-snippets">
							<div class="spt-snippet">
								<span class="spt-snippet__label"><?php esc_html_e( 'In content and widgets', 'simple-posts-ticker' ); ?></span>
								<code>[spt-posts-ticker]</code>
								<button type="button" class="button spt-copy"><?php esc_html_e( 'Copy', 'simple-posts-ticker' ); ?></button>
							</div>
							<div class="spt-snippet">
								<span class="spt-snippet__label"><?php esc_html_e( 'In a theme file', 'simple-posts-ticker' ); ?></span>
								<code>&lt;?php echo do_shortcode( '[spt-posts-ticker]' ); ?&gt;</code>
								<button type="button" class="button spt-copy"><?php esc_html_e( 'Copy', 'simple-posts-ticker' ); ?></button>
							</div>
							<div class="spt-snippet">
								<span class="spt-snippet__label"><?php esc_html_e( 'With its own settings', 'simple-posts-ticker' ); ?></span>
								<code>[spt-posts-ticker num_posts="3" label_text="News" ticker_direction="left"]</code>
								<button type="button" class="button spt-copy"><?php esc_html_e( 'Copy', 'simple-posts-ticker' ); ?></button>
							</div>
						</div>
					</section>

					<section class="spt-section">
						<div class="spt-section__header">
							<h2><?php esc_html_e( 'Attributes', 'simple-posts-ticker' ); ?></h2>
							<p><?php esc_html_e( 'Each attribute replaces one setting for that ticker only. Leave out the ones you do not need.', 'simple-posts-ticker' ); ?></p>
						</div>
						<div class="spt-section__body spt-attributes">
							<?php foreach ( AttributeReference::groups() as $spt_group => $spt_attributes ) : ?>
								<details>
									<summary><?php echo esc_html( $spt_group ); ?> <span><?php echo esc_html( number_format_i18n( count( $spt_attributes ) ) ); ?></span></summary>
									<dl>
										<?php foreach ( $spt_attributes as $spt_name => $spt_description ) : ?>
											<div>
												<dt><code><?php echo esc_html( $spt_name ); ?></code></dt>
												<dd><?php echo esc_html( $spt_description ); ?></dd>
											</div>
										<?php endforeach; ?>
									</dl>
								</details>
							<?php endforeach; ?>
						</div>
					</section>
				</div>

				<div class="spt-panel" id="spt-panel-tools" role="tabpanel" aria-labelledby="spt-tab-tools">
					<section class="spt-section">
						<div class="spt-section__header">
							<h2><?php esc_html_e( 'Export settings', 'simple-posts-ticker' ); ?></h2>
							<p><?php esc_html_e( 'Download the saved settings as a .json file, as a backup or for another site.', 'simple-posts-ticker' ); ?></p>
						</div>
						<form class="spt-section__body spt-actions" method="post" action="<?php echo esc_url( $spt_action ); ?>">
							<input type="hidden" name="action" value="<?php echo esc_attr( Tools::EXPORT ); ?>" />
							<?php wp_nonce_field( Tools::EXPORT ); ?>
							<button type="submit" class="button"><?php esc_html_e( 'Export Settings', 'simple-posts-ticker' ); ?></button>
						</form>
					</section>

					<section class="spt-section">
						<div class="spt-section__header">
							<h2><?php esc_html_e( 'Import settings', 'simple-posts-ticker' ); ?></h2>
							<p><?php esc_html_e( 'Replace the settings with those of an exported .json file.', 'simple-posts-ticker' ); ?></p>
						</div>
						<form class="spt-section__body spt-actions" method="post" enctype="multipart/form-data" action="<?php echo esc_url( $spt_action ); ?>">
							<input type="hidden" name="action" value="<?php echo esc_attr( Tools::IMPORT ); ?>" />
							<?php wp_nonce_field( Tools::IMPORT ); ?>
							<label class="screen-reader-text" for="spt-import-file"><?php esc_html_e( 'Settings file (.json)', 'simple-posts-ticker' ); ?></label>
							<input type="file" id="spt-import-file" name="import_file" accept=".json,application/json" required />
							<button type="submit" class="button"><?php esc_html_e( 'Import Settings', 'simple-posts-ticker' ); ?></button>
						</form>
					</section>

					<section class="spt-section spt-section--danger">
						<div class="spt-section__header">
							<h2><?php esc_html_e( 'Reset settings', 'simple-posts-ticker' ); ?></h2>
							<p><?php esc_html_e( 'Go back to the default settings. This cannot be undone; export them first if you may need them. Your Tickers are kept.', 'simple-posts-ticker' ); ?></p>
						</div>
						<form class="spt-section__body spt-actions" method="post" action="<?php echo esc_url( $spt_action ); ?>" data-confirm="<?php esc_attr_e( 'Reset all settings to the defaults?', 'simple-posts-ticker' ); ?>">
							<input type="hidden" name="action" value="<?php echo esc_attr( Tools::RESET ); ?>" />
							<?php wp_nonce_field( Tools::RESET ); ?>
							<button type="submit" class="button spt-button-danger"><?php esc_html_e( 'Reset Settings', 'simple-posts-ticker' ); ?></button>
						</form>
					</section>
				</div>
			</div>

			<aside class="spt-sidebar" aria-label="<?php esc_attr_e( 'Help and support', 'simple-posts-ticker' ); ?>">
				<div class="spt-card">
					<h2><?php esc_html_e( 'Documentation', 'simple-posts-ticker' ); ?></h2>
					<p><?php esc_html_e( 'Every feature and setting, explained step by step.', 'simple-posts-ticker' ); ?></p>
					<ul>
						<li><a href="<?php echo esc_url( Plugin::docs_url( 'getting-started/quick-start.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Quick start', 'simple-posts-ticker' ); ?></a></li>
						<li><a href="<?php echo esc_url( Plugin::docs_url( 'settings/reference.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Settings reference', 'simple-posts-ticker' ); ?></a></li>
						<li><a href="<?php echo esc_url( Plugin::docs_url( 'help/faq.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'FAQ', 'simple-posts-ticker' ); ?></a></li>
						<li><a href="<?php echo esc_url( Plugin::docs_url( 'help/troubleshooting.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Troubleshooting', 'simple-posts-ticker' ); ?></a></li>
					</ul>
				</div>
				<div class="spt-card">
					<h2><?php esc_html_e( 'Buy me a coffee!', 'simple-posts-ticker' ); ?></h2>
					<p><?php esc_html_e( 'This plugin is free. If it is useful to you, a donation supports its development. You can donate via PayPal.', 'simple-posts-ticker' ); ?></p>
					<div class="spt-coffee">
						<label for="spt-coffee-amount" class="screen-reader-text"><?php esc_html_e( 'Amount', 'simple-posts-ticker' ); ?></label>
						<select id="spt-coffee-amount">
							<?php foreach ( range( 5, 15 ) as $spt_amount ) : ?>
								<option value="<?php echo esc_attr( $spt_amount . 'usd' ); ?>" <?php selected( 10, $spt_amount ); ?>>$<?php echo esc_html( (string) $spt_amount ); ?></option>
							<?php endforeach; ?>
							<option value=""><?php esc_html_e( 'Custom', 'simple-posts-ticker' ); ?></option>
						</select>
						<a class="button button-primary spt-coffee__button" href="https://www.paypal.me/iamsayan/10usd" data-link="https://www.paypal.me/iamsayan/" target="_blank" rel="noopener"><?php esc_html_e( 'Buy me a coffee!', 'simple-posts-ticker' ); ?></a>
					</div>
				</div>
				<div class="spt-card">
					<h2><?php esc_html_e( 'Spread the word', 'simple-posts-ticker' ); ?></h2>
					<p><?php esc_html_e( 'A review or a share helps others find the plugin.', 'simple-posts-ticker' ); ?></p>
					<div class="spt-share">
						<a class="button" href="https://wordpress.org/support/plugin/simple-posts-ticker/reviews/?filter=5#new-post" target="_blank" rel="noopener"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span><?php esc_html_e( 'Rate 5 stars', 'simple-posts-ticker' ); ?></a>
						<a class="button spt-share__icon" href="https://twitter.com/intent/tweet?text=Check%20out%20Simple%20Posts%20Ticker%2C%20a%20%23WordPress%20plugin%20that%20shows%20your%20latest%20posts%20in%20a%20scrolling%20news%20ticker.&amp;url=https%3A%2F%2Fwordpress.org%2Fplugins%2Fsimple-posts-ticker%2F&amp;via=im_sayaan" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Share on X', 'simple-posts-ticker' ); ?>"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true" focusable="false"><path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg><span class="screen-reader-text"><?php esc_html_e( 'Share on X', 'simple-posts-ticker' ); ?></span></a>
						<a class="button spt-share__icon" href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fwordpress.org%2Fplugins%2Fsimple-posts-ticker%2F" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Share on Facebook', 'simple-posts-ticker' ); ?>"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true" focusable="false"><path fill="currentColor" d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.413c0-3.026 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.971H15.83c-1.49 0-1.955.93-1.955 1.886v2.264h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg><span class="screen-reader-text"><?php esc_html_e( 'Share on Facebook', 'simple-posts-ticker' ); ?></span></a>
					</div>
				</div>
				<div class="spt-card">
					<h2><?php esc_html_e( 'More plugins by the author', 'simple-posts-ticker' ); ?></h2>
					<ul>
						<li><a href="https://wordpress.org/plugins/wp-last-modified-info/" target="_blank" rel="noopener">WP Last Modified Info</a></li>
						<li><a href="https://wordpress.org/plugins/wp-auto-republish/" target="_blank" rel="noopener">RevivePress</a></li>
						<li><a href="https://wordpress.org/plugins/remove-wp-meta-tags/" target="_blank" rel="noopener">Easy Header Footer</a></li>
						<li><a href="https://wordpress.org/plugins/migrate-wp-cron-to-action-scheduler/" target="_blank" rel="noopener">Advanced Cron Scheduler</a></li>
						<li><a href="https://wordpress.org/plugins/change-wp-page-permalinks/" target="_blank" rel="noopener">WP Page Permalink Extension</a></li>
					</ul>
				</div>
				<p class="spt-credits">Developed with <span class="spt-credits__heart">♥</span> by <a href="https://www.sayandatta.co.in" target="_blank" rel="noopener">Sayan Datta</a> · <a href="https://www.sayandatta.co.in/contact/" target="_blank" rel="noopener">Hire Me</a> · <a href="https://github.com/iamsayan/simple-posts-ticker" target="_blank" rel="noopener">GitHub</a> · <a href="https://translate.wordpress.org/projects/wp-plugins/simple-posts-ticker" target="_blank" rel="noopener">Translate</a></p>
			</aside>
		</div>
	</div>
</div>
