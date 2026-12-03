=== Bird of the Day by Bird Album ===
Contributors: birdalbum
Tags: birds, nature, daily, widget, block
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show a new bird every day: a card with an AI-generated illustration and the bird's name in one of 15 languages.

== Description ==

Bird of the Day adds a small card with today's bird to your posts, pages or widget areas. The bird changes every day at 00:00 UTC, and everyone sees the same bird on the same day. Clicking the card opens that bird's page on [Bird Album](https://birdalbum.com/), a free guide to 11,000+ bird species.

* **Block:** search for "Bird of the Day" in the block inserter. Choose the language and colors in the block settings.
* **Shortcode:** `[birdalbum_botd]`, or with options: `[birdalbum_botd lang="ja" theme="dark"]`.

Options:

* `lang`: the language of the bird's name. One of `en`, `zh-Hans`, `zh-Hant`, `ja`, `ko`, `de`, `fr`, `es`, `pt-BR`, `it`, `nl`, `ru`, `sv`, `da`, `pl`. Leave it out to use your site's language (English if your site's language is not on the list). Korean names exist for only some species; the others are shown in English.
* `theme`: `auto` (default, follows the visitor's light or dark mode), `light` or `dark`.

The illustrations are AI-generated and may contain errors. They are licensed under CC BY 4.0, and the card itself carries the credit line ("AI-generated illustration · birdalbum.com · CC BY 4.0"), so you do not need to add anything.

The plugin has no settings page of its own, stores no data about your visitors and adds no tracking. It saves one option: whether to show an extra "Daily bird from Bird Album" link under the card (Settings > Reading, off by default).

== External services ==

This plugin displays content from Bird Album (birdalbum.com). Without it, the plugin cannot show anything.

* **What is loaded:** wherever you place the block or shortcode, your visitors' browsers load the card image from `https://birdalbum.com/today.svg` (with the language and color options you chose). Clicking the card goes to `https://birdalbum.com/today/`, which redirects to the page of the day's bird.
* **When:** each time a page with the card is viewed. Your WordPress server does not contact Bird Album.
* **What is sent:** the request for the image, which, like any image request, includes the visitor's IP address, browser user agent and the page address (referrer). No cookies are set by the card and no personal data is sent by the plugin.
* **Provider:** Bird Album, hosted on Cloudflare. Privacy policy: https://birdalbum.com/privacy/ . Illustration license: https://creativecommons.org/licenses/by/4.0/

== Installation ==

1. Install the plugin from Plugins > Add New, or upload the zip file there.
2. Activate it.
3. Add the "Bird of the Day" block, or the `[birdalbum_botd]` shortcode, where you want the card.

== Frequently Asked Questions ==

= When does the bird change? =

Every day at 00:00 UTC. Everyone sees the same bird on the same day.

= Will it work with page caching? =

Yes. The card is an image served by birdalbum.com, so a cached page still shows the current bird.

= Are the illustrations accurate? =

Not always. They are AI-generated and may contain errors. If you spot one, please report it on GitHub: https://github.com/alchaincyf/huashu-bird-sticker/issues

= Can I use it in a classic widget area? =

Yes. Put the shortcode in a Text or Shortcode widget, or use the block in a block-based widget area.

= Where can I get help? =

Use the plugin's support forum on WordPress.org, or open an issue at https://github.com/alchaincyf/huashu-bird-sticker/issues

== Screenshots ==

1. Two cards in a post: the block in light colors, and the shortcode with lang="zh-Hans" theme="dark".
2. The block in the editor, with its settings: language and colors.

== Changelog ==

= 1.0.0 =
* First release: block and shortcode.

== Upgrade Notice ==

= 1.0.0 =
First release.
