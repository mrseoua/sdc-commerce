# SDC — current status
Updated 2026-12-24. Previous storefront release V63, commit 58c36da0263e4c3bcf4098735eaffee307bb78ef (PR 38). Documentation changes do not increment storefront version.
## Confirmed
- V61 shared compact category grid; V62 shared header, hero, regional search and browser-local favorites merged.
- Regional SEO and continuous brand strip CI passed on V62.
- Staging deployment not confirmed. Prior live checks: HTTP 429, home directions differ, timeout waiting for budivelni-bloky, old V47 header HTML. See actions runs 49782652529, 49782652440, 49782652459, 49782652442. Diagnose before claiming fixed.
## Next
1. Verify deployed commit and reconcile live tests with V62 DOM.
2. Authorized initial CommerceML 2.03 export received from 1C UT Ukraine 2.3.17.1, platform 8.3.20.1674. Catalog and retail offers received; warehouse-level quantities and currency/tax rules still unconfirmed. No scheduled exchange or live endpoint configured.
3. Audit sample, map groups to SEO taxonomy and warehouses to regions; build idempotent importer with dry-run and rollback on staging.
4. Implement scheduled one-way exchange and price management; preserve manual SEO and price overrides. No orders or writes to 1C.
5. Enrich verified products using authorized sources; analyze search demand and migrate old URLs.
## Links
- https://www.sdc-dev.mrseo.com.ua/
- https://www.sdc-dev.mrseo.com.ua/kryvyi-rih/
- https://github.com/mrseoua/sdc-commerce/pull/36
Keep this file concise; update alongside substantial changes. No secrets or actual private catalog data in public repository.

## V63 KR navigation
Approved KR-only menu expansion on closed staging, gas concrete first after overview; existing page URLs retained. Grouped links preserve old cement, profiled sheet, picket fence and OSB pages. No products, prices or stock imported. V63 staging availability and CI require verification; actual source mapping and regional assortment remain pending.

## V64 KR menu presentation
Remove redundant overview row and panel; default to gas concrete on KR home, preserve current category on category pages. Material-specific inline SVG icons replace category tile photos only; original grid dimensions and logos unchanged. V63 regional CI passed; user screenshot confirms expanded staging menu. V64 live verification pending. No catalog or 1C changes.

## V65 KR material art
Solid isometric category illustrations on white, retaining V64 navigation and tile dimensions. Staging and visual acceptance pending.

## V66 KR catalogue presentation
Larger square category media; four desktop columns, three intermediate, two mobile; centered illustrations and consistent labels. Gas brand moved below grid. Expanded material art and optical fit. Live acceptance and runtime checks pending.

## V67 KR photo-first tiles
Five desktop columns, compact white cards, 12px image-to-label gap. Prefer existing category thumbnails and exact regional product photos, then existing repository raster art, then V66 category illustration when no distinct image exists. Full photographic coverage and staging appearance unverified.

## V68 KR catalogue photo replacement — development, not released
Compact 5-column white cards, 12px caption gap, local category packshots from existing SDC catalogues. Old editorial artwork and SVG fallback disabled in V68. Import normalizes and records original image provenance. Incremental staging publication is requested: use real photos where available and compact text links where missing; no old illustrations. Full photo coverage and visual acceptance remain pending.

## V69 — KR stable panel layout and photograph correction
All 20 panels tested on desktop 1440px and mobile 390px in local WordPress/Chromium, run 51640504252 passed including regional URLs and indexing. Identical panel left origin and width; fixed 110px media row and 12px caption gap. Original product packshots supplemented; wall and partition blocks use individually reviewed manufacturer images with source link; U-block corrected. 84 source records in manifest; 43 category photo gaps remain against fixture-derived list, excluding synthetic fixture. Full visual acceptance and live deployment unconfirmed.

## V70 — KR catalogue correction
Gas concrete separated from concrete, ceramic and cinder blocks in navigation and on the gas-concrete landing page. Existing regional URLs and taxonomy retained. 21 panels tested at desktop and mobile widths; regional SEO and menu test run 51646419354 passed. Five additional reviewed, licensed photographs added (89 source records); shared packshots and attribution on regional subcategory cards. 38 missing visible category photos in the audited fixture, excluding synthetic fixture; full photographic coverage and staging deployment not confirmed. No 1C or inventory changes.

## V71 — KR photographic coverage and catalogue lookup
Added six visually checked real photographs, registry now contains 95 source records. Shared exact-category photo lookup queries verified KR products beyond the original 120-product sample and caches results; regional subcategory cards use the same resolver. Preserved approved home design and V70 grouping. WordPress/Chromium regional regression 51649591251 passed, all 21 panels aligned on desktop/mobile; 32 displayed category photos still absent in fixture (excluding synthetic test categories). Full coverage is not achieved and live deployment has not been verified. Source photo candidates rejected for poor isolation or absent rights are not displayed.

## V72 — KR category visual completion
Six additional reviewed source photographs plus 26 distinct generic category illustrations installed; 127 registered assets total (101 photo-source records, 26 explicitly marked illustrations). The latter are category navigation artwork only, not actual product photos, and include generated packshots, crops of the approved category reference, and seven modeled material renders. No change to actual products, stock, URLs, or regional SEO. Preserved V70/V71 category grouping and fixed grid. Strict release check requires zero empty, broken or duplicate real-category images in the KR fixture; runtime test and live staging verification tracked separately. Temporary review files excluded from the release.

## V73 — clean category dropdown (2026-12-25)
Remove all separate manufacturer blocks, UDK banner, image notes and source details from the shared mega-menu. Preserve V72 tile geometry, category and product links, images, regional isolation and SEO. Move KR category image provenance to the local page footer; category-page credits and home brand strip remain intact. Runtime and live staging verification pending.

## Planned V74 — category/listing template (design direction approved 2026-12-25)
Approved reference: existing SDC header, breadcrumbs and category H1, horizontal quick SEO links, collapsible left filter sidebar, white product cards and orange details CTA. Mobile adaptation and real data required. Keep 21 KR directions as working baseline, extend actual product-type subcategories only where justified by CommerceML audit and search demand; attributes normally become facets, selected facets become SEO landings only after validation. The screenshot is illustrative; final category count, actual filters and product values remain unverified. Implementation, taxonomy changes and staging tests are pending. Documentation approval only; storefront release remains V73.

## V74 — KR gas concrete listing implementation (2026-12-25)
Approved category layout on gas root and four gas groups. Existing header, URLs and SEO preserved. Product cards use actual WC images only, price CTA «Дізнатися ціну» calls regional manager. Facets and quick buttons use explicit product attributes and offer states from a bounded listing (up to 120); absent price/attributes are not fabricated, no indexable facet URLs yet. Real assortment and staging deployment unverified.

## V75 — KR gas assortment preview (2026-12-25)
Nine source-backed public legacy SDC UDK catalogue references: five wall blocks, two partition blocks, two U-blocks. Staging-only fallback when a category has no confirmed local WC products; no fabricated stock, price, availability or 1C identity, no new WC records. Confirmed local WC products take priority. Filters/quick buttons use source dimensions and D400, count options and combine groups. Lintels lack a verified old-SDC SKU; remain empty pending real data. Images use exact known public product sources where available and explicitly labelled representative category photos otherwise; remote rendering not verified. Price range and SEO facet URLs pending validated regional prices and demand. V74 prior regression failed an outdated menu-art assertion; updated structural assertion and added stage preview/filter tests. Full 1C reconciliation and actual host verification pending.

## V76 — gas category image and deployed-page acceptance (2026-12-25)
V75 local WordPress/Chromium regional suite passed on branch (51781558143) and main (51781660001). Replace wrong packaging hero with existing reviewed category block image; correct 100 mm reference image. Add dedicated read-only live acceptance for all three populated gas groups: release marker, actual cards, density/thickness controls, noindex, filter interaction, desktop/mobile screenshots. Host deployment remains a distinct check; no change to catalogue identity, stock, prices or index gates.

## V77 — internal gas product detail views
Nine legacy gas catalogue reference cards now link to staging-only, allowlisted internal product-detail views using the approved V33 product layout, shared characteristics, price-inquiry, delivery and benefit components. Existing real WC items retain native permalinks; approved quote layout enabled for actual unpriced simple gas items with KR offers. No external card navigation, fake SKU, cart, warehouse offer or duplicated WC entity. Preview URLs noindex, unknown references 404; native product identity/import still awaits 1C reconciliation. Automated HTTP and browser checks added. V76 branch/main local suite succeeded; V76 live run 51785233654 observed HTTP 200, zero cards and no release marker; host verification of V77 remains pending.

## V78 — approved branded root gas category (2026-12-25)
Implement the approved screenshot composition on KR /gazobeton/: yellow UDK hero, layered reviewed category art, four horizontal real category links, quick filters with all/reset, sidebar, four-column desktop and two-column mobile product listing, product brand/attribute rows, sorting, UDK benefits, editorial section and FAQ. Reuse existing header, V77 internal links, category media and real data; no fictitious D500, 12-item count, official-dealer claim or stock/price. Child layouts and menu unchanged. Root-only CSS. Existing links and SEO gates preserved; temporary source-backed rows remain staging-only. Added root desktop/mobile checks and screenshots. V77 main regional suite passed; V77 live check failed. V78 CI and host acceptance pending.

## V79 — gas root hero and editorial content
Replace overlapping opaque packshots with nonoverlapping grid composition, shared multiply blend and no rectangular shadows; preserve yellow UDK sector. Expand Ukrainian root category editorial content with six sections, local commercial intent, safe calculation example and four real internal category links. No changes to menu, child design, product data, SEO metadata or index gates. V78 regional CI failed only the sort assertion (JSON-escaped Cyrillic); V79 parses the attribute before assertion and adds hero geometry/editorial checks. Live V78 check failed before deployment; user screenshot confirms some V78 layout is visible. V79 checks pending.

## V80 — KR gas root material calculator (2026-12-25)
Add responsive SDC calculator after product listing, before benefits. Geometric count for one wall thickness: total length/height or gross area, multiple openings, other excluded area, explicitly sized ordinary rectangular blocks, editable reserve and optional actual seam sizes/pallet quantity. No inferred stock, prices, glue rate or pallet quantities; U-blocks and lintels excluded from catalog presets. Show net area, wall volume, whole block count with/without reserve and actual order volume; optional whole-pallet count, copy and regional quote CTA. Preserve V79 SEO and staging gates. Unit and desktop/mobile interaction checks added. V79 main regional CI passed (51793406212); V79 live check failed. V80 checks/deployment tracked separately.

## V81 — approved compact gas calculator (2026-12-25)
Implement the approved compact two-column calculator: white left panel, official UDK logo, four main controls, graphite result with enlarged orange count and three prominent metrics, high-visibility orange submit with hover/active/focus and result confirmation. Default area entry blank; use zero seam to keep numerical example honest. Retain editable wall dimensions, openings, custom block sizes, independent joints, pallet count, copy, phone CTA and V80 pure formula. Extra controls collapsed. Responsive desktop/mobile checks and live acceptance updated. No change to other page sections, products or indexing. Host deployment and visual acceptance tracked separately.

## 2026-12-26 — V81 recovery audit
Main remains V81, commit 1c32e66a. User confirmed WooCommerce Coming Soon was enabled and switched visibility to active; afterwards reported older art/missing work. Re-run of live workflow 51800565294 confirmed server HTML V81 gas root with 9 cards and 8 quick controls, child counts 5/2/2. Browser visibility check still timed out at quick filters. Do not infer rollback from the screenshot alone. Added independent KR-specific live audit of asset bytes, release markers, menu coverage and browser errors; no database, design or index changes. V81 previous pallet test read a collapsed details panel; open it before asserting rendered metrics. Hosting recovery must be verified by actual browser, not by merge alone.

Recovery audit 51931275394 on 2026-12-26 returned HTTP 429 Security check on all seven static asset requests and all three browser navigations (KR home, gas root and wall blocks). This is an access/rate-limit blocker, not an observed old asset hash. The earlier HTTP-only rerun returned 200 with V81 markers and 9/5/2/2 cards. No server writes or rollback performed. Check staging cache, URL/region, and host checkout via its existing authorized deployment mechanism; keep noindex and do not disable security globally.
