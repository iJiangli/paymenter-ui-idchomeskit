@props(['label'=>null])
<span {{ $attributes->class('idchomesui-loading')->merge(['role'=>'status']) }}>
    <span class="idchomesui-spinner" aria-hidden="true"></span><span>{{ $label??__('idchomesui::ui.loading') }}</span>
</span>
