# Stateart WordPress theme

## Search sitemaps

The canonical sitemap index is `https://stateart.pk/wp-sitemap.xml`; `/sitemap.xml` resolves to it. It contains the public WordPress pages and the theme's case-study sitemap provider. Submit the XML index to Search Console rather than individual case-study URLs.

The theme does not publish `/sitemap.rss`. Remove obsolete submissions of that retired feed from Search Console; a 404 there does not indicate a failure of the working XML sitemap.

## For AI agents

- `/llms.txt`, and Markdown for any page requested with `Accept: text/markdown` (`inc/markdown.php`; it adds one rule to `.htaccess` so LiteSpeed does not answer with cached HTML).
- Read-only MCP server at `/wp-json/stateart/v1/mcp`, described by `/.well-known/mcp/server-card.json` (`inc/mcp.php`). `assets/js/webmcp.js` registers the same tools in the browser, plus `request_quote`, which fills in the form but never sends it.
- `robots.txt` states content use in `STATEART_CONTENT_SIGNAL` (`inc/seo.php`).
- `/terms/` text is in `inc/terms.php`; text written in the page editor replaces it.

## Install
1. WordPress admin > Appearance > Themes > Add New > Upload Theme > choose `stateart.zip` > Install > Activate.
2. A blue notice appears: click **Import Stateart content**. This copies all projects, client logos and packages into the admin so you can edit them.
3. Settings > Reading: any setting works; the home page always uses this design.

## Where to edit what
| Section on the page | Where in admin |
|---|---|
| Hero headline, slideshow images | Appearance > Customize > Stateart homepage > 1–2. Hero |
| Ticker, intro headline and text | … > 4. Ticker and introduction |
| Six big service titles and their hover images | … > 5. Services |
| Portfolio cards (image, headline, pop-up) | **Projects** menu (featured image = picture, Order = position) |
| Big client name list | **Clients** menu: tick "Show in the big client list" |
| Scrolling logo rows | **Clients** menu: featured image = logo |
| Dark section: numbers, values, practices, industries | Customize > 9. Dark section |
| Logos heading, big number, slider quotes | Customize > 10–11 |
| Solutions headline and tab names | Customize > 12 |
| Package cards inside the tabs | **Packages** menu (choose the tab) |
| "Got a project in mind?" | Customize > 13 |
| Footer, email, addresses, Formspree form id | Customize > 14 |

Lists in the Customizer use one item per line; the dark-section rows use `Label | Value` (a number like `16+` counts up).
If the Projects, Clients or Packages menus are empty, the page shows the built-in Stateart content from `assets/data/defaults.json`.

Without a Formspree form id the brief form opens the visitor's email app.


## Lead tracking

Production uses the existing Google Analytics stream G-WDG86F2KY6. `call_click` and `whatsapp_click` measure contact intent, not connected calls or delivered messages. `quotation_start` measures the first interaction with a brief; `generate_lead` fires only after the server accepts a submission (CF7 `mail_sent` or the first-party brief endpoint's `ok: true`). Failed, spam, CAPTCHA and mail-app fallback attempts are not leads. Mark `generate_lead` as a GA4 key event; keep contact clicks separate.

The shared tracker runs on English and Urdu pages and the calculator. It sends no form values, phone numbers, message text, link queries or URL fragments. Local and Vercel hosts do not send these production events. Embedded calculators reuse the parent's tag; the standalone calculator loads the existing stream. WordPress continues to use its existing Google tag.

Run `node tests/lead-tracking.test.cjs` to verify privacy, duplicate prevention, host gating and accepted/failed form-response handling without sending requests. Google Analytics reporting access is separate from the Search Console connector.

## Content-only WordPress editing

Code-backed pages expose their existing text, images, FAQ answers and links in the **Stateart page content — design protected** panel on the WordPress page editor. The regular Gutenberg body remains additional content only where its existing template renders it. Content overrides do not expose public layout, CSS, typography or animation controls.

`stateart_editor_pages` maps canonical paths to native WordPress page/post IDs. Run `stateart_editor_sync(true)` once for initial registration; `stateart_editor_sync_daily` maintains discovery afterward. Initial registration preserves existing post content, suppresses redundant IndexNow submissions for already-public URLs, and prevents menu auto-add. Newly registered virtual helper pages are excluded from the native pages sitemap because their existing provider owns those URLs.

Per-page edits are stored in `_stateart_editor_values`; generated `_stateart_editor_fields` describe the editable values. Warm the registered public pages after initial setup to populate their field definitions. Publishing/updating uses the existing automatic IndexNow plugin; submission is not an indexing guarantee. Keep keys and private migration reports out of this repository and deployment.
