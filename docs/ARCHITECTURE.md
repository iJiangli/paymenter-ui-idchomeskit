# Architecture and boundaries

The repository root is a Paymenter `other` extension. Install its runtime files into `extensions/Others/IdcHomesUiKit/`. The host discovers `Paymenter\Extensions\Others\IdcHomesUiKit\IdcHomesUiKit` using its native extension mechanism.

Boot registers a view namespace, anonymous Blade component namespace, translation namespace, one fixed public CSS asset route and one authenticated, extension-policy-protected preview route. No table migrations, jobs, business events, model observers, financial hooks or global CSS injection are registered. No PVE dependency is required.

`<x-idchomesui::styles />` emits one local stylesheet link per render. Components only style their own prefixed classes. Consumers opt into the `idchomesui-scope` wrapper and theme tokens. There is no Tailwind runtime, build tool, remote font, CDN, React, Vue or JavaScript dependency.

Disabling the extension stops its boot registration on subsequent fresh requests. Existing server route/view caches must be cleared after enabling/disabling, as with deployment. Consumers must check `app()->bound('idchomesui.booted')` and render their original UI when the extension is disabled. This fallback belongs to each consumer; the kit cannot rewrite third-party theme templates automatically.

For long-running application processes, reload the relevant application process after changing enabled extensions. Do not restart payment workers merely to preview UI.

Preview language/theme selection is GET-only, validated and request scoped; it does not change the site-wide language or save browser settings. The preview uses the existing admin extension-view policy. Its sample buttons do not initiate business actions.

Anonymous component attributes preserve `wire:*`, `aria-*`, `data-*` and caller classes. A button defaults to `type=button`; real forms must request `type=submit`. The kit never invents loading completion or successful business results. Trusted application templates supply slots; render untrusted text with Blade escaping.

Compatibility target is the actual test site's Laravel/Blade and Filament host. UI styles do not replace Filament's field rendering, validation or modal lifecycle. Further host versions and themes require their own verification.
