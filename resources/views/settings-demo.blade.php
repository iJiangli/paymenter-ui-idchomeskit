<x-idchomesui::styles />
<div class="idchomesui-scope idchomesui-settings" data-idchomesui-theme="host">
    <x-idchomesui::card title="IDC.Homes UI Kit for Paymenter">
        <div class="idchomesui-row">
            <x-idchomesui::badge tone="success">{{ __('idchomesui::ui.components_loaded') }}</x-idchomesui::badge>
            <span class="idchomesui-style-check idchomesui-badge idchomesui-tone--success" hidden aria-hidden="true">{{ __('idchomesui::ui.styles_loaded') }}</span>
            <span class="idchomesui-muted">v{{ \Paymenter\Extensions\Others\IdcHomesUiKit\IdcHomesUiKit::VERSION }}</span>
        </div>
        <p>{{ __('idchomesui::ui.boundary') }}</p>
        <p class="idchomesui-muted">{{ __('idchomesui::ui.live_example') }}</p>
        <div class="idchomesui-row">
            <a class="idchomesui-button" href="{{ route('idchomesui.preview') }}">{{ __('idchomesui::ui.open_preview') }} →</a>
            <a class="idchomesui-button idchomesui-button--secondary" href="{{ route('idchomesui.candidates') }}">{{ __('idchomesui::ui.open_candidates') }} →</a>
            <x-idchomesui::button variant="secondary" disabled>{{ __('idchomesui::ui.disabled_example') }}</x-idchomesui::button>
        </div>
        @include('idchomesui::galaxy-gallery')
        <x-slot:footer><a href="https://github.com/iJiangli/paymenter-ui-idchomeskit" target="_blank" rel="noopener noreferrer">GitHub · iJiangli/paymenter-ui-idchomeskit</a></x-slot:footer>
    </x-idchomesui::card>
</div>
