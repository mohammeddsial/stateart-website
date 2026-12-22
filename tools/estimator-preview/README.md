# Stateart estimator preview

The estimator and calculator share React, TypeScript, navigation, install controls, service picker, quote link and design tokens. The estimator is a Next.js and Tailwind demo with all 26 Stateart services in six groups, plus business cards as a printing option. Use ?tab= followed by a service slug for a direct link. The existing WordPress calculator handles official WhatsApp sessions. Run with Node 24 and npm.

1. Run `npm ci` and `npm run dev`.
2. Open http://localhost:3000/estimator-preview/ and choose Estimator or Rate manager.
3. Run `node --test lib/*.test.mjs` for calculation tests and `npm run build` for a typed static export.
4. Serve only the contents of `out/` under `/estimator-preview/`. The same build compiles the React calculator separately into the theme’s `assets/calculator/app.js`, `app.css` and `wordmark.svg`. Deploy those with the calculator HTML, service worker, print CSS and PHP asset routes. Run `npm run build:calculator` for a calculator-only build. The WordPress endpoints, pricing adapters and language routes remain in place.

All pricing data in this bundle is fictional or supplied for illustration. Never place private costs, credentials or customer data in the mock JSON. Anyone can inspect the demonstration data. Publish to preview saves only in the current browser's local storage. A shared URL contains the chosen specification and uses the recipient's copy of the rates. The PDF is generated locally. The WhatsApp links open a draft and require manual sending.

## Pricing conventions

The selected quantity chooses the press tier. The double-sided run fee uses parent sheets per thousand. Single-sided press runs use half the rate in this example. A 23 × 36 inch parent sheet allows rotation and 3 mm bleed per edge. Waste applies to the number of sheets, rounded up. Stock markup is applied to stock only. This demo does not model gripper losses, machine minimums, mixed imposition, delivery or proof approval.

At the sample A4 flyer settings the 180 parent sheets cost PKR 8,262 including stock markup, the setup costs 4,500 and the run costs 1,116. Matte finishing adds 2,500. An illustrative 18% tax adds 2,948.04 and the total is 19,326.04. The seven-day validity is an example.

## Design

The customer form uses Stateart's navy, CMY ink strip and Jost Light headline with Arial controls on a 4 px spacing grid. The illustrated service picker is the main visual cue. Price changes use a polite live region. Short transitions respect reduced motion. The receipt moves to the bottom drawer on narrow viewports.

## Before live pricing

Use authenticated admin access, server-side rate calculations, approved material and tax schedules, revision checks, immutable quote snapshots and revocable quote links. The demo cannot accept payments or issue binding orders.
