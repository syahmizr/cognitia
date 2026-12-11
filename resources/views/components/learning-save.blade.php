{{-- A bookmark toggle for a public Learning Hub item (topic, resource, activity or word). --}}
@props(['type', 'key', 'title', 'url'])

@php
    $item = ['type' => $type, 'key' => $key, 'title' => $title, 'url' => $url];
@endphp

<button type="button" data-read-skip
    x-data="{ item: @js($item) }"
    x-on:click="$store.learning.toggleSaved(item)"
    x-bind:aria-pressed="$store.learning.has('saved', item.type, item.key) ? 'true' : 'false'"
    {{ $attributes->class('inline-flex min-h-10 items-center gap-1.5 rounded-full bg-surface px-3.5 text-sm font-medium text-ink shadow-xs hover:bg-surface-muted aria-pressed:bg-primary aria-pressed:text-on-primary') }}>
    <flux:icon.bookmark variant="micro" class="size-4" aria-hidden="true" />
    <span x-text="$store.learning.has('saved', item.type, item.key) ? @js(__('Saved')) : @js(__('Save'))">{{ __('Save') }}</span>
</button>
