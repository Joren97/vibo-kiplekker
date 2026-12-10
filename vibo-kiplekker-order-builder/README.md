# VIBO Kiplekker Order Builder v0.4.1

Install the ZIP as a WordPress plugin, activate WooCommerce, and put `[vibo_order_builder]` on the ordering page. Exclude that page from full-page caching.

## Products
- Variable products in category `menus`: Halve kip (20 EUR), Kindermenu (15 EUR), Veggie menu (18 EUR). Set prices in WooCommerce, not in code.
- Global attribute `saus` with explicit variations `appelmoes`, `dillesaus`, `champignonsaus`, `pepersaus`.
- Simple dessert products in category `desserts`.

## Flow
Select menu, select sauce, add one unit, repeat or proceed to desserts. Dessert-only orders are supported. Review the native cart and proceed to WooCommerce checkout. Existing cart contents are retained. The server-rendered flow uses POST/redirect/GET and WooCommerce sessions.

## Checkout boundary
This plugin does not implement order type, shift selection, capacity management, checkout fields or event order metadata. Configure order type and shifts separately in WooCommerce checkout. Capacity is monitored manually. The plugin does not require classic checkout or block Checkout Blocks. Compatibility of any separate checkout extension must be verified independently.

Upgrading from v0.4.0 removes its checkout hooks and administration screen. Existing saved order metadata and settings are not deleted. Replace the old plugin directory rather than merging files.

## Testing
Test menu variations, repeated additions, dessert-only orders, removal, refresh, totals, empty cart rejection and native checkout with the chosen checkout configuration. PHP and JavaScript syntax checks are not a substitute for live integration testing. Sequential form replay protection exists; concurrent duplicate submissions remain unverified.

## v0.4.2 — JavaScript experiment

Same PHP handlers and WooCommerce configuration as v0.4.1. JavaScript intercepts stepper forms, follows the existing POST/redirect/GET flow with fetch, and replaces the stepper markup with the server-rendered result (including refreshed session tokens). Checkout uses normal navigation. No JavaScript means normal form navigation. Exclude the ordering page from page caching. On an uncertain network response, reload rather than replaying a cart mutation. Use one shortcode instance per page. This is an experimental comparison build, not a production release. Live WooCommerce/browser integration must be tested. No capacity, shift or checkout fields are included.
