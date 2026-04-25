=== Advanced Duplicate ===
Contributors: mnshariff
Tags: duplicate post, clone post, duplicate page, duplicate custom post type, bulk duplicate, woocommerce duplicate, ajax cloning
Requires at least: 5.8
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Instantly duplicate posts, pages, WooCommerce products, and custom post types precisely and securely using AJAX. 

== Description ==

Advanced Duplicate is a modern, lightweight, and strictly-secured WordPress plugin that allows you to instantly clone posts, pages, and all custom post types with a single click. 

Unlike older plugins that force full page re-loads and unnecessary server hops, Advanced Duplicate utilizes a lightning-fast AJAX "Quick Duplicate" architecture, replicating your data completely in the background.

The plugin deeply copies your content including titles, core content, excerpts, complex taxonomies, exact custom fields (post meta), featured images, and author allocation.

### The Ultimate WooCommerce Match
Are you cloning items in your shop? Advanced Duplicate natively detects **WooCommerce** structures and safely filters out duplicated unique data such as internal SKUs, product sales counts, and specific review counts, allowing your online store to keep its metrics pristine while expanding catalogs rapidly.

### Features
* **AJAX Quick Duplicate**: Click duplicate and dynamically refresh without leaving your list screen!
* **Global Ecosystem Targeting**: Automatically captures all dynamic Custom Post Types active in your dashboards (e.g. Products, Portfolios, Recipes).
* **WooCommerce Native**: Prevents WooCommerce "duplicate SKU" errors by intentionally isolating product IDs/stats across copies.
* **Smart Media Handling**: Purposely excludes direct "Attachment" copying to protect against generating broken media library entries.
* **Bulk Operation Mastery**: Multi-select any number of items and hit "Duplicate" within the default WordPress dropdown!
* **Custom Naming & Status Logic**: Enforce strict statuses (Draft, Publish, or Inherit) and default suffixes (e.g. "(Clone)") universally. 
* **Hardened Security Core**: Extensively checks for precision `edit_post` capability mappings and features 100% escaped logic to meet strict WordPress.org backend standards.

== Installation ==

1. Upload the `advanced-duplicate` folder into the `/wp-content/plugins/` directory.
2. Activate the plugin via the ‘Plugins’ menu in WordPress.
3. Configure your core preferences (like Status overrides and Naming Suffixes) natively via **Settings → Duplicate Settings**.
4. Navigate to any posts, pages, or Custom Post Types view, hover your mouse over an entry, and click **Duplicate** to see the magic.

== Frequently Asked Questions ==

= Does this plugin work with custom post types? =
Yes. The plugin utilizes dynamic UI tracking, meaning if a Custom Post Type has a list in the admin dashboard, it will automatically register the bulk duplicate and quick duplicate commands seamlessly.

= How does it handle WooCommerce Products? =
Perfectly. Advanced Duplicate actively detects WooCommerce item profiles being cloned and specifically drops the original WooCommerce internal SKUs, total sales parameters, and user review counts before writing the new product duplicate. 

= Does it duplicate custom fields safely? =
Yes. We strictly utilize `wp_slash` bindings over serialized database strings ensuring complex third-party metadata array configurations replicate entirely unbroken.

= Are categories and tags copied? =
Yes. All assigned taxonomies (native and custom configurations) are securely duplicated.

= Can I bulk duplicate posts? =
Absolutely. Select items from your list view, open the top "Bulk Actions" dropdown, pick "Duplicate", and Execute.

= Does it affect the original post? =
Never. Your original content remains completely isolated and unchanged.

== Screenshots ==

1. The instant AJAX Duplicate action link.
2. Native WordPress Bulk options.
3. Settings to map titles securely.

== Changelog ==

= 1.0.0 =
* Initial Release.
* Shipped blazing-fast AJAX Quick Duplicate interface handler.
* Added multi-item bulk duplication hook sets.
* Configured isolated "WooCommerce" taxonomy checks preventing SKU clones.
* Applied explicit `edit_post` access checks to fit stringent validation policies.
* Integrated dynamic capability monitoring for custom post type dashboards.

== Upgrade Notice ==

= 1.0.0 =
Initial strict-compliant WordPress.org official release.