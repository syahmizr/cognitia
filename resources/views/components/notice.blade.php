{{-- One next-step notice as a row of a ruled list (the parent list draws the rules). --}}
@props(['notice'])

<div {{ $attributes->class('flex flex-wrap items-center gap-x-4 gap-y-3 py-4 sm:flex-nowrap') }}>
    <x-icon-circle :icon="$notice['icon']" :tone="$notice['tone']" />
    <p class="min-w-48 flex-1 text-base leading-snug text-ink-soft">{{ $notice['text'] }}</p>
    @if ($notice['url'])
        <flux:button :href="$notice['url']" size="sm" icon-trailing="chevron-right" wire:navigate class="shrink-0">{{ $notice['action'] }}</flux:button>
    @endif
</div>
