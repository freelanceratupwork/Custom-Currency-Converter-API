=== Custom Currency Converter API Plugin ===
Contributors: Muhammad Owais
Tags: currency converter, forex, exchange rates, converter, CAD
Requires at least: 5.0
Tested up to: 6.5
Stable tag: 6.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A smart, two-tab bidirectional currency converter powered by ExchangeRate-API. Easily convert between any currency and CAD in real time.

== Description ==

This plugin provides a clean, modern, two-tab currency converter interface:
- **Tab 1:** Convert from *any currency* ➝ **CAD**
- **Tab 2:** Convert from **CAD** ➝ *any currency*
- Live exchange rates are fetched from [ExchangeRate-API](https://www.exchangerate-api.com)
- Bidirectional input: both amount fields are editable
- Currencies are fully configurable from the plugin settings

Perfect for websites dealing in CAD or Canada-based finance, e-commerce, or international transactions.

== Features ==
* Two conversion tabs (Any ➝ CAD and CAD ➝ Any)
* Bi-directional inputs (user can type in either field)
* Uses real-time ExchangeRate-API data
* Simple shortcode for embedding
* Admin settings to configure API key and currency options
* Mobile-responsive, clean UI

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/custom-currency-converter-api-plugin` directory, or install it through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Go to **Currency Converter → Settings** in your dashboard to configure:
   - API Key from [https://www.exchangerate-api.com](https://www.exchangerate-api.com)
   - List of available currencies (comma-separated)
4. Use the shortcode `[currency_converter]` on any post or page.

== Frequently Asked Questions ==

= Where do I get the API key? =  
Go to [https://www.exchangerate-api.com](https://www.exchangerate-api.com), sign up for a free or paid plan, and paste the API key in plugin settings.

= Can I change the currencies? =  
Yes. In settings, you can list any currencies supported by the API. Example: `USD,EUR,GBP,AED`

= Can I embed the converter anywhere? =  
Yes, use the shortcode `[currency_converter]` anywhere on your site.

== Screenshots ==

1. Frontend tabbed converter interface
2. Admin settings page for currency and API

== Changelog ==

= 6.1 =
* Two-tab converter (Any ➝ CAD and CAD ➝ Any)
* Bidirectional input support
* API key and currency list configurable via admin
* Real-time rate display

== Upgrade Notice ==

= 6.1 =
Major feature update: new tabbed interface with bi-directional support.

== License ==

This plugin is licensed under the GPLv2 or later.
