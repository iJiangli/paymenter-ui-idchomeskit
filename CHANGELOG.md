# Changelog

All notable changes to IDC.Homes UI Kit for Paymenter are documented here.

## 0.4.0

- First real consumer: PVE connection management opts into the kit.
- Added `x-idchomesui::link` (href, variant, content slot) and
  `x-idchomesui::search-field` (id, label, native input attributes including
  `wire:*`, semantic label and clear control).
- Added the shadowmurphy / `Inputs/shadowmurphy_hard-warthog-73.html` MIT
  adaptation for the search field, recorded in `THIRD_PARTY_NOTICES.md`.
- Consumers must guard both extension boot and required component views;
  older or disabled kits use the consumer's original UI.
- Source published to `iJiangli/paymenter-ui-idchomeskit`.

## 0.3.0

- Added a source-verified, sandboxed 30-candidate selection catalog
  (20 admin + 10 front-end) at pinned Galaxy commit
  `adbd2adde0a299a3956ea288fb444ec01891ca41`.
- Catalog is reference-only: isolated opaque iframes with CSP, no scripts,
  no theme injection, not 30 production Blade components.

## 0.2.0

- Adapted four MIT Uiverse elements (press button, aurora/rainbow cards,
  pulse loader) with namespaced CSS, keyboard/disabled/reduced-motion support.

## 0.1.1

- Added host dark-class support scoped to the kit's own settings wrapper.

## 0.1.0

- Initial opt-in Blade components: button, badge, card, alert, empty-state,
  spinner, styles.
