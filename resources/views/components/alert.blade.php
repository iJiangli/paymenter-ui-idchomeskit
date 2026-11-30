@props(['tone'=>'neutral', 'title'=>null])
@php($tone=in_array($tone,['neutral','success','warning','danger'],true)?$tone:'neutral')
<div {{ $attributes->class(['idchomesui-alert','idchomesui-tone--'.$tone])->merge(['role'=>'status']) }}>
    @if($title)<strong class="idchomesui-alert__title">{{ $title }}</strong>@endif
    <div>{{ $slot }}</div>
</div>
