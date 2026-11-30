@props(['title'=>null])
<section {{ $attributes->class('idchomesui-card') }}>
    @if($title)<header class="idchomesui-card__header"><h2>{{ $title }}</h2></header>@endif
    <div class="idchomesui-card__body">{{ $slot }}</div>
    @isset($footer)<footer class="idchomesui-card__footer">{{ $footer }}</footer>@endisset
</section>
