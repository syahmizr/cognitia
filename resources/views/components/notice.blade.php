@props(['notice'])

@php
    $edge = match ($notice['tone']) {
        'amber' => 'before:bg-warning',
        'rose', 'red' => 'before:bg-danger',
        'teal' => 'before:bg-accent',
        default => 'before:bg-line-strong',
    };
@endphp

<div {{ $attributes->class([
    'relative flex flex-wrap items-center gap-3 overflow-hidden rounded-xl border border-line bg-surface py-3 ps-4 pe-3 shadow-xs sm:flex-nowrap',
    'before:absolute before:inset-y-0 before:start-0 before:w-[3px]',
    $edge,
]) }}>
    <x-notice-icon :tone="$notice['tone']" :icon="$notice['icon']" />
    <p class="min-w-48 flex-1 text-sm leading-snug text-ink-soft">{{ $notice['text'] }}</p>
    @if ($notice['url'])
        <flux:button :href="$notice['url']" size="sm" icon-trailing="arrow-right" wire:navigate>{{ $notice['action'] }}</flux:button>
    @endif
</div>
