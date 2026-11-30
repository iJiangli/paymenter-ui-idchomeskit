@props(['tone'=>'neutral'])
@php($tone=in_array($tone,['neutral','success','warning','danger'],true)?$tone:'neutral')
<span {{ $attributes->class(['idchomesui-badge','idchomesui-tone--'.$tone]) }}>{{ $slot }}</span>
