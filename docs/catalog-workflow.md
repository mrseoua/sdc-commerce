# SDC catalog import v2 (staging)

Use GitHub main and the already configured host Cron. No new server, public write API, SSH steps for ordinary imports, or WooCommerce credentials in this repository.

The host wrapper runs scripts/deploy-theme.sh when main changes. That script lints and atomically updates the local CLI importer at /home/fv630979/sdc-dev.mrseo.com.ua/catalog-import.php. The existing wrapper then applies catalog/current.json when its content hash changes.

## Input contract

- categories: ordered list of slug, name, optional parent (earlier slug in list), description (safe HTML), seo {title, description}. Existing name/parent conflicts stop the batch rather than rename or move a category. Explicit category description/SEO fields are updated.
- products: list of sku, optional mode (create by default; update requires existing exact SKU; upsert creates a draft if absent). New records require name and categories. Existing updates change only supplied name, categories, description, short_description, attributes, images, SEO. Omitted fields remain as they were. Explicit categories replace membership; explicit images replace main/gallery links, not media files. Attributes merge by sanitized name; existing global attributes are not converted to local ones.
- images: ordered list of {url, alt}. First = main image; rest = gallery. Direct HTTPS 200 from sdc.ua, sdc.kr.ua, sdc-stroy.com.ua or exact www variants only. No redirects, credentials, nondefault port, arbitrary hosts, SVG or video. JPEG/PNG/WebP up to 8 MiB and 12 MP. Source authorization/ownership and matching SKU must be checked before committing. No invented product photos, specs or prices. Attachment reuse by SKU + source byte SHA256 + ALT. Source bytes are kept in WordPress media; no automatic WebP conversion of remote JPEG/PNG in this version. Local fixture references are restricted to the two synthetic SDC test SKUs.
- SEO title/description saved as _sdc_seo_title/_sdc_seo_description on products or terms. Theme fallback renders them when recognized external SEO plugins are absent. If a separate SEO plugin is later chosen, migrate/map these fields deliberately; do not create duplicate tags.
- No writes to prices, stock, existing publication status, orders, customers, users, or unrelated sites. New products are draft. No deletion and no automatic rollback. Existing simple products only; variable products, global filter attributes and translations need separate design.
- Maximum 100 categories, 100 products, 100 images, 6 images per product per manifest; operationally prefer small batches (10–25 images) on shared hosting. Do not include confidential data in this public repository. A partial failure may leave completed records/attachments. Inspect errors before retry; do not assume a failed batch was rolled back.

## Smoke test
The initial manifest updates existing synthetic SDC-TEST-001 and upserts SDC-TEST-MEDIA-002 as draft, with an approved conceptual fixture image, attributes, descriptions and SEO. The importer reads back affected fields and emits a fixture-only JSON receipt containing manifest digest, test IDs and test image URLs. GitHub Actions verifies the receipt and image bytes over HTTPS. A committed manifest is not proof of a successful live run. The receipt deliberately does not expose real catalog records. For a later live non-fixture batch, do not infer import success from the fixture workflow's skipped check.

Keep test fixtures out of real catalog manifests once verified; this does not delete them from WP. Real catalog import should follow inventory/URL mapping and verified manufacturer/1C data.
