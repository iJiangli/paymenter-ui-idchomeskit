{{-- Adapted from shadowmurphy / hard-warthog-73; pinned in the Galaxy catalog manifest. --}}
@props(['label'=>null,'id'=>null])
@php($id=$id??'idchomesui-search-'.\Illuminate\Support\Str::random(8))
<div class="idchomesui-search"><label class="idchomesui-search__label" for="{{ $id }}">{{ $label??__('idchomesui::ui.search') }}</label><div class="idchomesui-search__control"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10" cy="10" r="6"/><path d="m15 15 5 5"/></svg><input type="search" id="{{ $id }}" {{ $attributes->class('idchomesui-search__input') }}></div></div>
