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
