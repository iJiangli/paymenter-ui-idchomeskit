<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>IDC.Homes UI Kit · {{ __('idchomesui::ui.preview') }}</title><x-idchomesui::styles /></head>
<body class="idchomesui-scope idchomesui-preview" data-idchomesui-theme="{{ $theme }}">
<main class="idchomesui-preview-main">
    <header class="idchomesui-preview-head">
        <div><x-idchomesui::badge>{{ \Paymenter\Extensions\Others\IdcHomesUiKit\IdcHomesUiKit::VERSION }} · {{ __('idchomesui::ui.preview') }}</x-idchomesui::badge><h1>IDC.Homes UI Kit for Paymenter</h1><p class="idchomesui-muted">{{ __('idchomesui::ui.subtitle') }}</p></div>
        <form method="get" action="{{ route('idchomesui.preview') }}" class="idchomesui-preview-controls">
            <label>{{ __('idchomesui::ui.language') }}<select class="idchomesui-preview-select" name="lang">@foreach(['en'=>'English','zh'=>'简体中文','zh-Jiang'=>'简体中文（Jiang）'] as $code=>$name)<option value="{{ $code }}" @selected(app()->getLocale()===$code)>{{ $name }}</option>@endforeach</select></label>
            <label>{{ __('idchomesui::ui.theme') }}<select class="idchomesui-preview-select" name="theme">@foreach(['auto','light','dark'] as $mode)<option value="{{ $mode }}" @selected($theme===$mode)>{{ __('idchomesui::ui.'.$mode) }}</option>@endforeach</select></label>
            <x-idchomesui::button variant="secondary" type="submit">{{ __('idchomesui::ui.apply') }}</x-idchomesui::button>
        </form>
    </header>
    <x-idchomesui::alert :title="__('idchomesui::ui.boundary_title')">{{ __('idchomesui::ui.boundary') }}</x-idchomesui::alert>
    <p><a class="idchomesui-button idchomesui-button--secondary" href="{{ route('idchomesui.candidates') }}">{{ __('idchomesui::ui.open_candidates') }} →</a></p>
    @include('idchomesui::galaxy-gallery')
    <div class="idchomesui-preview-grid">
        <x-idchomesui::card :title="__('idchomesui::ui.buttons')">
            <div class="idchomesui-row"><x-idchomesui::button>{{ __('idchomesui::ui.primary') }}</x-idchomesui::button><x-idchomesui::button variant="secondary">{{ __('idchomesui::ui.secondary') }}</x-idchomesui::button><x-idchomesui::button variant="danger">{{ __('idchomesui::ui.danger') }}</x-idchomesui::button><x-idchomesui::button disabled>{{ __('idchomesui::ui.disabled') }}</x-idchomesui::button></div>
            <p class="idchomesui-muted">{{ __('idchomesui::ui.demo_buttons') }}</p>
            <code class="idchomesui-preview-code">&lt;x-idchomesui::button variant="primary" type="submit"&gt;…&lt;/x-idchomesui::button&gt;</code>
        </x-idchomesui::card>
        <x-idchomesui::card :title="__('idchomesui::ui.badges')">
            <div class="idchomesui-row">@foreach(['neutral','success','warning','danger'] as $tone)<x-idchomesui::badge :tone="$tone">{{ __('idchomesui::ui.tone_'.$tone) }}</x-idchomesui::badge>@endforeach</div>
            <p class="idchomesui-muted">{{ __('idchomesui::ui.demo_states') }}</p><code class="idchomesui-preview-code">&lt;x-idchomesui::badge tone="success"&gt;…&lt;/x-idchomesui::badge&gt;</code>
        </x-idchomesui::card>
        <x-idchomesui::card :title="__('idchomesui::ui.cards')">
            <p>{{ __('idchomesui::ui.card_body') }}</p><code class="idchomesui-preview-code">&lt;x-idchomesui::card :title="$title"&gt;…&lt;/x-idchomesui::card&gt;</code>
            <x-slot:footer><span class="idchomesui-muted">{{ __('idchomesui::ui.card_footer') }}</span></x-slot:footer>
        </x-idchomesui::card>
        <x-idchomesui::card :title="__('idchomesui::ui.alerts')">
            <x-idchomesui::alert tone="warning" :title="__('idchomesui::ui.example')">{{ __('idchomesui::ui.alert_example') }}</x-idchomesui::alert><code class="idchomesui-preview-code">&lt;x-idchomesui::alert tone="warning"&gt;…&lt;/x-idchomesui::alert&gt;</code>
        </x-idchomesui::card>
        <x-idchomesui::card :title="__('idchomesui::ui.empty_states')">
            <x-idchomesui::empty-state>{{ __('idchomesui::ui.empty_body') }}<x-slot:action><x-idchomesui::button disabled>{{ __('idchomesui::ui.example_action') }}</x-idchomesui::button></x-slot:action></x-idchomesui::empty-state>
            <code class="idchomesui-preview-code">&lt;x-idchomesui::empty-state :title="$title"&gt;…&lt;/x-idchomesui::empty-state&gt;</code>
        </x-idchomesui::card>
        <x-idchomesui::card :title="__('idchomesui::ui.loaders')">
            <x-idchomesui::spinner /><p class="idchomesui-muted">{{ __('idchomesui::ui.loader_note') }}</p><code class="idchomesui-preview-code">&lt;x-idchomesui::spinner :label="$label" /&gt;</code>
        </x-idchomesui::card>
    </div>
    <footer class="idchomesui-preview-footer"><p>{{ __('idchomesui::ui.originals') }}</p><a href="/admin">{{ __('idchomesui::ui.back_admin') }}</a> · <a href="https://github.com/iJiangli/paymenter-ui-idchomeskit" target="_blank" rel="noopener noreferrer">GitHub</a></footer>
</main>
</body></html>
