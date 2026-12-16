# Stateart WordPress theme

## Search sitemaps

The canonical sitemap index is `https://stateart.pk/wp-sitemap.xml`; `/sitemap.xml` resolves to it. It contains the public WordPress pages and the theme's case-study sitemap provider. Submit the XML index to Search Console rather than individual case-study URLs.

The theme does not publish `/sitemap.rss`. Remove obsolete submissions of that retired feed from Search Console; a 404 there does not indicate a failure of the working XML sitemap.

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
