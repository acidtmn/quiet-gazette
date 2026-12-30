# Quiet Gazette

A free classic WordPress theme for local newspapers, independent magazines and community blogs. Put one lead story and four shorter headlines at the top of the page, then let readers catch up in chronological order.

**[Download Quiet Gazette 1.2.0](https://github.com/acidtmn/quiet-gazette/releases/download/v1.2.0/quiet-gazette-1.2.0.zip)** · [SHA-256](https://github.com/acidtmn/quiet-gazette/releases/download/v1.2.0/quiet-gazette-1.2.0.zip.sha256) · [Releases](https://github.com/acidtmn/quiet-gazette/releases) · [Report an issue](https://github.com/acidtmn/quiet-gazette/issues)

![Quiet Gazette front page with a lighthouse feature, four shorter stories and a headline ticker](screenshot.jpg)

## How the front page works

Choose the latest five stories or a single lead category. The main feed skips the stories already in the lead grid, including on the next page. Choose between 6 and 24 stories per page. A separate posts page keeps the full chronology. If you use a static front page, its content appears above the news grid.

- Readers can scroll the headline strip at their own pace, browse sections and authors, and return to the feed from an article.
- Write in the WordPress block editor. Text-only stories, galleries, tables, quotations and threaded comments use standard WordPress content.
- Search suggestions use your site's public REST endpoint. The ordinary search form also works with JavaScript disabled.
- English is the source language. Russian is bundled. The theme uses local system fonts and requires no plugins, activation or account.

## Block editing in 1.2.0

Open **Patterns → Quiet Gazette** in the inserter for a short news item, an interview or a community timetable. Each uses core blocks. Under **Styles**, try **Story lead** on a paragraph, **Interview** on a quote, **Timetable** on a table or **News brief** on a group. The wide and full alignments stay inside the available column on article pages.

**Appearance → Widgets → News sidebar** accepts additional blocks below the existing story and section lists. The Customizer offers a header image and a background around the newspaper on wide screens. Site templates remain PHP templates.

[View a page with all three patterns on desktop](docs/images/patterns-desktop.png) · [View the same page on mobile](docs/images/patterns-mobile.png)

## Screenshots

| Front page on a phone | Reading a story | Section navigation |
| --- | --- | --- |
| ![Mobile newspaper with lead story and news ticker](docs/images/home-mobile.webp) | ![Headline, author and photograph on a phone](docs/images/article-mobile.webp) | ![Expanded navigation and nested style guide links](docs/images/menu-mobile.webp) |

[Article](docs/images/article-desktop.webp) · [Search suggestions](docs/images/search-desktop.webp) · [Gallery](docs/images/blocks-desktop.webp) · [Customizer](docs/images/settings-desktop.webp) · [Social profiles](docs/images/profiles-desktop.webp)

## Install

Requires WordPress 6.6 or later and PHP 8.2 or later. This is a classic PHP theme with block editor support.

1. Download **quiet-gazette-1.2.0.zip** from the release assets. The automatic GitHub source archives also contain development files.
2. Go to **Appearance → Themes → Add New Theme → Upload Theme**, upload the ZIP and activate Quiet Gazette.
3. Add your site title and logo in **Appearance → Customize → Site Identity**. Set the accent in **Colors**.
4. Under **Quiet Gazette**, select a lead category, choose the feed length and decide which homepage sections to display.
5. Publish posts and assign the **Primary menu** and **Footer menu** in **Appearance → Menus**.

The screenshots use a fictional publication called *Quiet Gazette*, eight stories per page and the accent `#9b3928`. Activation does not import articles, images or settings.

## Social profiles and RSS

Open **Appearance → Customize → Social profiles** and enter the full public address of each account. Empty fields stay hidden. You can link to Facebook, Instagram, YouTube, X, Threads, Bluesky, Mastodon, LinkedIn, TikTok, Pinterest, Reddit, WhatsApp, Discord, Telegram, VK and MAX. RSS is a separate toggle in **Quiet Gazette**.

![Channel chooser with 16 profile links and RSS](docs/images/channels-desktop.webp)

The links work without third-party scripts or embedded widgets. When there are more than two destinations, the top bar links to the complete list below the feed or in the footer. Readers can reach the list without JavaScript.

## Upgrading or switching

Keep the folder name `quiet-gazette` when updating. Back up your site first and use a child theme for template changes.

Coming from [Tihaya Lenta](https://github.com/acidtmn/tihaya-lenta)? WordPress treats Quiet Gazette as a separate theme. Install it alongside the previous theme on a staging site. Your posts and pages stay in WordPress. Check your logo, menu assignments, accent, channels, lead category and Additional CSS before switching. Keep the old theme installed until you have verified the new layout.

## Development

Clone this repository into a local WordPress installation under `wp-content/themes/quiet-gazette`. To build a clean ZIP and checksum, run `python scripts/build-release.py` with Python 3.10 or later. The output is in `dist/`. See [Contributing](CONTRIBUTING.md) for checks and localization.

## Credits and license

Created by [Kirill Aleksandrov](https://kodalexandrova.ru). Distributed under [GPL-2.0-or-later](LICENSE). Free for personal and commercial use under the license.

The newspaper, bylines and stories shown here are fictional. Photographs are from the [WordPress Photo Directory](https://wordpress.org/photos/license/) under CC0. See [photo credits](docs/photography.md) and the [theme documentation](readme.txt).
