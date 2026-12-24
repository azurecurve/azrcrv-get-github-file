# [Get GitHub File](https://development.azurecurve.co.uk/classicpress-plugins/get-github-file/)
![Plugin Banner](/assets/images/banner-1544x500.png)

Gets the content of a file from a GitHub repository and outputs using the `[github-file]` shortcode.

## Description

Gets the content of a file from a GitHub repository and outputs using the `[github-file]` shortcode.

Settings allow default options, such as author, folder, filename to be specified. Additional options to allow the removal or conversion of WordPress headers in readme.txt files.

Available shortcode parameters:

* `account` - account on GitHub
* `branch` - branch to get file from
* `folder` - folder containing the file 
* `file` - file to get from GitHub repository
* `repository` - name of GitHub repository
* `startfrom` - text in file to start outputting from (e.g. # Description)
* `htmlastext` - 1 to output HTMl as text and 0 to output as HTML
* `shortcodesastext` - 1 to output shortcodes as text and 0 to output as shortcode
* `wordpresstitles` - remove/ignore/convert

All parameters except repository can be defined as defaults in settings.

Example shortcode usage:
```
[github-file branch="master" repository="azrcrv-get-github-file"]
```

Output is in markdown, but use of a plugin such as [Markdown by azurecurve](https://dev.azrcrv.co.uk/cp_m) can convert this markdown to HTML markup. The shortcode's line breaks are preserved on the front end even without a markdown plugin installed, but markdown syntax (headings, etc.) will only be converted to actual HTML by a markdown renderer such as that plugin.

Fetched files are cached (default one hour, filterable via `azrcrv_gghf_cache_ttl`) so a page using this shortcode does not fetch from GitHub on every page view; use the "Clear Cached Files" button on the Settings tab after updating the source file on GitHub.

This plugin is multisite compatible; settings need to be configured for each site.

## Installation

* Download the latest release of the plugin from [GitHub](https://github.com/azurecurve/azrcrv-get-github-file/releases/latest/).
* Upload the entire zip file using the Plugins upload function in your ClassicPress admin panel.
* Activate the plugin.
* Configure relevant settings via the configuration page in the admin control panel (azurecurve menu).

## Frequently Asked Questions

### Can I translate this plugin?
Yes, the .pot file is in the plugin's languages folder; if you do translate this plugin, please send the .po and .mo files to translations@azurecurve.co.uk for inclusion in the next version (full credit will be given).

### Is this plugin compatible with both WordPress and ClassicPress?
This plugin is developed for ClassicPress, but will likely work on WordPress.

### Why isn't my file being found?
Many GitHub repositories now default to a branch called "main" rather than "master" - check the Default Branch setting, or the `branch` shortcode attribute, matches the repository's actual default branch.

## Changelog

### [Version 2.0.1](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v2.0.1)

* Update UpdateClient.class.php to 2.6.0.

### [Version 2.0.0](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v2.0.0)

* Rebuilt to match the current azurecurve plugin architecture (namespaced code, settings/menu/shortcode split across includes files, tabbed admin UI matching Shortcodes in Comments).
* Fixed a bug where the "Output shortcodes as text?" setting/attribute had no effect, because the shortcode handler read the wrong array key (a copy-paste from the adjacent "Output HTML as text?" line) instead of `shortcodesastext`.
* Fixed a bug where `uninstall.php` deleted the option `azrcrv-gff` (a copy-paste leftover from the Gallery From Folder plugin's uninstaller) instead of this plugin's own `azrcrv-gghf` option, so the plugin's settings were never actually removed on uninstall.
* Replaced `file_get_contents()` against a hand-built, unencoded URL with `wp_remote_get()` (the ClassicPress/WordPress HTTP API), adding a configurable timeout (default 10 seconds, filterable via `azrcrv_gghf_fetch_timeout`) and distinct, translated error messages instead of a single generic "Could not get the file." string.
* Added transient caching of successfully fetched files (default one hour, filterable via `azrcrv_gghf_cache_ttl`), so a page using the shortcode no longer makes a fresh outbound HTTP request to GitHub on every single page view. Added a "Clear Cached Files" button on the Settings tab.
* Added a front-end stylesheet so the shortcode's output preserves the fetched file's line breaks (`white-space: pre-wrap`) by default. Previously (both before and immediately after this rewrite) the plugin shipped no front-end CSS at all, so the fetched markdown's `\n` line breaks were collapsed by the browser and everything ran together into a single unbroken block unless paired with a markdown-rendering plugin.
* Added `markdown="1"` to the shortcode's `<div class="azrcrv-gghf">` wrapper element, so that pairing this plugin with a Markdown Extra-based renderer (such as Markdown by azurecurve) actually converts the fetched file's markdown to HTML. Without this attribute, Markdown Extra correctly treats a `<div>` as a self-contained block of raw HTML and does not parse markdown inside it - this is standard Markdown Extra behaviour, not a bug in the renderer.
* Fixed shortcode attribute values (account/repository/branch/folder/file) not being URL-encoded before being used to build the GitHub request URL, which could silently produce a broken request for values containing spaces or other URL-unsafe characters.
* Fixed an inefficient `plugin_action_links` hook so it no longer runs for every plugin on the Plugins list page (now registered against this plugin's own `plugin_action_links_{$basename}` hook).
* Fixed the shared azurecurve plugin-menu list being rebuilt and written to the database on every single wp-admin page load; it's now only rebuilt on plugin activation or update.
* Fixed submitted settings not being unslashed (`wp_unslash()`) before sanitizing, which could leave stray backslashes in saved values containing a quote or backslash.
* Fixed `wp_redirect()` being used instead of `wp_safe_redirect()` after saving settings.
* Fixed a misuse of `esc_html_e()` against a variable (`get_admin_page_title()`) instead of a literal string, which doesn't actually translate anything and trips i18n linting; now `echo esc_html( get_admin_page_title() )`.
* Fixed missing `esc_url()`/`esc_url_raw()` around dynamically-built admin and plugin-index links.
* Removed a dead, non-functional `page_options` hidden form field left over from an unused WordPress Settings API convention.
* Added an Instructions tab and a proper tabbed admin UI (Settings / Instructions / Other Plugins), matching Shortcodes in Comments.
* Added a proper `uninstall.php` fix as above, consistent with the rest of the azurecurve plugin family.
* BREAKING: minimum PHP requirement raised to 8.2.
* BREAKING: text domain renamed from `get-github-file` to `azrcrv-gghf`; existing translation (.po/.mo) files must be re-supplied under the new domain.
* Update readme.md and remove readme.txt (not required for ClassicPress).
* Update azurecurve menu.

### [Version 1.2.5](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v1.2.5)

* Update plugin header for compatibility with ClasssicPress v2.

### [Version 1.2.4](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v1.2.4)

* Update plugin header and readme for compatibility with ClassicPress Directory v2.
* Update Update Manager to version 2.5.0.

### [Version 1.2.3](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v1.2.3)

* Update readme file for compatibility with ClassicPress Directory.

### [Version 1.2.2](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v1.2.2)

* Update readme files.
* Update language template.
* Fix bug with azurecurve menu.

### [Version 1.2.1](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v1.2.1)

* Update azurecurve menu.
* Update readme files.

### [Version 1.2.0](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v1.2.0)

* Add uninstall.
* Update azurecurve menu and logo.

### [Version 1.1.0](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v1.1.0)

* Fix plugin action link to use admin_url() function.
* Rewrite option handling so defaults not stored in database on plugin initialisation.
* Add plugin icon and banner.
* Update azurecurve plugin menu.

### [Version 1.0.4](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v1.0.4)

* Fix bug with setting of default options.
* Fix bug with plugin menu.
* Update plugin menu css.
* Fix bug with wordpress_title default.
* Replace call to deprecated each PHP function.

### [Version 1.0.2](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v1.0.2)

* Rewrite default option creation function to resolve several bugs.
* Upgrade azurecurve plugin to store available plugins in options.

### [Version 1.0.1](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v1.0.1)

* Update Update Manager class to v2.0.0.
* Update azurecurve menu icon with compressed image.

### [Version 1.0.0](https://github.com/azurecurve/azrcrv-get-github-file/releases/tag/v1.0.0)

* Initial release.

## Other Notes

### About azurecurve

**azurecurve** was one of the first plugin developers to start developing for ClassicPress; all plugins are available from [azurecurve Development](https://development.azurecurve.co.uk/) and are integrated with the [Update Manager plugin](https://directory.classicpress.net/plugins/update-manager) for fully integrated, no hassle, updates.

The plugins available from **azurecurve** are:

* Add Open Graph Tags - [details](https://development.azurecurve.co.uk/classicpress-plugins/add-open-graph-tags/) / [download](https://github.com/azurecurve/azrcrv-add-open-graph-tags/releases/latest/)
* Add Twitter Cards - [details](https://development.azurecurve.co.uk/classicpress-plugins/add-twitter-cards/) / [download](https://github.com/azurecurve/azrcrv-add-twitter-cards/releases/latest/)
* Avatars - [details](https://development.azurecurve.co.uk/classicpress-plugins/avatars/) / [download](https://github.com/azurecurve/azrcrv-avatars/releases/latest/)
* BBCode - [details](https://development.azurecurve.co.uk/classicpress-plugins/bbcode/) / [download](https://github.com/azurecurve/azrcrv-bbcode/releases/latest/)
* Breadcrumbs - [details](https://development.azurecurve.co.uk/classicpress-plugins/breadcrumbs/) / [download](https://github.com/azurecurve/azrcrv-breadcrumbs/releases/latest/)
* Broken Links - [details](https://development.azurecurve.co.uk/classicpress-plugins/broken-links/) / [download](https://github.com/azurecurve/azrcrv-broken-links/releases/latest/)
* Call-out Boxes - [details](https://development.azurecurve.co.uk/classicpress-plugins/call-out-boxes/) / [download](https://github.com/azurecurve/azrcrv-call-out-boxes/releases/latest/)
* Chroma - [details](https://development.azurecurve.co.uk/classicpress-plugins/chroma/) / [download](https://github.com/azurecurve/azrcrv-chroma/releases/latest/)
* Code - [details](https://development.azurecurve.co.uk/classicpress-plugins/code/) / [download](https://github.com/azurecurve/azrcrv-code/releases/latest/)
* Comment Validator - [details](https://development.azurecurve.co.uk/classicpress-plugins/comment-validator/) / [download](https://github.com/azurecurve/azrcrv-comment-validator/releases/latest/)
* Conditional Links - [details](https://development.azurecurve.co.uk/classicpress-plugins/conditional-links/) / [download](https://github.com/azurecurve/azrcrv-conditional-links/releases/latest/)
* Contact Forms - [details](https://development.azurecurve.co.uk/classicpress-plugins/contact-forms/) / [download](https://github.com/azurecurve/azrcrv-contact-forms/releases/latest/)
* Disable FLoC - [details](https://development.azurecurve.co.uk/classicpress-plugins/disable-floc/) / [download](https://github.com/azurecurve/azrcrv-disable-floc/releases/latest/)
* Display After Post Content - [details](https://development.azurecurve.co.uk/classicpress-plugins/display-after-post-content/) / [download](https://github.com/azurecurve/azrcrv-display-after-post-content/releases/latest/)
* Estimated Read Time - [details](https://development.azurecurve.co.uk/classicpress-plugins/estimated-read-time/) / [download](https://github.com/azurecurve/azrcrv-estimated-read-time/releases/latest/)
* Events - [details](https://development.azurecurve.co.uk/classicpress-plugins/events/) / [download](https://github.com/azurecurve/azrcrv-events/releases/latest/)
* Feed to Post - [details](https://development.azurecurve.co.uk/classicpress-plugins/feed-to-post/) / [download](https://github.com/azurecurve/azrcrv-feed-to-post/releases/latest/)
* Filtered Categories - [details](https://development.azurecurve.co.uk/classicpress-plugins/filtered-categories/) / [download](https://github.com/azurecurve/azrcrv-filtered-categories/releases/latest/)
* Flags - [details](https://development.azurecurve.co.uk/classicpress-plugins/flags/) / [download](https://github.com/azurecurve/azrcrv-flags/releases/latest/)
* Floating Featured Image - [details](https://development.azurecurve.co.uk/classicpress-plugins/floating-featured-image/) / [download](https://github.com/azurecurve/azrcrv-floating-featured-image/releases/latest/)
* Get GitHub File - [details](https://development.azurecurve.co.uk/classicpress-plugins/get-github-file/) / [download](https://github.com/azurecurve/azrcrv-get-github-file/releases/latest/)
* Icons - [details](https://development.azurecurve.co.uk/classicpress-plugins/icons/) / [download](https://github.com/azurecurve/azrcrv-icons/releases/latest/)
* Image Optimiser - [details](https://development.azurecurve.co.uk/classicpress-plugins/image-optimiser/) / [download](https://github.com/azurecurve/azrcrv-image-optimiser/releases/latest/)
* Images - [details](https://development.azurecurve.co.uk/classicpress-plugins/images/) / [download](https://github.com/azurecurve/azrcrv-images/releases/latest/)
* Insult Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/insult-generator/) / [download](https://github.com/azurecurve/azrcrv-insult-generator/releases/latest/)
* Load Admin CSS - [details](https://development.azurecurve.co.uk/classicpress-plugins/load-admin-css/) / [download](https://github.com/azurecurve/azrcrv-load-admin-css/releases/latest/)
* Loop Injection - [details](https://development.azurecurve.co.uk/classicpress-plugins/loop-injection/) / [download](https://github.com/azurecurve/azrcrv-loop-injection/releases/latest/)
* Lorem Ipsum Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/lorem-ipsum-generator/) / [download](https://github.com/azurecurve/azrcrv-lorem-ipsum-generator/releases/latest/)
* Maintenance Mode - [details](https://development.azurecurve.co.uk/classicpress-plugins/maintenance-mode/) / [download](https://github.com/azurecurve/azrcrv-maintenance-mode/releases/latest/)
* Markdown - [details](https://development.azurecurve.co.uk/classicpress-plugins/markdown/) / [download](https://github.com/azurecurve/azrcrv-markdown/releases/latest/)
* Nearby - [details](https://development.azurecurve.co.uk/classicpress-plugins/nearby/) / [download](https://github.com/azurecurve/azrcrv-nearby/releases/latest/)
* Page Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/page-index/) / [download](https://github.com/azurecurve/azrcrv-page-index/releases/latest/)
* Post Archive - [details](https://development.azurecurve.co.uk/classicpress-plugins/post-archive/) / [download](https://github.com/azurecurve/azrcrv-post-archive/releases/latest/)
* Quiz Engine - [details](https://development.azurecurve.co.uk/classicpress-plugins/quiz-engine/) / [download](https://github.com/azurecurve/azrcrv-quiz-engine/releases/latest/)
* Read GitHub File - [details](https://development.azurecurve.co.uk/classicpress-plugins/read-github-file/) / [download](https://github.com/azurecurve/azrcrv-read-github-file/releases/latest/)
* Redirect - [details](https://development.azurecurve.co.uk/classicpress-plugins/redirect/) / [download](https://github.com/azurecurve/azrcrv-redirect/releases/latest/)
* Remove Revisions - [details](https://development.azurecurve.co.uk/classicpress-plugins/remove-revisions/) / [download](https://github.com/azurecurve/azrcrv-remove-revisions/releases/latest/)
* RSS Feed - [details](https://development.azurecurve.co.uk/classicpress-plugins/rss-feed/) / [download](https://github.com/azurecurve/azrcrv-rss-feed/releases/latest/)
* RSS Suffix - [details](https://development.azurecurve.co.uk/classicpress-plugins/rss-suffix/) / [download](https://github.com/azurecurve/azrcrv-rss-suffix/releases/latest/)
* Series Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/series-index/) / [download](https://github.com/azurecurve/azrcrv-series-index/releases/latest/)
* Shortcodes in Comments - [details](https://development.azurecurve.co.uk/classicpress-plugins/shortcodes-in-comments/) / [download](https://github.com/azurecurve/azrcrv-shortcodes-in-comments/releases/latest/)
* Shortcodes in Widgets - [details](https://development.azurecurve.co.uk/classicpress-plugins/shortcodes-in-widgets/) / [download](https://github.com/azurecurve/azrcrv-shortcodes-in-widgets/releases/latest/)
* SMTP - [details](https://development.azurecurve.co.uk/classicpress-plugins/smtp/) / [download](https://github.com/azurecurve/azrcrv-smtp/releases/latest/)
* Snippets - [details](https://development.azurecurve.co.uk/classicpress-plugins/snippets/) / [download](https://github.com/azurecurve/azrcrv-snippets/releases/latest/)
* String Inspector - [details](https://development.azurecurve.co.uk/classicpress-plugins/string-inspector/) / [download](https://github.com/azurecurve/azrcrv-string-inspector/releases/latest/)
* Strong Password Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/strong-password-generator/) / [download](https://github.com/azurecurve/azrcrv-strong-password-generator/releases/latest/)
* Tag Cloud - [details](https://development.azurecurve.co.uk/classicpress-plugins/tag-cloud/) / [download](https://github.com/azurecurve/azrcrv-tag-cloud/releases/latest/)
* Taxonomy Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/taxonomy-index/) / [download](https://github.com/azurecurve/azrcrv-taxonomy-index/releases/latest/)
* Taxonomy Order - [details](https://development.azurecurve.co.uk/classicpress-plugins/taxonomy-order/) / [download](https://github.com/azurecurve/azrcrv-taxonomy-order/releases/latest/)
* Theme Switcher - [details](https://development.azurecurve.co.uk/classicpress-plugins/theme-switcher/) / [download](https://github.com/azurecurve/azrcrv-theme-switcher/releases/latest/)
* Timelines - [details](https://development.azurecurve.co.uk/classicpress-plugins/timelines) / [download](https://github.com/azurecurve/azrcrv-timelines/releases/latest/)
* Toggle Show/Hide - [details](https://development.azurecurve.co.uk/classicpress-plugins/toggle-showhide/) / [download](https://github.com/azurecurve/azrcrv-toggle-showhide/releases/latest/)
* Update Admin Menu - [details](https://development.azurecurve.co.uk/classicpress-plugins/update-admin-menu/) / [download](https://github.com/azurecurve/azrcrv-update-admin-menu/releases/latest/)
* URL Shortener - [details](https://development.azurecurve.co.uk/classicpress-plugins/url-shortener/) / [download](https://github.com/azurecurve/azrcrv-url-shortener/releases/latest/)
* Username Protection - [details](https://development.azurecurve.co.uk/classicpress-plugins/username-protection/) / [download](https://github.com/azurecurve/azrcrv-username-protection/releases/latest/)
* View Counter - [details](https://development.azurecurve.co.uk/classicpress-plugins/view-counter/) / [download](https://github.com/azurecurve/azrcrv-view-counter/releases/latest/)
* Widget Announcements - [details](https://development.azurecurve.co.uk/classicpress-plugins/widget-announcements/) / [download](https://github.com/azurecurve/azrcrv-widget-announcements/releases/latest/)
