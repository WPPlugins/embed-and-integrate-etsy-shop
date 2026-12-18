=== Embed and Integrate Etsy Shop ===
Contributors: etsy360
Tags: etsy, embed, ecommerce, shop, listings
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.3.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Bring your Etsy shop to WordPress with Etsy Embed listings and pages, plus Listings Genie AI tools — all through your free Embed360 account.

== Description ==

**Etsy Embed** (by [Embed360](https://embed360.co)) helps Etsy sellers showcase their shop on WordPress without rebuilding inventory from scratch. Shoppers browse listings and product detail pages on your site, then complete checkout on Etsy — you keep your brand experience while Etsy handles payments and fulfillment.

This plugin connects WordPress to your [Embed360](https://embed360.co) account, where two product lines work together:

* **Etsy Embed** — Synced shop listings, rich item pages, Starter embed widgets (featured listings and shop reviews carousels), and Pro **Listing Videos**.
* **Listings Genie** — Nova-powered **Create** and **Optimize** tools to draft and improve Etsy listings faster (available in your Embed360 dashboard).

Getting started takes minutes: install the plugin, create a free [Embed360](https://app.embed360.co/) account, connect your Etsy shop, and paste your embed token on the **Etsy Embed** settings page. Then click **Create Shop Page** and finish remaining steps in the [Setup Wizard](https://app.embed360.co/embed/etsy/setup).

**Free plan:** embed up to 10 listings at no cost — ideal for trying Etsy Embed before upgrading for more listings, carousels, and listing videos.

[See the live demo](https://embed360.co/embed-listings-demo/)

= Etsy Embed — showcase your shop on WordPress =

= Shop listings on your WordPress site =

Display your Etsy inventory in a clean, theme-friendly layout that helps shoppers compare items and click through for details. Your listings stay in sync with your Etsy shop through Embed360.

= Rich item detail pages =

Give visitors a true product-page experience on your site: images, variations, quantity, materials, descriptions, and fulfillment information — everything they need to buy with confidence.

= Seamless checkout on Etsy =

When a shopper is ready to purchase, they are sent to Etsy to complete checkout in the familiar, trusted flow you and your customers already rely on.

= Featured listings carousel (Starter) =

Showcase your best products in a swipeable carousel that stays synced with your shop and keeps visitors browsing longer. Perfect for highlighting seasonal items, bestsellers, or new arrivals. Available on Embed360 **Starter** plans and above.

= Shop reviews carousel (Starter) =

Turn social proof into more sales by featuring Etsy reviews on your site with flexible carousel or grid layouts and easy display controls. Available on Embed360 **Starter** plans and above.

= Listing Videos (Pro) =

When a listing includes Etsy video, shoppers can watch it in the item details gallery and get a muted preview on hover in the listings grid — so products come to life on your WordPress site without any extra setup. Listing Videos sync automatically from Etsy and are available on Embed360 **Pro** plans and above.

= Listings Genie — create and optimize listings with Nova =

Available in your Embed360 account (open from the plugin welcome screen or at [app.embed360.co](https://app.embed360.co/)):

* **Create (Beta)** — Turn ideas into polished Etsy drafts in minutes. Start from a simple prompt, refine with Nova, and publish to Etsy Drafts with confidence.
* **Optimize (Beta)** — Sharpen titles, tags, and descriptions so the right shoppers find your listings while keeping your brand voice.

Listings Genie runs in Embed360; this plugin links your WordPress site to the same account so Etsy Embed and listing tools stay in one place.

= Plans at a glance =

* **Free** — Up to 10 embedded listings, full item detail pages, and checkout on Etsy.
* **Starter (Etsy Embed)** — More listings plus featured listings and shop reviews carousels for your WordPress site.
* **Pro (Etsy Embed)** — Everything in Starter, plus **Listing Videos** in the item details gallery and muted hover previews on listings grid cards.
* **Listings Genie** — Create and Optimize tools (Beta) via paid Embed360 plans; manage listings from your Embed360 dashboard.

See [Embed360 pricing](https://embed360.co) for current plan details.

= What's New in the plugin =

The **Etsy Embed** admin screen includes a **What's New** tab with **What's Coming** previews and **Recently shipped** updates — organized by **Etsy Embed** and **Listings Genie** so you can see what's next for your shop vs your listings. New highlights are also surfaced on the Welcome screen when we ship meaningful updates.

== Installation ==

1. Visit **Plugins → Add New**
2. Search for **Embed and Integrate Etsy Shop**
3. Install and activate the plugin
4. Go to **Etsy Embed** in the WordPress admin menu
5. Create your free [Embed360](https://app.embed360.co/) account and connect your Etsy shop
6. Copy your user token from the [Embed Code](https://app.embed360.co/embed/etsy/embed-code) page and save it in the plugin settings
7. Click **Create Shop Page** on the Etsy Embed welcome screen, then finish remaining steps in the [Setup Wizard](https://app.embed360.co/embed/etsy/setup)

== Frequently Asked Questions ==

= Who should use this plugin? =

Any Etsy seller who wants their shop on WordPress — whether you run a blog, portfolio, or full business site — and prefers shoppers to discover products on your domain before checking out on Etsy.

= Is there a free version? =

Yes. You can embed up to 10 listings for free. Featured listings and shop reviews carousels are available on Starter plans; Listing Videos on Pro plans. Listings Genie tools are available through paid Embed360 plans.

= Do I need an Embed360 account? =

Yes. An Embed360 account connects the plugin to your Etsy shop, serves your embed code, and unlocks features like Starter carousels, Pro listing videos, and Listings Genie tools.

= Does checkout happen on my WordPress site? =

No. Purchases are completed on Etsy. The plugin is designed to showcase your products on WordPress and hand off checkout to Etsy securely.

= Where can I get help? =

Visit [Embed360 Help Center](https://embed360.helpscoutdocs.com/) or continue in the [Setup Wizard](https://app.embed360.co/embed/etsy/setup).

== Changelog ==

= 1.3.2 =
* Confirmed compatibility with WordPress 7.2 (Tested up to 7.2).

= 1.3.1 =
* Security: fixed a broken access control vulnerability (CVE-2025-48346) that let unauthenticated visitors overwrite the saved Embed360 token. Saving the token now requires a logged-in administrator and a valid nonce.
* Updated the admin screens and banner to the new Embed360 branding: logo, colors, typography and buttons.
* Fixed the admin banner resizing and jumping while the page loads, and added spacing below it.
* Fixed other plugins' admin notices appearing inside the Etsy Embed content panel.
* Plans tab now shows an error with a retry button right away if the pricing script cannot be loaded.
* Save Token now shows a saving state and an error message if the request fails.
* Fixed the Create FREE Account button to open the Embed360 sign-up page.
* The Embed360 app address is only changed by the EE_EMBED360_APP_URL setting, never by the WordPress environment type.

= 1.3.0 =
* Added a one-click Create Shop Page action after saving a user token, with an optional classic-menu item.
* Replaced Help Scout install instructions on Welcome with the Embed360 Setup Wizard and removed the Listings Genie promo banner from that tab.
* Stopped the Plans tab from showing an error if pricing finished loading while the tab was hidden.

= 1.2.1 =
* Versioned wp-admin banner dismissals by release so users who closed a prior notice see major updates again.
* Moved the admin notice dismiss button inside the banner and removed outer notice margins.
* Added an Etsy Embed label in the logo block and reserved banner space to prevent layout shift on load.

= 1.2.0 =
* Added a Plans tab with the live Embed360 pricing embed.
* Updated admin banner and What's New content for listing image gallery and Listing Videos.
* Corrected plan tiers: carousels on Starter, Listing Videos on Pro.
* Added plans loading indicator, prefetching, and fade-in reveal to prevent unstyled content flash.
* Fixed admin notice banner text contrast on non-plugin wp-admin screens.
* Fixed Plans tab navigation and hash routing.

= 1.1.2 =
* Updated plan tiers: featured listings and shop reviews carousels are on Starter; Listing Videos is a new Pro feature.
* Moved Listing Videos from What's Coming to Recently shipped in the admin What's New tab.
* Aligned WordPress.org readme and plugin copy with Embed360 billing.

= 1.1.1 =
* Refined WordPress.org readme to better describe Etsy Embed, Listings Genie, and Embed360 plan options.

= 1.1.0 =
* Organized the What's New tab by feature category (Etsy Embed and Listings Genie) with ship dates on each card.
* Added a What's Coming section on the What's New tab (preview of upcoming features, including listing videos in the item carousel).
* Added a What's New tab on the Etsy Embed admin page with a product changelog timeline.
* Added a one-time What's New modal on the Welcome tab for the latest highlights (dismissed per user per release).
* Updated the admin promo banner with marketing copy that directs users to What's New.
* Scoped plugin admin CSS and JS to the Etsy Embed settings screen; admin notice loads dedicated banner styles and a minimal dismiss script elsewhere in wp-admin.
* Hardened admin includes loading so a missing or partial deploy cannot trigger a site-wide critical error.

= 1.0.9 =
* Added a Listings Genie promo banner on the welcome screen (HTML and CSS).
* Show the same Listings Genie promo as a dismissible admin notice on other wp-admin screens.
* Updated WordPress compatibility metadata (tested up to 6.9).

= 1.0.8 =
* Updated link to supporting code.

= 1.0.7 =
* Reverted link to embed code.

= 1.0.6 =
* Updated and tested to latest version of wordpress.

= 1.0.5 =
* Minor modifications to codebase.
* Updated instructions
* Tested newest version of WordPress.

= 1.0.4 =
* Minor modifications to codebase.
* Updated brand images and copy.
* Tested newest version of WordPress.

= 1.0.3 =
* Minor modifications to codebase.
* Tested newest version of WordPress.

= 1.0.2 =
* Minor modifications to codebase.
* Tested newest version of WordPress.

= 1.0.1 =
* Minor modifications to codebase.
* Tested newest version of WordPress.

= 1.0.0 =
* Initial Release.
