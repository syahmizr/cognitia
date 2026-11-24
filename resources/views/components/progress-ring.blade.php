{{-- A ring that fills to show progress. The slot sits in the middle (usually the number). --}}
@props(['value' => 0, 'max' => 100, 'size' => 'size-28', 'label' => null])

@php($percent = $max > 0 ? (int) max(0, min(100, round($value / $max * 100))) : 0)

<div {{ $attributes->class(['relative shrink-0', $size]) }} role="img" aria-label="{{ $label ?? __(':percent% complete', ['percent' => $percent]) }}">
    <svg viewBox="0 0 36 36" class="size-full -rotate-90" aria-hidden="true">
        <circle cx="18" cy="18" r="15.5" fill="none" class="stroke-surface-sunken" stroke-width="3.5" />
        @if ($percent > 0)
            <circle cx="18" cy="18" r="15.5" fill="none" class="c-ring-draw stroke-signal" stroke-width="3.5" stroke-linecap="round"
                pathLength="100" stroke-dasharray="100" stroke-dashoffset="{{ 100 - $percent }}" />
        @endif
    </svg>
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
        {{ $slot }}
    </div>
</div>
