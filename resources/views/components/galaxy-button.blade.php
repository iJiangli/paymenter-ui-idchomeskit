{{-- Adapted from cssbuttons-io / evil-monkey-41. See third_party/galaxy/manifest.json. --}}
@props(['type'=>'button','disabled'=>false])
@php($type=in_array($type,['button','submit','reset'],true)?$type:'button')
<button type="{{ $type }}" @disabled($disabled) {{ $attributes->class('idchomesui-galaxy-press') }}>
    <span class="idchomesui-galaxy-press__shadow" aria-hidden="true"></span>
    <span class="idchomesui-galaxy-press__edge" aria-hidden="true"></span>
    <span class="idchomesui-galaxy-press__front">{{ $slot }}</span>
</button>
