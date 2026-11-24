{{-- A slim progress bar with an accessible value. `tone` picks the fill: screening (default), done or plum. --}}
@props(['value' => 0, 'max' => 100, 'label' => null, 'tone' => 'screening'])

@php
    $percent = $max > 0 ? max(0, min(100, round($value / $max * 100, 1))) : 0;
    $fill = match ($tone) {
        'done', 'green' => 'bg-signal',
        'plum', 'ink' => 'bg-primary',
        default => 'bg-screen',
    };
@endphp

<div {{ $attributes->class('h-2 overflow-hidden rounded-full bg-surface-sunken') }} role="progressbar" aria-valuemin="0" aria-valuemax="{{ $max }}" aria-valuenow="{{ $value }}" @if ($label) aria-label="{{ $label }}" @endif>
    <div class="c-bar-grow h-full rounded-full {{ $fill }}" style="width: {{ $percent }}%"></div>
</div>
