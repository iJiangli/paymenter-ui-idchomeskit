# IDC.Homes UI Kit for Paymenter

Independent, opt-in Blade UI components for Paymenter themes and modules.

**Status:** 0.4.0. The kit does not control orders, invoices, payments, balances, services or virtual machines. It does not automatically restyle existing pages.

## Naming

- Repository: paymenter-ui-idchomeskit
- Extension: IdcHomesUiKit (type: other)
- Blade / translations: idchomesui
- CSS / variables / animations: idchomesui- / --idchomesui- / idchomesui-

## Install

1. Back up any existing IdcHomesUiKit extension before replacing it.
2. Copy IdcHomesUiKit.php and resources/ into extensions/Others/IdcHomesUiKit/. Include LICENSE and THIRD_PARTY_NOTICES.md with distributed packages. Keep the case of the directory and PHP filename.
3. Use Paymenter's native **Extensions → Available Extensions** to install IDC.Homes UI Kit for Paymenter, then enable it. It is not a server or payment-gateway module.
4. Clear stale view/route caches through your normal application deployment procedure. Do not change billing workers, cron jobs or financial configuration.
5. Open /idchomesui/preview while signed in with the existing admin extension-view permission, or follow the preview link in extension settings.

The root of this repository is the extension source, not a complete Paymenter installation. No Composer or npm dependencies are bundled. Check the host version before production use.

## Usage

Load the stylesheet once in the page head, and wrap the consuming region:

~~~blade
@if(app()->bound('idchomesui.booted'))
    <x-idchomesui::styles />
    <div class="idchomesui-scope" data-idchomesui-theme="auto">
        <x-idchomesui::button type="submit" wire:loading.attr="disabled">
            {{ __('Save') }}
        </x-idchomesui::button>
    </div>
@else
    {{-- Keep the original consumer UI here. --}}
    <button type="submit">{{ __('Save') }}</button>
@endif
~~~

Use light, dark or auto for data-idchomesui-theme. Preview options do not change global site preferences. Components preserve native HTML, wire:*, aria-* and data-* attributes. They are presentation components; the calling module owns validation, authorization, loading state and all actions.

| Component | Props / slots |
|---|---|
| x-idchomesui::button | variant=primary/secondary/danger; type=button/submit/reset; disabled; body slot |
| x-idchomesui::badge | tone=neutral/success/warning/danger; body slot |
| x-idchomesui::card | title; body and optional footer slots |
| x-idchomesui::alert | tone; title; body slot; role defaults to status |
| x-idchomesui::empty-state | title; body and optional action slots |
| x-idchomesui::galaxy-button | 3D press button; type, disabled, body slot |
| x-idchomesui::galaxy-card | variant=aurora/rainbow; body slot |
| x-idchomesui::galaxy-loader | label; loading animation only |
| x-idchomesui::spinner | label; role defaults to status; reduced-motion support |
| x-idchomesui::link | href; variant; content slot; presentation-only anchor |
| x-idchomesui::search-field | id; label; native input attributes including wire:*; semantic label and clear control |

A button defaults to type=button to prevent unintended submissions. No component reports success by itself. Use escaped Blade output for untrusted text.

## Verification

Against a matching test installation:

~~~sh
IDCHOMESUI_APP_ROOT=/path/to/paymenter IDCHOMESUI_ADMIN_ID=1 php tests/framework.php
~~~

The test account must already have admin.extensions.viewAny. Checks render components and read native authorization; they do not create financial records or operate VMs. Runtime verification results and limitations are recorded in docs/STATUS.md. Test mobile, keyboard navigation, themes and your consumer's Livewire flows before broadly adopting the kit.

## Uiverse and licensing

Core components are original. The packaged Uiverse adaptations and the candidate catalog are documented with pinned sources, authors and licenses in THIRD_PARTY_NOTICES.md. No runtime fetching of third-party components.

Own code: MIT, see LICENSE. Host dependencies retain their own licenses. See docs/ARCHITECTURE.md for isolation and disable/fallback behavior.

## Build an installation archive

Run scripts/package.ps1 in PowerShell. The generated output/artifacts/IdcHomesUiKit-0.4.0.zip contains only runtime files, README and license notices, with POSIX ZIP paths for Linux compatibility. A SHA256 sidecar is generated. The current test host's native extension upload service was exercised with an earlier archive; the 0.4.0 package is pending fresh host upload verification.

## Candidate selection catalog (0.3.0)

Open /idchomesui/candidates as an administrator with extension-view permission, or follow Browse 30 candidates from extension settings or the packaged-component preview. There are 20 original admin proposals and 10 front-end proposals. Search/filter by context, type and selection level. Report descriptions retain their original Chinese; the catalog shell supports en/zh/zh-Jiang.

These are source-verified, sandboxed references. They are not automatically applied to a theme and are not 30 ready-to-use Blade components. Each iframe has an empty sandbox and its own restrictive CSP. Component scripts, submissions and external resources are blocked. Only our own local filtering script runs in the parent. Original unprefixed selectors remain inside opaque frames; production adoption still requires idchomesui naming and normal compatibility/accessibility work.

Reviewed corrections include hover-spinner buttons, simulated download success, indefinite loading bars, a rotating-dot loader misnamed success feedback, a decorative pattern misnamed alert, a menu icon with no menu behavior, and generic information cards. There is no complete table, modal, pagination or select implementation in this selection.

Rebuild from the local selection report using scripts/import_catalog.py with a separately fetched pinned-upstream JSON map. The builder does not execute the report. Offline isolation/provenance checks: python tests/catalog_security.py. Filter logic checks: node tests/catalog_filters.mjs. Host rendering and permission checks: IDCHOMESUI_APP_ROOT=/path/to/paymenter php tests/catalog.php.

## 0.4.0 real consumer

PVE connection management now opts into the kit. New APIs: x-idchomesui::link (href, variant, content) and x-idchomesui::search-field (id, label, native input attributes). Search retains semantic labels and wire:* attributes. A consuming page must guard both extension boot and the required component views; older or disabled kits use the consumer’s original page.
