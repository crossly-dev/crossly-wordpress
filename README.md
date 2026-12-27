<p align="center">
  <a href="https://crossly.net"><img src="https://crossly.net/logo.png" alt="Crossly" height="64"></a>
</p>
<h1 align="center">Crossly for WordPress</h1>
<p align="center">Show your Crossly listings on your WordPress site and let visitors buy them: a block and two shortcodes.</p>
<p align="center">
  <a href="https://crossly.net"><img src="https://raw.githubusercontent.com/crossly-dev/.github/main/badges/official-integration.svg" alt="Official Crossly integration" height="28"></a><br>
  <a href="https://github.com/crossly-dev/crossly-wordpress/releases/latest"><img src="https://img.shields.io/github/v/release/crossly-dev/crossly-wordpress" alt="Latest release"></a>
  <a href="https://github.com/crossly-dev/crossly-wordpress/actions/workflows/ci.yml"><img src="https://github.com/crossly-dev/crossly-wordpress/actions/workflows/ci.yml/badge.svg" alt="CI"></a>
  <a href="https://github.com/crossly-dev/crossly-wordpress/blob/main/LICENSE"><img src="https://img.shields.io/github/license/crossly-dev/crossly-wordpress" alt="License"></a>
</p>
<p align="center">
  <a href="https://crossly.net/docs">Docs</a> ·
  <a href="https://crossly.net/docs/ref-embeds">Guide</a> ·
  <a href="https://crossly.net/register">Free account</a> ·
  <a href="https://github.com/crossly-dev">All Crossly repos</a>
</p>

## Quick start

1. Download [`crossly.zip`](https://github.com/crossly-dev/crossly-wordpress/releases/latest/download/crossly.zip) from the latest release. In WordPress go to **Plugins → Add New → Upload Plugin** and activate it.
2. In Crossly, go to **Settings → Embeds** and mint a publishable key (`crossly_pk_live_…`).
3. In WordPress, go to **Settings → Crossly** and paste it.
4. Add the **Crossly Catalog** block to any page, post or block widget area, or paste a shortcode:

```text
[crossly_catalog limit="24" q="denim"]
[crossly_buy listing="LISTING_ID" label="Buy now"]
```

You need a free [Crossly account](https://crossly.net/register). WordPress 6.3 or later and PHP 7.4 or later.

## What it does

Crossly lists your inventory across eBay, Poshmark, Mercari, Depop, Etsy and more. This plugin puts the same live inventory on your own site.

- **Crossly Catalog block**: pick how many listings to show and an optional search text. It works anywhere blocks do, including block-based widget areas such as a sidebar or footer.
- **`[crossly_catalog]`**: a grid of your listings. Attributes: `limit`, `q`, and `key` for a different shop.
- **`[crossly_buy]`**: a buy button for one listing. Attributes: `listing`, `label`, `quantity`, `key`.

Checkout happens on Crossly. Card details are never entered on your site, so installing the plugin does not put your site in PCI scope.

## Authentication

The plugin uses a **publishable key** (`crossly_pk_…`). It is designed to be public: it can read your own active listings and start a checkout, and nothing else. It cannot read orders, buyer addresses, costs or margins.

A Personal Access Token is refused, because it grants full access to your account and this plugin prints its key into public pages. A `key` on a shortcode is used only when it starts with `crossly_pk_`.

## Privacy and data

The plugin sets no cookies, makes no requests from your server, and stores one option (your publishable key), which is removed when you delete the plugin. The full list of what visitors' browsers send to Crossly is in the "External services" section of [`readme.txt`](readme.txt).

## For developers

`readme.txt` is the WordPress.org plugin readme and is kept in the format that directory requires; this file is the GitHub README. CI runs a PHP syntax check on 7.4 and 8.3, the WordPress Coding Standards (`phpcs.xml.dist`) and Plugin Check. Pushing a tag `vX.Y.Z` that matches the plugin header and `Stable tag` builds `crossly.zip` and attaches it to a GitHub release. The `block/` folder holds the editor script, with no build step.

The source of truth is the Crossly monorepo; this repository is its public mirror, so open issues here.

## Help

Questions or bugs: [support@crossly.net](mailto:support@crossly.net), [crossly.net/contact](https://crossly.net/contact), or open an issue here.

## License

[GPL-2.0-or-later](LICENSE).

---

<p align="center">
  <a href="https://crossly.net"><img src="https://raw.githubusercontent.com/crossly-dev/.github/main/badges/crossly.svg" alt="Crossly"></a>
</p>
<p align="center">
  <b>Crossly</b>: list once, sell everywhere.<br>
  <a href="https://crossly.net">Website</a> · <a href="https://crossly.net/docs">API docs</a> · <a href="https://github.com/crossly-dev/crossly-sdk">SDK</a> · <a href="https://github.com/crossly-dev/crossly-cli">CLI</a> · <a href="https://github.com/crossly-dev/crossly-mcp">MCP</a> · <a href="https://github.com/crossly-dev">All repos</a>
</p>
