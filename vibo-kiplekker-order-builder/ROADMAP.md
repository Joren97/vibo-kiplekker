# VIBO Kiplekker Order Builder roadmap

## Scope
PHP WordPress plugin, Dutch UI, native WooCommerce products, stock, cart, totals, checkout and payments. No side dishes, hardcoded prices or dessert IDs. Order type and shifts are configured separately in checkout, outside this plugin. Capacity is monitored manually; do not implement capacity management or custom checkout fields.

## Phases 1-3: implemented
- Shortcode, scoped CSS and optional vanilla JavaScript.
- Dynamic WooCommerce product retrieval and native cart integration.
- Variable menus with explicit sauce variations; one unit per add; repeat menu loop; optional desserts including dessert-only orders; removal and total; native checkout redirect.

## Phase 4: revised scope
- [x] Start directly at menu selection.
- [x] Remove custom checkout fields, shift administration, capacity checks and checkout restrictions.
- [ ] Verify server-side validation and concurrent duplicate submission behavior.
- [ ] Verify session behavior after successful checkout and cart expiry.
- [ ] Test live WooCommerce integration, including the separately configured checkout.

## Phase 5: production
- [ ] Match event website styling and test mobile accessibility.
- [ ] Determine kitchen reporting requirements using native order data and any separately configured checkout metadata.
- [ ] Test successful, failed and cancelled payments and stock behavior.
- [ ] Prepare deployment and rollback instructions.

Preserve existing cart contents unless explicitly removed. Validate mutations server-side. Do not introduce a Node server or external database. Test on staging before accepting live orders.

## Experimental v0.4.2
Compare asynchronous step navigation against v0.4.1. Test guest sessions, cart totals, errors, mobile navigation, refresh, checkout and disabled JavaScript. Keep checkout configuration outside this plugin.
