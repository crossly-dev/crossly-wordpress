<?php
/**
 * Plugin Name:       Crossly
 * Plugin URI:        https://github.com/crossly-dev/crossly-wordpress
 * Description:       Show your Crossly listings on your WordPress site and let visitors buy them. A block (works in block widget areas too) and two shortcodes.
 * Version:           0.2.2
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Crossly
 * Author URI:        https://crossly.net
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       crossly
 *
 * Copyright (C) 2026 Crossly
 *
 * This program is free software; you can redistribute it and/or modify it
 * under the terms of the GNU General Public License as published by the Free
 * Software Foundation; either version 2 of the License, or (at your option)
 * any later version.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT
 * ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or
 * FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
 * more details.
 *
 * WHAT THIS PLUGIN IS
 *
 * A thin wrapper around the Crossly embed: it enqueues one script and emits a
 * custom element. That is the whole plugin, on purpose.
 *
 * The temptation is to render the catalog in PHP: fetch listings server-side,
 * build the markup, cache it in a transient. That would mean re-implementing
 * the grid, the styling hooks, the error states and the checkout handoff in a
 * second language, and then maintaining two of everything that drifts apart
 * the first time either changes. The embed already does all of it and is
 * tested; this plugin's job is to let somebody who has never seen a script
 * tag use it from the block editor.
 *
 * WHY THE KEY IS NOT TREATED AS A SECRET
 *
 * `crossly_pk_...` is a PUBLISHABLE key. It is designed to sit in page source
 * and can only read the seller's own active listings and start a checkout.
 * So it is stored in a normal option and printed into the page: no
 * obfuscation theatre that would imply a protection that does not exist.
 *
 * @package Crossly
 */

defined( 'ABSPATH' ) || exit; // Loaded directly. Nothing here should run outside WordPress.

define( 'CROSSLY_VERSION', '0.2.2' );
define( 'CROSSLY_EMBED_SRC', 'https://crossly.net/embed.js' );
define( 'CROSSLY_OPTION_KEY', 'crossly_publishable_key' );
define( 'CROSSLY_KEY_PREFIX', 'crossly_pk_' );

/**
 * Register the embed script.
 *
 * Registered rather than enqueued, and enqueued only where a shortcode or
 * block actually rendered. A site with one Crossly page should not ship the
 * script on every other page: that is somebody else's Core Web Vitals.
 *
 * The one exception is the block editor, where the script is enqueued (once a
 * key is saved) so the block preview shows the real catalog.
 */
function crossly_register_assets(): void {
	wp_register_script(
		'crossly-embed',
		CROSSLY_EMBED_SRC,
		array(),
		CROSSLY_VERSION,
		array(
			'strategy'  => 'async',
			'in_footer' => true,
		)
	);

	if ( is_admin() && '' !== crossly_get_key() ) {
		wp_enqueue_script( 'crossly-embed' );
	}
}
add_action( 'wp_enqueue_scripts', 'crossly_register_assets' );
add_action( 'enqueue_block_assets', 'crossly_register_assets' );

/**
 * The seller's publishable key, or '' if they have not saved one yet.
 */
function crossly_get_key(): string {
	return (string) get_option( CROSSLY_OPTION_KEY, '' );
}

/**
 * The key one shortcode should use.
 *
 * A per-shortcode key wins, so one site can show two shops. It is honoured
 * only when it is shaped like a publishable key: the settings screen refuses
 * a Personal Access Token, and a shortcode attribute must not be a way around
 * that refusal.
 *
 * @param mixed $override The shortcode's `key` attribute.
 */
function crossly_resolve_key( $override ): string {
	$override = sanitize_text_field( (string) $override );

	if ( 0 === strpos( $override, CROSSLY_KEY_PREFIX ) ) {
		return $override;
	}

	return crossly_get_key();
}

/**
 * A whole number above zero as a string, or '' for anything else.
 *
 * @param mixed $value A `limit` or `quantity` attribute.
 */
function crossly_sanitize_count( $value ): string {
	$count = absint( $value );

	return $count > 0 ? (string) $count : '';
}

/**
 * A message only somebody who can fix the problem will see.
 *
 * A visitor gets nothing rather than a broken-looking box or an explanation
 * they cannot act on.
 *
 * @param string $message Already translated, not yet escaped.
 */
function crossly_admin_notice( string $message ): string {
	if ( ! current_user_can( 'manage_options' ) ) {
		return '';
	}

	return '<p class="crossly-notice">' . esc_html( $message ) . '</p>';
}

/**
 * Render a custom element with escaped attributes.
 *
 * Shared by the shortcodes and the block so they cannot drift. Every value
 * goes through esc_attr: shortcode attributes are author-supplied and land in
 * HTML, and "it's only the site owner" is how stored XSS gets in on a
 * multi-author site.
 *
 * @param string $tag   The custom element name.
 * @param array  $attrs Attribute name => value. Empty values are left out.
 */
function crossly_render_element( string $tag, array $attrs ): string {
	if ( empty( $attrs['pk'] ) ) {
		return crossly_admin_notice(
			__( 'Crossly: add your publishable key in Settings → Crossly.', 'crossly' )
		);
	}

	wp_enqueue_script( 'crossly-embed' );

	$html = '<' . esc_attr( $tag );
	foreach ( $attrs as $name => $value ) {
		if ( null === $value || '' === $value ) {
			continue;
		}
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( (string) $value ) . '"';
	}
	$html .= '></' . esc_attr( $tag ) . '>';

	return $html;
}

/**
 * The catalog element, shared by the catalog shortcode and the block.
 *
 * @param string $key   Publishable key.
 * @param mixed  $limit How many listings to show.
 * @param mixed  $query Search text to filter the listings by.
 */
function crossly_render_catalog( string $key, $limit, $query ): string {
	return crossly_render_element(
		'crossly-catalog',
		array(
			'pk'    => $key,
			'limit' => crossly_sanitize_count( $limit ),
			'q'     => sanitize_text_field( (string) $query ),
		)
	);
}

/**
 * Shortcode: [crossly_catalog limit="12" q="jacket"].
 *
 * @param array|string $atts Shortcode attributes.
 */
function crossly_catalog_shortcode( $atts ): string {
	$atts = shortcode_atts(
		array(
			'limit' => '',
			'q'     => '',
			'key'   => '',
		),
		$atts,
		'crossly_catalog'
	);

	return crossly_render_catalog( crossly_resolve_key( $atts['key'] ), $atts['limit'], $atts['q'] );
}
add_shortcode( 'crossly_catalog', 'crossly_catalog_shortcode' );

/**
 * Shortcode: [crossly_buy listing="LISTING_ID" label="Buy this"].
 *
 * @param array|string $atts Shortcode attributes.
 */
function crossly_buy_shortcode( $atts ): string {
	$atts = shortcode_atts(
		array(
			'listing'  => '',
			'label'    => '',
			'quantity' => '',
			'key'      => '',
		),
		$atts,
		'crossly_buy'
	);

	$listing = sanitize_text_field( (string) $atts['listing'] );

	if ( '' === $listing ) {
		return crossly_admin_notice(
			__( 'Crossly: [crossly_buy] needs a listing="…" id.', 'crossly' )
		);
	}

	return crossly_render_element(
		'crossly-buy-button',
		array(
			'pk'       => crossly_resolve_key( $atts['key'] ),
			'listing'  => $listing,
			'label'    => sanitize_text_field( (string) $atts['label'] ),
			'quantity' => crossly_sanitize_count( $atts['quantity'] ),
		)
	);
}
add_shortcode( 'crossly_buy', 'crossly_buy_shortcode' );

/**
 * Render the Crossly Catalog block.
 *
 * Goes through the same renderer as the shortcode, then adds the block
 * wrapper so the alignment and spacing the editor offers reach the page.
 *
 * @param array $attributes Block attributes, as declared in block/block.json.
 */
function crossly_render_block( $attributes ): string {
	$inner = crossly_render_catalog(
		crossly_get_key(),
		$attributes['limit'] ?? '',
		$attributes['query'] ?? ''
	);

	if ( '' === $inner ) {
		return '';
	}

	return '<div ' . get_block_wrapper_attributes() . '>' . $inner . '</div>';
}

/**
 * The Gutenberg block.
 *
 * Rendered on the server by `crossly_render_block`. The editor side is one
 * small hand-written script (block/editor.js, named by block.json) with no
 * build step: it offers the two settings and previews the server's output, so
 * there is still only one copy of the rendering logic.
 */
function crossly_register_block(): void {
	register_block_type(
		__DIR__ . '/block',
		array( 'render_callback' => 'crossly_render_block' )
	);
}
add_action( 'init', 'crossly_register_block' );

/**
 * Add the settings screen under Settings.
 */
function crossly_settings_menu(): void {
	add_options_page(
		__( 'Crossly', 'crossly' ),
		__( 'Crossly', 'crossly' ),
		'manage_options',
		'crossly',
		'crossly_settings_page'
	);
}
add_action( 'admin_menu', 'crossly_settings_menu' );

/**
 * Register the one option this plugin stores.
 */
function crossly_register_settings(): void {
	register_setting(
		'crossly',
		CROSSLY_OPTION_KEY,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'crossly_sanitize_key',
			'default'           => '',
		)
	);
}
add_action( 'admin_init', 'crossly_register_settings' );

/**
 * Reject anything that is not shaped like a publishable key.
 *
 * Specifically catches a seller pasting a Personal Access Token, which is the
 * mistake that actually matters: a PAT is a full-access credential and this
 * plugin prints its option into a public page. Refusing it here is the last
 * place we can stop that before it is on the internet.
 *
 * @param mixed $value The submitted key.
 */
function crossly_sanitize_key( $value ): string {
	$value = sanitize_text_field( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	if ( 0 === strpos( $value, 'crossly_pat_' ) || 0 === strpos( $value, 'crossly_oat_' ) ) {
		add_settings_error(
			CROSSLY_OPTION_KEY,
			'crossly_secret_key',
			__( 'That is a Personal Access Token, not a publishable key. It grants full access to your account and this plugin prints the key into your public pages, so it has not been saved. Mint a publishable key in Crossly under Settings → Embeds; it starts with crossly_pk_.', 'crossly' ),
			'error'
		);
		return crossly_get_key();
	}

	if ( 0 !== strpos( $value, CROSSLY_KEY_PREFIX ) ) {
		add_settings_error(
			CROSSLY_OPTION_KEY,
			'crossly_bad_key',
			__( 'A Crossly publishable key starts with crossly_pk_.', 'crossly' ),
			'error'
		);
		return crossly_get_key();
	}

	return $value;
}

/**
 * The settings screen.
 *
 * The form posts to options.php, so `settings_fields()` supplies the nonce
 * and WordPress checks it together with the `manage_options` capability.
 * Screens under Settings print their own settings errors, so none are printed
 * here.
 */
function crossly_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Crossly', 'crossly' ); ?></h1>

		<form action="options.php" method="post">
			<?php settings_fields( 'crossly' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="crossly_key"><?php esc_html_e( 'Publishable key', 'crossly' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="crossly_key"
							name="<?php echo esc_attr( CROSSLY_OPTION_KEY ); ?>"
							value="<?php echo esc_attr( crossly_get_key() ); ?>"
							class="regular-text code"
							placeholder="crossly_pk_live_…"
							autocomplete="off"
						>
						<p class="description">
							<?php esc_html_e( 'From Crossly → Settings → Embeds. This key is safe to publish: it can read your active listings and start a checkout, and nothing else.', 'crossly' ); ?>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<h2><?php esc_html_e( 'Using it', 'crossly' ); ?></h2>
		<p><?php esc_html_e( 'Add the Crossly Catalog block to a page, a post or a block widget area, or paste a shortcode:', 'crossly' ); ?></p>
		<p><code>[crossly_catalog]</code></p>
		<p><code>[crossly_catalog limit="24" q="denim"]</code></p>
		<p><code>[crossly_buy listing="LISTING_ID" label="Buy now"]</code></p>
		<p>
			<?php esc_html_e( 'Checkout happens on Crossly. Card details are never entered on this site, so installing this plugin does not put your site in PCI scope.', 'crossly' ); ?>
		</p>
		<p>
			<?php esc_html_e( 'Pages that show a catalog or a buy button load a script from crossly.net in the visitor’s browser. The plugin’s readme lists what is sent.', 'crossly' ); ?>
			<a href="<?php echo esc_url( 'https://crossly.net/terms' ); ?>"><?php esc_html_e( 'Terms', 'crossly' ); ?></a>
			·
			<a href="<?php echo esc_url( 'https://crossly.net/privacy' ); ?>"><?php esc_html_e( 'Privacy', 'crossly' ); ?></a>
		</p>
	</div>
	<?php
}
