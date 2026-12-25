=== Tiers - Tiered Pricing for WooCommerce ===
Contributors: motylanogha
Tags: tiered pricing, quantity discount, bulk discount, bulk pricing, volume pricing
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.1.15
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Volume pricing tiers for WooCommerce. Set quantity discount bands and show a server-rendered pricing table on product pages. No jQuery.

== Description ==

Tiers gives a WooCommerce store quantity-based pricing. You set the breakpoints, buy 5, save 5%; buy 10, save 10%, and the discount is taken off the line item the moment a shopper carts enough units. The same breakpoints are shown as a table on the product page so people can see the price they'd pay before they add to cart.

The discount is calculated in PHP on `woocommerce_before_calculate_totals`, so the pricing logic ships no front-end JavaScript. A small script without jQuery highlights the table row that matches the quantity box and shows the line total. The product-page table is a plain HTML `<table>` printed server-side with `<th scope>` and a `<caption>`, so it reads correctly to screen readers and doesn't shift the layout as the page loads.

When a quantity matches more than one tier, the deepest qualifying tier applies, 12 units takes the "10+" price, not the "5+" price. Variations of one product count together, so 3 red and 3 blue shirts reach a "5+" tier. Tiers never raises a price either, so a product that's already on sale keeps its lower price.

Tiers declares compatibility with WooCommerce HPOS and the Cart/Checkout Blocks. It stores everything in a single `wp_options` row and creates no custom tables, so deleting the plugin removes that row and leaves no tables behind.

**What you get**

* Any number of global pricing tiers, each a minimum quantity and a discount percentage (with an optional label)
* Automatic discounting in the cart, with the highest matching tier winning; variations of one product count toward the same tier
* A pricing table on single product pages, with a choice of where it appears: product summary, before or after the add-to-cart form, the product meta area, or nowhere automatic
* A `[tiers_table]` shortcode, a "Volume pricing table" Gutenberg block, and an Elementor "Volume pricing table" widget for dropping the table in by hand
* An optional heading above the table and an optional "You save" column
* The table row for the quantity in the box is highlighted, with the line total underneath; on a variable product the table shows the prices of the chosen variation
* A "From X in bulk" line under prices in the shop and category grids, showing the deepest tier price (can be turned off)
* An optional "You save" note under each discounted line in the cart
* An admin tier builder that adds and removes rows in place, with a live preview of how each tier reads
* Fully translatable: ships the `plogins-tiers.pot` template (text domain `plogins-tiers`), with Polish, German and Spanish delivered by the WordPress.org language pack
* A `tiers_product_tiers` filter that lets Tiers PRO swap in per-product or role-based tiers

**Documentation:** [plogins.com/plogins-tiers/docs/](https://plogins.com/plogins-tiers/docs/)

= Works with other Plogins plugins =

* [Tujo - Quick Order for WooCommerce](https://plogins.com/tujo/) - the "Shop price hint" setting also shows "From X in bulk" under each price in the Tujo quick-order table.

= You may also like these plugins =

More free WooCommerce plugins from WPPoland:

* [Plogins Waitlist](https://wordpress.org/plugins/plogins-waitlist/) - back-in-stock waitlist that emails shoppers the moment a product returns.
* [Sieve - Search & Filter](https://wordpress.org/plugins/sieve/) - fast AJAX product search and filtering for WooCommerce, with no jQuery.
* [Polski for WooCommerce](https://wordpress.org/plugins/polski/) - tools for Polish-market rules: GPSR, Omnibus, GDPR, invoices and storefront modules. It does not make a shop compliant on its own.

Browse the full catalogue at [plogins.com/](https://plogins.com/) .

Reporting a security issue: email security@wppoland.com, and under our [coordinated disclosure policy](https://plogins.com/security/) we acknowledge reports within 72 hours, assess within 5 working days, and aim to patch or withdraw a confirmed critical issue within 7 days. Security updates are provided for 5 years from the release of each major version.

== Tiers Pro ==

Tiers Pro is a separate paid plugin that extends Tiers.

Included in Tiers:

* Quantity/volume pricing
* Tier editor
* Server-rendered price table
* Best tier wins
* Table on or off

Tiers Pro adds:

* Role and group pricing
* Per-product overrides
* Category pricing rules
* B2B wholesale
* Scheduled pricing

The free edition is not a trial and its features stay available without a time limit.

* **Tiers Pro** - [plogins.com/plogins-tiers-pro/](https://plogins.com/plogins-tiers-pro/)
* **Compare editions and pricing** - [plogins.com/plogins-tiers-pro/pricing/](https://plogins.com/plogins-tiers-pro/pricing/)
* **PRO documentation** - [plogins.com/plogins-tiers-pro/docs/](https://plogins.com/plogins-tiers-pro/docs/)

== Installation ==

1. Install and activate WooCommerce (8.0 or later).
2. Upload the `tiers` folder to `/wp-content/plugins/`, or grab a copy from [github.com/wppoland/plogins-tiers](https://github.com/wppoland/plogins-tiers).
3. Activate the plugin through the **Plugins** screen.
4. Go to **WooCommerce > Tiers** and add at least one pricing tier (e.g. 5 units > 5% off).
5. The pricing table appears automatically on product pages, and discounts apply in the cart.

== Frequently Asked Questions ==

= Documentation and links =

* **Documentation** - [plogins.com/plogins-tiers/docs/](https://plogins.com/plogins-tiers/docs/)
* **Plugin page** - [plogins.com/plogins-tiers/](https://plogins.com/plogins-tiers/)
* **Source code** - [github.com/wppoland/plogins-tiers](https://github.com/wppoland/plogins-tiers)
* **Bug reports and feature requests** - [github.com/wppoland/plogins-tiers/issues](https://github.com/wppoland/plogins-tiers/issues)
* **Tiers Pro** - [plogins.com/plogins-tiers-pro/](https://plogins.com/plogins-tiers-pro/)


= Does Tiers require WooCommerce? =
Yes. Tiers is a WooCommerce extension and requires WooCommerce 8.0 or later.

= Does the pricing table reload the page? =
No. The pricing table is server-rendered, it loads with the page, before any JavaScript runs. There is no AJAX or hydration step.

= How does the "highest tier wins" logic work? =
If a customer has 12 units of a product in their cart, and you have tiers for "5+" (5% off) and "10+" (10% off), they receive 10% off. The tiers are evaluated from lowest to highest min_qty and the last match wins.

= Can I apply different tiers to different products? =
In the free version, tiers are global (applied to all products). Tiers PRO adds per-product tier overrides via the product edit screen.

= Are discounts compatible with WooCommerce coupons? =
Yes. Tiers modifies the cart line-item price before WooCommerce calculates totals, so standard WooCommerce coupons work normally on top of the tiered price.

= What happens when I deactivate the plugin? =
Discounts stop being applied and the pricing table no longer appears. Your settings are retained in the database.

= What happens when I delete the plugin? =
The uninstall routine removes the `tiers_settings` option, except while an add-on that stores its own data in that option is installed. No custom tables are created.

= Does it work with taxes? =
Yes. Tiers modifies prices before WooCommerce's tax calculation, so WooCommerce's own tax logic applies to the discounted price.


= Does it work with Tujo? =

Yes. With Tujo active, the "Shop price hint" setting also adds the "From X in bulk" line under each price in the Tujo quick-order table. There is no extra setting, and the line never shows where the price is hidden.

= Does this plugin work on WordPress Multisite? =

Yes. This plugin is compatible with WordPress Multisite. Network activate it or activate it on individual sites; each site keeps its own settings and data.

== Screenshots ==

1. Volume pricing table on a product page, shows quantity ranges, discount percentages, and resulting prices.
2. Admin settings page, tier builder with add/remove rows and a show/hide table toggle.

== External Services ==

Tiers does not connect to any external services. Pricing tiers are stored in a single `tiers_settings` row in your WordPress options table, and the discount is calculated in PHP on your own server, no data ever leaves your site. The plugin sends no email and makes no remote requests; the product-page pricing table is rendered locally from those stored tiers.

== Development ==

Tiers is developed in the open. The PHP, JS, and CSS you install are the same files in the repository, nothing is minified or generated by a build step. Read the code, file a bug, or send a patch at [github.com/wppoland/plogins-tiers](https://github.com/wppoland/plogins-tiers).

== Translations ==

Plogins Tiers is fully translatable and ships the `plogins-tiers.pot` template. Translations are delivered by WordPress.org language packs from translate.wordpress.org, which is where Polish, German and Spanish are being contributed; the package itself carries no compiled translation files.

== Privacy ==

Tiers stores its pricing tiers and settings in one WordPress option and nothing about shoppers; it sets no cookies and sends no data off-site.

Full details: [plogins.com/plogins-tiers/privacy/](https://plogins.com/plogins-tiers/privacy/)

== Changelog ==

= 1.1.15 =
* Security (low): the tiers table shortcode and block, given a product ID, showed prices of draft, private or password-protected products to logged-in contributors and to visitors of the post they were placed in.

= 1.1.14 =
* Removed an unused field from the PRO notice config that still carried old release wording.

= 1.1.13 =
* PRO notice on the settings screen: plainer wording and plain quotes in the feature cards.

= 1.1.12 =
* Plugins list shows a shortcut to the settings screen.

= 1.1.11 =
* Uninstall no longer loads a WordPress core file itself; WordPress has already loaded it when it runs the uninstall.

= 1.1.10 =
* Changed: dark styling follows the theme's color scheme instead of the visitor's operating system, so widgets stay light on light themes; older browsers keep the previous behaviour.

= 1.1.9 =
* Changed: a tier quantity or discount field in the settings table turns red only after you finish editing it, not while you are still typing.

= 1.1.8 =
* Fixed: a shop manager could open the Tiers settings screen but every save failed with "Sorry, you are not allowed to manage options for this site." Saving now needs the same WooCommerce permission as opening the screen.

= 1.1.7 =
* Fixed: deleting the plugin on a multisite network now removes its settings from every site, not only the main one, and keeps the tier settings while an add-on that stores its own settings there is still installed; whichever is deleted last removes them.

= 1.1.6 =
* Added: with Tujo active, its quick-order table shows the "From X in bulk" volume price under each product price (the Shop price hint setting controls it). The hint is never added where the price is hidden or replaced by a notice.

= 1.1.5 =
* Changed: links point at the current plogins.com address.

= 1.1.4 =
* The Upgrade to PRO links open the pricing page in the admin's language where plogins.com has one, and tell plogins.com which plugin the visit came from (utm_source, utm_medium and utm_campaign in the link). Nothing is sent from your site.
* Readme: the PRO section lists what the free plugin includes and what the paid edition adds as two lists, which WordPress.org can display (it does not display tables).

= 1.1.3 =
* Readme only: a PRO section with links to the paid edition.

= 1.1.2 =
* Readme: the Polski for WooCommerce cross-link no longer calls it "Polish-market compliance"; it describes tools for Polish-market rules that do not make a shop compliant on their own.

= 1.1.1 =
* Fixed: the "From X in bulk" shop hint did not show in block themes (such as Twenty Twenty-Five), whose shop grid is the Product Collection block.

= 1.1.0 =
* New: shop and category grids show "From X in bulk" under the price, X being the deepest tier price as the shop displays prices (incl. or excl. tax). Product pages, the cart and the mini-cart are unchanged. It can be turned off under Shop price hint.
* New: the pricing table highlights the row the quantity box reaches and shows the line total under it. The table still works without JavaScript.
* New: variations of one product now count together toward a tier, so 3 red and 3 blue reach a 5+ tier. The cart "You save" note uses the same count.
* Fixed: on a variable product the table based every price on the cheapest variation. It now shows the price range across variations, and the exact prices once a variation is chosen.

= 1.0.20 =
* Fixed: the product-page table showed prices without tax on a store that displays prices including tax, so it disagreed with the product price above it. It now follows the shop's tax display, and the cart "You save" note does the same.
* Fixed: on a product already on sale, the table listed tier prices above the sale price that the cart never charges. Those rows now show the price the shopper pays.
* Fixed: the optional tier label was saved but never shown. It now appears in the table.
* Fixed: quantity ranges read "5, 9" instead of "5-9".
* Fixed: the Volume pricing table block ignored its wide or full alignment and custom CSS classes.
* Fixed: saving the settings showed no confirmation.

= 1.0.19 =
* The sidebar upgrade promo now follows the same dismissal as the banner. Dismissing the banner used to leave a full-height advert on the settings screen for good, which is not what the WordPress.org guideline on upgrade prompts means by used with moderation.

= 1.0.18 =
* Fixed: the PRO upgrade promo kept selling to people who had already bought the paid edition. Only the banner could be dismissed, so the sidebar promo and the locked feature cards followed a paying customer around for good. The promo now checks whether the paid edition is active and steps aside when it is.
* Fixed: arrow glyphs in the admin menu paths, and in the strings handed to translators. An arrow inside a translatable string makes the glyph every translator's problem and changes the layout in any locale that drops it.

= 1.0.17 =
* Fixed: deleting the plugin left the per-user "dismiss" flag from the PRO notice in the database. Uninstall now removes it for every user, not just the one who dismissed it.

= 1.0.16 =
* The translation template was regenerated. 4 strings added to the plugin since the template was last built were missing from it, so no translator could reach them in any language, and 1 strings the plugin no longer uses have been dropped. Nothing you see changes; what a translator can see does.

= 1.0.15 =
* Fixed: the plugin reported an older version number internally than the one it was released under. That number versions the stylesheets and scripts the admin screen loads, so a browser holding the previous files kept them after an update instead of fetching the corrected ones.
* Fixed: the package no longer ships its own translation files. WordPress.org builds language packs from translate.wordpress.org, and a bundled catalogue shadows that pack, so a translation corrected upstream could not reach you until the next release. Your language now comes from the language pack, which is the copy that stays current.

= 1.0.14 =
* Declared compatibility with WooCommerce 11.0.

= 1.0.13 =
* Fixed the PRO promo on the settings screen quoting a price in PLN. PRO is priced and charged in EUR, so an admin on a Polish site was shown a zloty amount and then billed in euro, and the zloty figure was a fixed conversion that drifted from the real charge as the rate moved. The promo now shows the euro price that is actually taken.

= 1.0.12 =
* Copy: the PRO pricing line said the amount would be shown in PLN at checkout. It is not. Billing is in EUR, and the readme now says so in English, Polish, German and Spanish.

= 1.0.11 =
* Copy: the pricing axis is WordPress roles, plus guests. The readme called it role and customer-group pricing, which suggested a Groups or Memberships integration that does not exist. The B2B screen is described as the quote mode it is, rather than as hidden prices.

= 1.0.10 =
* Text domain now matches the plugin slug (`plogins-tiers`), so translations from WordPress.org load correctly. Bundled translation files were renamed to match.

= 1.0.8 =
* Translations: completed Polish, German and Spanish for the PRO upgrade panel.

= 1.0.7 =
* Declared compatibility with WooCommerce 10.9.

= 1.0.6 =
* Translation quality pass: corrected Polish, German and Spanish (product names kept in English, legal withdrawal terminology, WooCommerce glossary and grammar fixes).

= 1.0.5 =
* Documentation: readme links are now labelled links.

= 1.0.4 =
* Shortened display name (dropped the Plogins prefix; slug unchanged).

= 1.0.3 =
* Added a Free vs PRO overview to the readme.

= 1.0.2 =
* Added bundled Polish, German and Spanish translations for the plugin interface.

= 1.0.1 =
* First stable release.

= 0.2.4 =
* Docs: added a "You may also like" section linking the other free WPPoland WooCommerce plugins. No functional changes.

= 0.2.3 =
* New: Elementor widget for the volume pricing table (works on Elementor 3.x and 4.0).

= 0.2.2 =
* Packaging: exclude the .wordpress-org assets directory from the plugin download (WordPress.org SVN assets only). No functional changes.

= 0.2.1 =
* Renamed to Plogins Tiers for WooCommerce for a more distinctive plugin name.

= 0.2.0 =
* New: configurable table placement (product summary, before/after add-to-cart form, product meta, or manual only).
* New: `[tiers_table]` shortcode and a "Volume pricing table" block for placing the table anywhere.
* New: optional custom table heading.
* New: optional "You save" column in the pricing table.
* New: optional per-line "You save" note in the cart.
* New: translation support, with a Domain Path of `/languages`, a bundled `tiers.pot`, and a Polish translation.
* Fix: define the missing `Tiers\PLUGIN_DIR` constant so the plugin boots reliably.
* Housekeeping: removed an unused template; expanded coding-standards coverage to templates and blocks.

= 0.1.0 =
* Initial release: global volume pricing tiers, server-rendered pricing table on product pages, admin tier builder, `tiers/product_tiers` filter for PRO overrides. No jQuery, no layout shift, WCAG 2.2 AA.

== Upgrade Notice ==

= 1.1.15 =
Security release. Default installs were exposed only where a tiers table or block names a product ID; nothing beyond updating is needed.
