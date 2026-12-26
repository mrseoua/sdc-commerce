# SDC — decisions log
## 2026-12-21 — economical development
One scoped PR per logical task; read status and relevant code only; automate repetitive processing and tests; keep status and decisions current. No unnecessary image generation or redesign. Security, data integrity and SEO checks remain mandatory.
## Confirmed architecture
- One domain, WooCommerce catalog and product identity; independent regional storefronts with warehouse-specific offers. Multi-category and single-direction layouts supported.
- 1C/BAS strictly one-way to SDC: assortment, groups, prices, stock, warehouses. No order export, reservation writeback or other writes. Actual stock owned by 1C. Site price overrides are planned, not implemented. External identity based on source and GUID/variant; code as SKU only after uniqueness checks.
- SEO taxonomy independent of accounting groups; preserve URLs, manual SEO and regional indexability gates. No fabricated data.
- V45 shared menu; V47 graphite/orange logo and header; V49–50 continuous brand strip; V51 full-width hero; V52 Latin URLs; V53 regional SEO gates; V54 regional modes; V55–60 KR catalog and UDK groups; V61 Epicentr-inspired tile grid; V62 full reference header and first screen. Preserve approved design.
- Staging first; production requires explicit approval. Merged code is not proof of deployment.
Append dated decisions when requirements change; distinguish proposals from confirmed decisions.

## 2026-12-24 — catalogue and publication
KR only: preserve approved tile menu, gas concrete first; expand agreed directions, retain gypsum, paint and stove materials. Keep original regional URLs; group existing leaf links in presentation. Preserve all exported records; positive stock is not a publication requirement. Confirm order-on-request availability independently. No source catalogue or private data in public GitHub. New pages on closed staging remain subject to existing SEO gates. No changes to 1C other than the authorized one-time export configuration.

## V64 — KR menu presentation
Remove redundant building materials overview, gas concrete first. Preserve tile geometry and gaps, use graphite/orange material icons, retain brand logos and actual product photos. No national or other regional menu changes.

## V65 — KR material art
Replace V64 outline tile icons with solid material-specific isometric illustrations on white. Keep menu, URLs, layout, product images and brand logos unchanged.

## V66 — KR tile sizing
User requested larger squares and illustrations, differentiated categories and consistent dropdown alignment. Preserve regional URLs, menu order, product images and SEO; KR-only visual changes.

## V67 — KR compact photo-first menu
Approved reference: white cards, smaller tiles, centered labels with more separation. Preserve SDC branding and existing navigation; no invented product photographs or assortment. Existing raster art and SVG remain temporary fallbacks until verified photos are available.

## V68 — KR real photographs
V67 visual rejected: do not mix SVG icons, editorial banners or wall photos with packshots. Use individually matched actual product images from SDC's existing catalogues, normalize to white, preserve navigation, region and SEO. For incremental staging only, retain accessible text links for missing images, never synthetic product imagery. Full photo coverage is still required for final acceptance.

## V69 — uniform KR menu alignment
Use one full-width left-aligned panel grid, fixed media and caption rows, stable scrollbar; five desktop and two mobile columns. Never substitute packaging, wall scenes or a drawing for the requested object photo. Keep all category links and SEO gates. Record the remaining photography gaps separately; no claim of full coverage.

## V70 — KR material grouping and shared photo registry
Keep only gas-concrete products in the gas-concrete menu panel; use a separate building-blocks navigation group without changing existing URLs or inventing pages. Reuse reviewed photographs on regional category cards. Accept externally sourced photos only with recorded commercial-use license, attribution and visual review. Preserve approved grid and regional SEO; do not claim photographic completion while verified photos are missing.

## V71 — photographic coverage
Use actual category-specific local product photography beyond the bounded initial menu product sample when an approved packshot is unavailable. Preserve the source registry and attribution; never substitute synthetic artwork or an unrelated product to conceal a gap. Cache exact-category lookup and preserve regional product isolation. Six additional reviewed photographs installed; full coverage remains an acceptance requirement.

## V72 — full visual coverage for staging review
Following the request to complete and publish for inspection, use generic material illustrations only for the 26 categories without suitable sourced photographs, with explicit provenance in the registry and a visible illustrative-image note on the relevant panels. These are not photographs of specific products; keep real product images and data untouched. Preserve the V70/V71 menu layout and regional SEO. Require zero empty, broken or duplicate category images before merging; verify actual staging separately.

## V73 — category-only menu (2026-12-25)
User requested removal of the UDK banner, explanatory/photo-source blocks and manufacturers from the dropdown. Apply to the shared mega-menu; preserve manufacturer data and the separate homepage brand strip. Keep licensed-image attribution and illustrative-image disclosure in the KR footer outside the dropdown, and retain existing regional category-page attribution. Do not change tile geometry or URLs.

## 2026-12-25 — regional category page layout approval (planned V74)
Anton approved the category-page layout shown in the chat reference for «Стіновий газобетон»: retain the existing SDC storefront header (do not copy the simplified sketch header), breadcrumbs, prominent H1, compact horizontal quick SEO links above the listing, left sidebar with collapsible relevant filters, and white product cards with actual product photo, name, verified price/availability where available and orange «Детальніше» CTA. Desktop uses a sidebar and product grid; mobile requires an accessible filter control and responsive grid. Preserve the existing mega-menu, regional URLs, indexing gates and one WooCommerce product identity. The example D400/D500 and thickness links and illustrated products are schematic, not confirmed SKU or demand data. Current 21 KR navigation directions remain the working baseline; audit the CommerceML assortment (including confirmed order-on-request items) and search demand before declaring the tree complete. Create deeper categories only for distinct product types with useful navigation; attributes such as dimensions, density, colour, brand and grade belong primarily in filters. Promote selected facets to stable indexable SEO landing URLs only after demand, regional assortment, content and canonical/indexing review. No design implementation or new taxonomy is authorized by this documentation-only approval.

## V74 — gas concrete visual design and price inquiry
Approved refined SDC mockup with «Дізнатися ціну». Implement on KR gas root and four gas groups with real product data and regional manager phone. Existing category art substitutes for mockup hero, no fake product photos, prices or facet values. Quick filters are client-side controls, not indexable SEO landings until demand and assortment review. Price range awaits verified regional price source.

## V75 — source-backed gas catalogue preview
Use public sdc.kr.ua gas product references for nine real UDK products as an explicitly closed-staging, quote-only fallback in empty gas categories; no production activation, fake warehouse data, duplicate WooCommerce entities or prices. Use actual source dimensions and manufacturer density; do not add D500/200 mm or lintels without a matching SDC product. Real WC records take priority. Reconcile legacy article and source URL to 1C external identity before import. Quick filters are client-side UX and no indexable facet pages yet.

## V76 — acceptance must inspect deployed page
Use category-specific block imagery rather than packaging in gas hero. Add release marker and independent live browser checks for populated gas categories and filters. Do not declare hosting updated from local CI or a merged commit. Keep staging-only preview and noindex safeguards.

## V77 — gas product cards stay on SDC 2.0
User rejected links back to the legacy site. Use the approved existing V33 product-detail layout for all nine source-backed staging references with local query URLs, real photos/specs, price phone CTA, delivery, benefits and related sizes. Do not create WooCommerce products without identity reconciliation. Confirmed WC products retain their canonical native URLs. Temporary preview pages stay noindex and on closed staging; do not index or migrate them as permanent product URLs.

## V78 — approved root gas visual reference
User approved the 2026-12-25 rendered reference for /kryvyi-rih/gazobeton/ and requested exact implementation. Match the reference's layout and colors with existing SDC header, large yellow UDK panel and gas block art, four subcategory tiles, horizontal quick filters, sidebar and four product columns, benefits, article and FAQ. Use verified data only; example counts and D500 are not facts; no official-distributor or stock claims. Preserve source attribution, regional URLs, noindex gates and V77 product links. Do not alter child layouts or mega-menu.

## V79 — gas hero visual refinement and SEO copy
User rejected overlapping white photo rectangles and asked for more SEO content below the approved V78 intro. Retain verified category art, eliminate rectangular shadow/overlap, maintain UDK branding and existing layout. Add useful Ukrainian category copy about product types, choice, price, quantity, installation and local delivery with internal links; do not invent availability or technical promises. Keep manual WP content and index gates.

## V80 — reliable gas calculator
User requested stylish accurate calculator on KR gas root. Use geometric estimate only (one thickness per calculation), subtract openings and non-block areas, optional user-specified horizontal/vertical joints, configurable 5% initial reserve (not manufacturer norm), round final theoretical amount upward. Actual order volume based on whole blocks; pallets only when user enters known packing count. Presets only from explicit ordinary block sizes in current listing, never U-block or lintel. Manual dimensions allowed. No engineering load, stock, price or adhesive assumptions. Reuse SDC colors and existing phone CTA; preserve content, navigation and indexability.

## V81 — compact calculator reference approved
Use the approved 2026-12-25 compact visual: larger typography, white left area and graphite right result, orange output/CTA, UDK logo. Bright button shadow plus hover, pressed, keyboard focus and visible successful calculation feedback. Area is default; detailed inputs remain accessible. A common joint input sets both joints; independent values are available under extra settings. Never hardcode the example result or incorrectly pair 2 mm seams with 525 blocks: V80 arithmetic remains unchanged.

## 2026-12-26 — preserve V81 during staging recovery
Do not restore an older database or theme over V81 merely because WooCommerce Coming Soon appeared. Distinguish national versus KR storefront, stale assets, caches, and actual server checkout. Audit live KR HTML and asset bytes; keep noindex and existing data. No redesign or invented availability in recovery.
