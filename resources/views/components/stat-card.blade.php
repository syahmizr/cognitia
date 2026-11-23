@props(['label', 'value', 'icon' => null, 'href' => null, 'tone' => 'teal'])

@php($tag = $href ? 'a' : 'div')

<{{ $tag }} @if ($href) href="{{ $href }}" wire:navigate @endif {{ $attributes->class(['group relative block p-5', $href ? 'c-card-link' : 'c-card']) }}>
    <div class="flex items-start justify-between gap-3">
        <span class="text-sm font-medium text-ink-muted">{{ $label }}</span>

        @if ($icon)
            <x-notice-icon :tone="$tone" :icon="$icon" size="sm" />
        @endif
    </div>

    <div class="mt-3 font-display text-[1.625rem] font-semibold leading-tight tracking-tight text-ink">{{ $value }}</div>

    @if ($slot->isNotEmpty())
        <div class="mt-1.5 text-xs text-ink-muted">{{ $slot }}</div>
    @endif

    @if ($href)
        <flux:icon.arrow-up-right variant="micro" class="absolute bottom-5 end-5 text-ink-muted opacity-0 transition group-hover:opacity-100" />
    @endif
</{{ $tag }}>
