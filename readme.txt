=== Crossly ===
Contributors: crosslyethan
Tags: shop, ecommerce, store, catalog, reselling
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.2.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show your Crossly listings on your WordPress site and let visitors buy them.

== Description ==

Crossly lists your inventory across marketplaces. This plugin puts that same
inventory on your own WordPress site, as a block, a shortcode, or both.

* **Crossly Catalog block**: add it in the editor and pick how many listings to show, and an optional search text to filter them. It works anywhere blocks do, including block-based widget areas such as a sidebar or footer.
* `[crossly_catalog limit="24" q="denim"]` shows a grid of your listings.
* `[crossly_buy listing="LISTING_ID" label="Buy now"]` shows a buy button for one listing.

Checkout happens on Crossly. Card details are never entered on your site, so
installing this plugin does **not** put your site in PCI scope.

You need a Crossly account and a *publishable* key from it. A publishable key
is designed to be public: it can read your own active listings and start a
checkout, and nothing else. It cannot read your orders, your buyers'
addresses, your costs or your margins.

The plugin itself sets no cookies, stores one option (your publishable key)
and removes it when you delete the plugin.

== External services ==

This plugin connects to Crossly (https://crossly.net), the service that holds
your listings and runs the checkout. It is needed for everything the plugin
shows: without it there is no catalog and no buy button. Crossly is run by the
same company that makes this plugin.

Nothing is sent until you have saved a publishable key. After that, this is
what is sent, and when:

* **When a visitor opens a page that contains the Crossly Catalog block or a Crossly shortcode**, their browser loads one script, `https://crossly.net/embed.js`. As with any file a browser loads, Crossly receives the visitor's IP address, their browser's user agent, and, where the browser sends it, the address of the page they are on. Pages without the block or a shortcode do not load the script.
* **When a catalog is shown**, the script asks the Crossly API (`https://crossly.net/api`) for your active listings. It sends your publishable key, and the "how many" and search text you set on the block or shortcode. Before answering, Crossly may ask the browser for a second, automatic anti-abuse request that carries the same key. The listing photos are then loaded from the image addresses Crossly returns.
* **When a visitor clicks a buy button**, the script sends the Crossly API your publishable key, the listing id, the quantity, and the address of the page the visitor is on (so Crossly can send them back afterwards). The visitor's browser then goes to the Crossly checkout page. Everything they enter there goes to Crossly and not to your site.
* **When you edit a page in the block editor**, the same script is loaded in your own browser so the block can show a preview, and the catalog request above is made from it.

These requests are made without cookies. The plugin makes no requests from
your server, and it does not send any information about your WordPress users
or your site's content.

Crossly terms of service: https://crossly.net/terms
Crossly privacy policy: https://crossly.net/privacy

== Installation ==

1. Install and activate the plugin.
2. In Crossly, go to Settings → Embeds and mint a publishable key.
3. In WordPress, go to Settings → Crossly and paste it.
4. Add the Crossly Catalog block to any page, post or block widget area, or paste a shortcode.

== Frequently Asked Questions ==

= Is it safe to put the key in my page? =

Yes, that is what a publishable key is for. If you paste a Personal Access
Token instead, the plugin refuses to save it and tells you why: a PAT grants
full access to your account, and this plugin prints its key into public pages.

= Can I use it in a sidebar or footer? =

Yes. Add the Crossly Catalog block to any block-based widget area
(Appearance → Widgets, or the Site Editor in a block theme). In a classic
widget area that only takes text, paste a shortcode instead. There is no
separate legacy widget.

= Can I style it? =

Yes. The embed uses CSS custom properties and `::part`:

`crossly-catalog { --crossly-accent: #ff5a5f; --crossly-min-col: 260px; }`

= Can I show more than one shop? =

Yes, pass a publishable key per shortcode: `[crossly_catalog key="crossly_pk_live_…"]`.
A key that does not start with `crossly_pk_` is ignored and the key from
Settings → Crossly is used.

= Does it work without JavaScript? =

No. The catalog and the buy button are drawn in the visitor's browser by the
Crossly script.

= What does the plugin send to Crossly? =

See the "External services" section of this readme.

== Changelog ==

= 0.2.3 =
* The plugin page link now points to the Crossly website.

= 0.2.2 =
* The plugin page link now points to the plugin itself.

= 0.2.1 =
* Tested end to end in WordPress: settings, the block in the editor, shortcodes on a published page, and clean removal.

= 0.2.0 =
* The Crossly Catalog block now appears in the block inserter, with settings for how many listings to show and a search text, and a preview in the editor.
* The block now applies the alignment and spacing chosen in the editor.
* A key given on a shortcode is used only when it is a publishable key.
* The setup notice now also clears when a shortcode carries its own key.
* The saved key is removed when the plugin is deleted.
* Now requires WordPress 6.3 or later. Tested up to WordPress 7.2.
* Licence changed to GPLv2 or later.
* Readme: added the External services section; removed the mention of a separate widget.

= 0.1.0 =
* First release. Catalog block, catalog shortcode, buy-button shortcode.

== Upgrade Notice ==

= 0.2.0 =
The Crossly Catalog block now shows up in the block editor. Requires WordPress 6.3 or later.
