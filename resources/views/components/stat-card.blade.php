{{-- A figure and its label, parted from its siblings by a hairline. `icon` and `tone` are accepted for older call sites but not drawn. --}}
@props(['label', 'value', 'icon' => null, 'href' => null, 'tone' => 'teal'])

@php($tag = $href ? 'a' : 'div')

<{{ $tag }} @if ($href) href="{{ $href }}" wire:navigate @endif {{ $attributes->class(['group block border-t border-ink pt-3', 'transition-colors hover:border-signal' => $href]) }}>
    <span class="block text-sm text-ink-muted whitespace-nowrap">{{ $label }}</span>
    <span class="mt-1 block font-display text-3xl font-bold tracking-[-0.03em] text-ink tabular-nums">{{ $value }}</span>

    @if ($slot->isNotEmpty())
        <span class="mt-1 block text-sm text-ink-muted">{{ $slot }}</span>
    @endif
</{{ $tag }}>
