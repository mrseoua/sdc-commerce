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
