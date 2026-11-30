# IDC.Homes UI Kit working agreement

- Product: IDC.Homes UI Kit for Paymenter. Internal extension: IdcHomesUiKit.
- Blade namespace: idchomesui. Prefix all CSS classes, variables, animations, routes and translation keys consistently.
- Opt-in presentation only. Do not register financial events, migrations, jobs, billing hooks, PVE actions, global style injection or automatic theme replacement.
- Keep component APIs compatible with HTML attributes, Livewire wire:* and accessible keyboard behavior. Buttons default to type=button.
- Maintain en / zh / zh-Jiang translations. Do not override the site's global locale; preview-only language selection is request scoped.
- Preserve LICENSE. Record every imported third-party component, source commit and license in THIRD_PARTY_NOTICES.md. Core components are original. Galaxy adaptations are identified in the third-party register; preserve their upstream MIT notice and pinned source snapshots.
- Test rendering, attribute forwarding, authorization, scoping and disabled extension behavior using a matching Paymenter installation. Never use financial/VM actions for UI tests.
- Backup before replacing deployed files. Record framework/HTTP/browser validation separately in docs/STATUS.md.
- No credentials, site configurations, storage files, databases, dependencies or build outputs in Git. Do not publish or push without user authorization.
