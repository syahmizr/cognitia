@props([
    'items' => [],
    'max' => null,
    'label' => '',
    'unit' => '',
    'bands' => [],
    'height' => 'h-48',
])

{{--
    Single-series vertical bar chart (one hue, so no legend; the heading names the series).
    Each bar has a hover/focus tooltip, a 2px gap between bars, a rounded data end and a
    recessive baseline. Optional horizontal reference bands (e.g. score thresholds) are
    drawn as dashed lines with text labels. A visually hidden table carries the same data.

    $items: array<int, array{label: string, value: int|float, detail?: string}>
    $bands: array<int, array{value: int|float, label: string}>
--}}

@php
    $maximum = $max ?? max(1, collect($items)->max('value') ?? 1);
@endphp

<figure {{ $attributes->class('w-full') }}>
    @if ($items === [])
        <div class="flex {{ $height }} items-center justify-center rounded-lg border border-dashed border-line text-sm text-ink-muted">
            {{ __('No data yet') }}
        </div>
    @else
        <div class="relative {{ $height }}" role="img" aria-label="{{ $label }}">
            @foreach ($bands as $band)
                <div class="pointer-events-none absolute inset-x-0 border-t border-dashed border-line-strong"
                    style="bottom: {{ round($band['value'] / $maximum * 100, 2) }}%">
                    <span class="absolute -top-2.5 right-0 rounded bg-surface px-1 text-[11px] leading-none text-ink-muted">{{ $band['label'] }}</span>
                </div>
            @endforeach

            <div class="absolute inset-0 flex items-end gap-1.5 border-b border-line-strong">
                @foreach ($items as $index => $item)
                    <div class="group relative flex h-full flex-1 items-end justify-center outline-none" tabindex="0" x-data="{ open: false }"
                        @mouseenter="open = true" @mouseleave="open = false" @focus="open = true" @blur="open = false">
                        <div class="w-full max-w-12 rounded-t-md bg-linear-to-t from-teal-700 to-teal-500 transition-all duration-300 group-hover:from-teal-600 group-hover:to-teal-400 group-focus:ring-2 group-focus:ring-accent/40 dark:from-teal-500 dark:to-teal-300"
                            style="height: {{ max(1.5, round($item['value'] / $maximum * 100, 2)) }}%"></div>

                        <div x-show="open" x-cloak x-transition.opacity
                            class="pointer-events-none absolute bottom-full z-10 mb-2 w-max max-w-48 rounded-lg bg-zinc-900 px-2.5 py-1.5 text-xs text-white shadow-lg dark:bg-zinc-100 dark:text-zinc-900">
                            <div class="font-semibold">{{ $item['value'] }}{{ $unit }}</div>
                            <div>{{ $item['label'] }}</div>
                            @isset($item['detail'])
                                <div class="opacity-75">{{ $item['detail'] }}</div>
                            @endisset
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-2 flex gap-1.5 text-[11px] text-ink-muted">
            @foreach ($items as $item)
                <div class="flex-1 truncate text-center" title="{{ $item['label'] }}">{{ count($items) <= 8 ? $item['label'] : '' }}</div>
            @endforeach
        </div>

        <table class="sr-only">
            <caption>{{ $label }}</caption>
            <tbody>
                @foreach ($items as $item)
                    <tr><th scope="row">{{ $item['label'] }}</th><td>{{ $item['value'] }}{{ $unit }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @endif
</figure>
