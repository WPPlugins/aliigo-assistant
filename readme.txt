=== Aliigo Assistant ===
Contributors: eacastel
Tags: ai assistant, chatbot, customer support, woocommerce
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Requires a paid Aliigo subscription. This free plugin adds your AI assistant to WordPress pages and WooCommerce stores.

== Description ==

**A paid Aliigo subscription is required to use the assistant.** The WordPress plugin is free to install. [View plans and pricing](https://aliigo.com/en/pricing) or [create an Aliigo account](https://aliigo.com/en/signup).

Aliigo Assistant adds one floating chat widget to your site. Paste your public embed key and enable the widget in Settings > Aliigo. Visitors choose when to open it and what to ask.

Use [Aliigo](https://aliigo.com/) to manage your business information, answers, languages, appearance and staff handoff.

WooCommerce is optional. The same installation works on a standard WordPress website and a WooCommerce store. The plugin does not synchronize products or inventory, access orders, edit the cart or process payments.

== Installation ==

You need a paid Aliigo subscription. If you already have one, use your existing account. Otherwise, [compare plans](https://aliigo.com/en/pricing) and activate a plan under Billing in your Aliigo dashboard.

1. Install and activate Aliigo Assistant. A fresh installation starts with the widget off.
2. In Aliigo Setup, approve the site domain and copy the public embed-key value. Remove any earlier Aliigo snippet from your site.
3. In Settings > Aliigo, paste the public key, review the external service notice, select the option to load the assistant and save. Never enter private keys or passwords.
4. Clear page caches. Visit a public page, verify installation in Aliigo and review and publish the assistant there. Your theme must call wp_footer().
5. To stop loading the widget, clear the checkbox and save, or deactivate the plugin. Clear page caches after changes. Deletion removes the current site's saved settings. Manage the subscription separately in Aliigo.

== Frequently Asked Questions ==

= What does it cost and where do I pay? =

The plugin is free to install. The assistant requires a paid Aliigo subscription. [Check current prices](https://aliigo.com/en/pricing) and pay for your monthly plan in the Aliigo dashboard under Billing. Installing the plugin does not start a subscription.

= Do I need WooCommerce or another plugin? =

No. Use the same key and settings for WordPress with or without WooCommerce. No shortcode or theme edit is required.

= Where will the assistant appear? =

It can appear on public pages, posts, shop archives and product pages. The plugin skips the dashboard, previews, feeds, searches, missing pages, private and password-protected single content, and recognized WooCommerce cart, checkout, account and endpoint pages.

= Can I configure product answers here? =

Manage approved information in Aliigo. Installing the widget does not give it direct access to stock, customer accounts or order history.

= How do I avoid two launchers? =

Use one installation per site. Remove older theme snippets or other embeds and clear caches before enabling this plugin.

== External service ==

When an administrator enables the widget, visitors' browsers load [the hosted widget](https://aliigo.com/widget/v1/aliigo-widget.js) from Aliigo on eligible pages. Aliigo receives connection information such as IP address and browser, the public embed key, site hostname, page path and language to start and operate a session. The widget can use browser storage for continuity.

Visitors' messages and contact information they provide in chat go to Aliigo for answers and configured staff handoff. The widget can include the public page heading, path and page type for context. The plugin does not submit a question on a visitor's behalf.

Review your privacy notice and consent requirements before enabling the widget. Use the aliigo_assistant_should_load filter to exclude additional private or gated pages. Account for page caching and any required consent or age checks before loading.

[Terms of use](https://aliigo.com/en/legal/terms-of-use) | [Privacy policy](https://aliigo.com/en/legal/privacy)

== Changelog ==

= 1.2.1 =
* Clarified the paid subscription requirement before installation and added pricing and account links in Settings > Aliigo.

= 1.2.0 =
* Simplified setup to one public embed key and an enable option for WordPress and WooCommerce.
* Removed the extra product buttons and shortcode from the directory package. Remove any [aliigo_ask] blocks from earlier test installations.
* Uses WordPress.org language packs.

= 1.1.1 =
* Improved placement near WooCommerce purchase controls in the previous test build.
