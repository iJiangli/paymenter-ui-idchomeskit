@props(['variant'=>'primary', 'type'=>'button', 'disabled'=>false])
@php
    $variant=in_array($variant,['primary','secondary','danger'],true)?$variant:'primary';
    $type=in_array($type,['button','submit','reset'],true)?$type:'button';
@endphp
<button type="{{ $type }}" @disabled($disabled) {{ $attributes->class(['idchomesui-button','idchomesui-button--'.$variant]) }}>{{ $slot }}</button>
