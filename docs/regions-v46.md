# SDC V46 — national catalog and regional foundation

## Implemented
- Existing national category and product URLs are unchanged. Default selector is "Вся Україна"; stored kr/dn choices are migrated client-side.
- WooCommerce → Регіони та склади: configurable city IDs, labels, phone numbers, enabled state; warehouse IDs, parent region, label, address, manager email, enabled state. Disable rather than reuse IDs. Multiple warehouses can belong to a city.
- Product edit → Запаси: explicit warehouse assignment, reference price and stock, local/request state. Unassigned is unknown, not zero stock. No price or stock overriding in V46.
- Region selection persists in localStorage, updates existing phone links, displays product-specific offer state only when explicitly assigned to enabled warehouse. Classic checkout posts a validated selected region into order meta; this is customer preference, not a warehouse allocation. Blocks checkout not integrated.
- Staging/localhost noindex only: clearly labelled Vinnytsia preview, showing planned gas concrete direction and unknown actual availability. No warehouse, inventory, price, address, or manager fabricated. Preview city cannot be stored as a real order region.
- Existing national navigation stays visible. No local landing URLs, redirects, country-level geo targeting or automatic IP redirect.

## Remaining before commercial launch
1. Populate real regions and warehouses with SDC-approved contacts, assortment, data sources, and policies; reconcile current inventory units.
2. Implement server-authoritative offer selection, cart repricing and validation, multi-warehouse fulfillment, price snapshots and order allocation; verify regional stock reservation. Handle both classic and Store API checkout before enabling production.
3. Manager routing only after confirmed warehouse allocation, test delivery notification and status workflow with sandbox recipients. Current payment/order protections unchanged.
4. Regional landing pages only for real services and available assortment; validate existing URL migration and SEO architecture first. National product canonicals remain one per SKU; local inventory feeds after pricing and stock integration.
5. Move regional persistence to a versioned integration plugin if changing storefront theme; do not duplicate WooCommerce product records.
