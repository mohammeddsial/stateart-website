# Stateart Smart Estimator

One React and TypeScript tool serves all 26 production services at `/calculator/` and `/urdu/calculator/`. The old `/estimator-preview/` export now forwards validated bookmarks and old shared configurations. Keep both paths available for installed clients. Existing service links, embeds and short-lived WhatsApp references use the calculator path.

## Build and test

Use Node 24. Run `npm ci`, `npm run build`, `npm run check` and `node --experimental-strip-types --test lib/*.test.mjs`. The build generates the calculator bundle in the WordPress theme and the preview compatibility page in `out/`. Publish the calculator assets with the accompanying theme changes. Only deploy the static export from `out/` to the preview path.

From the theme root, run `php tests/wa-estimator.php`, `php tests/wa-delivery.php`, `node tests/estimator-handoff.cjs` and `node tests/wa-locale.cjs`. The browser checks use a local Playwright module and intercept network requests. Never send customer messages as tests.

## Pricing and privacy

WordPress Quotation Rates supplies published PKR base prices via the read-only quotation-rates endpoint. Only General printing uses its per-copy rate. For a specific print product the app requests selling totals from print-estimate for the matching published specification and quantity. Unmatched or offline jobs retain clearly labelled samples. Service extras, stock changes and separate design work require confirmation. Never add sample charges to published estimates or put private production margins in the bundle. Display no tax until Stateart confirms the service schedule.

The admin preview can use a draft service price as a sample. Draft amounts stay out of shared summaries. Published prices are fetched without browser storage, credentials or referrers and refreshed on reconnect and periodically. Only product IDs, catalogue options, designs and copies enter print lookups. Publishing or withdrawing a profile takes effect on reload. The current box model covers six finished faces only.

The specification print view excludes contact data, chat tokens and pricing. Request order opens the existing WordPress contact form for review. A WhatsApp receipt requires the customer's opt-in and a valid chat reference.

For sheet pricing, each active minimum makes another press option eligible per design. Compare the full run including setup, stock, waste, sides and discounted impressions. Choose the lowest base in paisa before adding common extras and tax. A tie favors the highest eligible minimum. Area and fixed pricing still use the highest qualifying volume tier. If an upcoming discount lowers the total, the comparison offers that quantity without changing the order.
