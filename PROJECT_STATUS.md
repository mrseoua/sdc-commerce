# SDC — current status
Updated 2026-12-24. Latest storefront release V62, commit 8e5f7ac39776d35beed9024cd74ee9fcd16448d3 (PR 36). Documentation changes do not increment storefront version.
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
