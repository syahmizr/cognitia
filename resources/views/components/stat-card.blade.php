@props(['label', 'value', 'icon' => null, 'href' => null])

@php($tag = $href ? 'a' : 'div')

<{{ $tag }} @if ($href) href="{{ $href }}" wire:navigate @endif {{ $attributes->class('block rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900'.($href ? ' transition hover:border-zinc-300 hover:bg-zinc-50 dark:hover:border-zinc-600 dark:hover:bg-zinc-800' : '')) }}>
    <div class="flex items-center justify-between gap-3">
        <flux:text class="text-sm">{{ $label }}</flux:text>

        @if ($icon)
            <flux:icon :name="$icon" variant="outline" class="size-5 text-zinc-400" />
        @endif
    </div>

    <div class="mt-2 text-2xl font-semibold text-zinc-900 dark:text-white">{{ $value }}</div>

    @if ($slot->isNotEmpty())
        <div class="mt-1">{{ $slot }}</div>
    @endif
</{{ $tag }}>
