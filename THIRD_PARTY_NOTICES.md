# Third-party component register

Version 0.2.0 adapts four elements from [uiverse-io/galaxy](https://github.com/uiverse-io/galaxy), pinned to `adbd2adde0a299a3956ea288fb444ec01891ca41`.

- **press-button** — cssbuttons-io — [pinned source](https://github.com/uiverse-io/galaxy/blob/adbd2adde0a299a3956ea288fb444ec01891ca41/Buttons/cssbuttons-io_evil-monkey-41.html).
- **aurora-card** — adamgiebl — [pinned source](https://github.com/uiverse-io/galaxy/blob/adbd2adde0a299a3956ea288fb444ec01891ca41/Cards/adamgiebl_blue-mole-92.html).
- **rainbow-card** — alexruix — [pinned source](https://github.com/uiverse-io/galaxy/blob/adbd2adde0a299a3956ea288fb444ec01891ca41/Cards/alexruix_cold-cat-38.html).
- **pulse-loader** — adamgiebl — [pinned source](https://github.com/uiverse-io/galaxy/blob/adbd2adde0a299a3956ea288fb444ec01891ca41/loaders/adamgiebl_thin-lionfish-5.html).

Upstream: MIT, Copyright (c) 2023 Uiverse.io. Full license: `third_party/galaxy/LICENSE`. Exact source snapshots and SHA256 checksums: `third_party/galaxy/originals/` and `third_party/galaxy/manifest.json`. These snapshots are inert reference text and are not loaded in the browser.

Adaptations namespace CSS selectors, variables and animations; expose Blade slots/attributes; add keyboard/disabled/reduced-motion behavior; and adjust layout and contrast for the host. Local framing and integration styles are original. No external scripts, remote fonts, runtime fetches or business actions were imported.

Original 0.1.x core components remain under this repository LICENSE. Host dependencies retain their own licenses. Future imports must add pinned source, author, hash and license records.

## 0.3.0 candidate catalog

The selection catalog adds 30 source-verified candidates at the same pinned Galaxy commit. They are isolated reference previews, not 30 packaged production components. Original snapshots and per-file SHA256 records are in third_party/galaxy/catalog-originals/ and catalog-manifest.json. The upstream MIT license above covers these snapshots; author/source links are visible per candidate. One candidate overlaps the four packaged adaptations. User report verification claims are not adopted as our own browser results.

## Packaged search field (0.4.0)

The search-field Blade component adapts shadowmurphy / Inputs/shadowmurphy_hard-warthog-73.html at the pinned Galaxy commit. Exact source and SHA256 are already stored as candidate A08 in catalog-manifest.json and catalog-originals/. Added semantic label, search input, attribute forwarding, scalable width, theme variables, focus indicator and reduced-motion support. MIT notice remains in third_party/galaxy/LICENSE.
