{{-- Adapted from adamgiebl / thin-lionfish-5. --}}
@props(['label'=>null])
<div {{ $attributes->class('idchomesui-galaxy-loading')->merge(['role'=>'status']) }}>
    <div class="idchomesui-galaxy-dots" aria-hidden="true">@for($i=0;$i<5;$i++)<span class="idchomesui-galaxy-dot"></span>@endfor</div>
    <span>{{ $label??__('idchomesui::ui.loading') }}</span>
</div>
