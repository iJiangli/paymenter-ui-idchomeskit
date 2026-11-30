{{-- Adapted from adamgiebl / blue-mole-92 and alexruix / cold-cat-38. --}}
@props(['variant'=>'aurora'])
@php($variant=in_array($variant,['aurora','rainbow'],true)?$variant:'aurora')
@if($variant==='aurora')
<div {{ $attributes->class('idchomesui-galaxy-aurora') }}>
    <div class="idchomesui-galaxy-aurora__content">{{ $slot }}</div>
    @for($i=0;$i<4;$i++)<div class="idchomesui-galaxy-aurora__blob" aria-hidden="true"></div>@endfor
</div>
@else
<div {{ $attributes->class('idchomesui-galaxy-rainbow') }}>{{ $slot }}</div>
@endif
