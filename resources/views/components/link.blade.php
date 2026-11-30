@props(['href'=>'#','variant'=>'primary'])
@php($variant=in_array($variant,['primary','secondary','danger'],true)?$variant:'primary')
<a href="{{ $href }}" {{ $attributes->class(['idchomesui-button','idchomesui-button--'.$variant]) }}>{{ $slot }}</a>
