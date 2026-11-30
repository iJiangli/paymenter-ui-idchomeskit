@props(['title'=>null])
<div {{ $attributes->class('idchomesui-empty') }}>
    <svg class="idchomesui-empty__icon" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="5" width="18" height="15" rx="3"/><path d="M3 10h5l2 3h4l2-3h5M8 5V3h8v2"/></svg>
    <h3>{{ $title??__('idchomesui::ui.empty_title') }}</h3>
    <div class="idchomesui-muted">{{ $slot }}</div>
    @isset($action)<div class="idchomesui-empty__action">{{ $action }}</div>@endisset
</div>
