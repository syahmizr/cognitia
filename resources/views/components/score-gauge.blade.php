{{--
    Where an M-CHAT-R total score sits on the published bands (low 0 to 2, medium 3 to 7, high 8 to 20).
    The bands come from the M-CHAT-R/F algorithm; this only draws them. Status colours: green, amber, muted red.
--}}
@props(['score', 'compact' => false])

@php($score = max(0, min(20, (int) $score)))

<div {{ $attributes }} role="img" aria-label="{{ __('Score :score on a scale of 0 to 20. Low risk 0 to 2, medium risk 3 to 7, high risk 8 to 20.', ['score' => $score]) }}">
    <div @class(['relative flex gap-0.5', 'h-1.5' => $compact, 'h-3' => ! $compact])>
        <div class="h-full rounded-s-full bg-dot-low" style="width: {{ round(3 / 21 * 100, 2) }}%"></div>
        <div class="h-full bg-dot-med" style="width: {{ round(5 / 21 * 100, 2) }}%"></div>
        <div class="h-full rounded-e-full bg-dot-high/80" style="width: {{ round(13 / 21 * 100, 2) }}%"></div>
        <span @class([
            'c-marker-in absolute top-1/2 -translate-x-1/2 -translate-y-1/2 rounded-full border-surface bg-ink',
            'size-3 border-2' => $compact,
            'size-5 border-[3px]' => ! $compact,
        ]) style="left: {{ round(($score + 0.5) / 21 * 100, 2) }}%"></span>
    </div>

    @unless ($compact)
        <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1.5" aria-hidden="true">
            <x-status tone="low" :label="__('Low 0 to 2')" />
            <x-status tone="med" :label="__('Medium 3 to 7')" />
            <x-status tone="high" :label="__('High 8 to 20')" />
        </div>
    @endunless
</div>
