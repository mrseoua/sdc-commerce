# SDC Commerce development

- WordPress + WooCommerce; PHP 8.3 target. Keep custom code in `themes/sdc-premium/` and `plugins/`.
- Do not modify WordPress or WooCommerce core. Use hooks, public APIs and supported templates.
- Develop and test on staging only. Never deploy to a production domain or touch unrelated sites without explicit approval.
- Ukrainian is the default storefront language; make strings translatable for Russian. Keep shared product identity separate from translations and regional offers.
- Preserve existing public URLs during migration where practical; do not change canonical, hreflang, redirects or indexability in bulk without a reviewed plan.
- Do not invent product specifications, prices, stock or delivery promises. Use verified source data; keep SEO content separate from stock and price synchronization.
- Never commit secrets, customer data, production database exports, private business data or unlicensed assets. Public repository: keep examples synthetic. Use narrowly scoped deployment credentials stored outside source code.
- Validate and sanitize inputs, check capabilities and escape output. Require authentication and appropriate permissions for write endpoints.
- Keep the theme lightweight, responsive and accessible; support reduced motion. Prefer progressive enhancement.
- Test PHP syntax and key store flows before deploying. Deploy only explicitly managed theme/plugin directories; never overwrite wp-config.php, uploads, databases, or another site's files.

## Economical development and continuity
- Start each task with PROJECT_STATUS.md, latest main commit, relevant DECISIONS_LOG.md entries and only necessary source files. Project knowledge files are background, not current deployment evidence.
- Keep one scoped PR per logical task; reuse existing components, make minimal diffs, avoid speculative redesigns and image generation unless requested.
- Use deterministic scripts for bulk catalog imports, matching, validation, parsing and scheduled synchronization; AI for architecture and ambiguous cases only.
- Update PROJECT_STATUS.md and DECISIONS_LOG.md in the same PR for substantial changes. Report commit, tests, actual staging verification and blockers separately.
- Preserve V62 graphite/orange design, regional independence, one WooCommerce product identity, existing URLs and SEO gates.
- 1C/BAS integration is strictly one-way into SDC: assortment, groups, prices, warehouses, stock. No order export, reservation writeback or other writes to 1C. Use least-privilege read/export access. Protect SEO fields and manual site price overrides. No live integration until sample data and access are verified.
- Never skip security, data integrity or SEO tests to save usage. Do not treat a merged commit as a verified deployment.

- V73: keep mega-menu panels free of separate brand logos, image notes and source-credit blocks. Preserve licensed-image attribution outside the dropdown and the independent homepage brand strip.

- Approved category/listing design (2026-12-25): existing header, breadcrumbs/H1, horizontal SEO quick links, left collapsible filters, white real-product grid and orange details CTA; responsive mobile controls. Keep the mega-menu clean. Do not create deeper taxonomy for ordinary attributes or index every facet; validate real regional assortment and search demand. See DECISIONS_LOG.md. No fabricated values from the schematic reference.

- V74 gas listing CTA «Дізнатися ціну» calls regional manager; use real product media and attributes, preserve shared header and regional SEO.

- V75: old KR public product references are staging-only read-only quote previews, not verified WC/1C records. No fake warehouse offers or automatic duplicate SKU creation. Reconcile actual source identities before importing.

- V77: source-backed gas product references open internal SDC detail previews using approved PDP components; keep native WC permalinks for confirmed products. No legacy storefront links from product cards, no fake inventory or duplicate entities, noindex closed staging previews only.

- V78: KR gas root follows approved UDK yellow/graphite/orange landing composition, four desktop product columns, actual facet counts, working links and controls. Do not copy fictional facts from the approved visual reference.

- V79: gas root hero packshots use separate non-overlapping grid cells, no rectangular shadows; expanded crawlable Ukrainian SEO content below intro. Preserve V78/V77 behavior and existing metadata.

- V80: gas calculator uses explicit geometry, validated numeric inputs, no inferred pallet/price/adhesive data, no structural engineering claim; keep root layout and SEO unchanged and cover calculations with deterministic tests.

- V81: approved compact gas calculator with enlarged type and highlighted orange calculate button; keep V80 geometry and advanced controls, never hardcode illustrative results.
