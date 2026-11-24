{{--
    A screening result as a small coloured dot and a word. No box, no icon: the colour sits in the dot,
    and the word repeats the meaning so colour is never the only signal.
    Pass a RiskLevel (or its value) as `risk`, or a `tone` of low|med|high with your own label.
--}}
@props(['risk' => null, 'tone' => null, 'label' => null])

@php
    $risk = $risk instanceof \App\Enums\RiskLevel ? $risk : \App\Enums\RiskLevel::tryFrom((string) $risk);

    $tone ??= match ($risk) {
        \App\Enums\RiskLevel::Low => 'low',
        \App\Enums\RiskLevel::Medium => 'med',
        \App\Enums\RiskLevel::High => 'high',
        default => null,
    };
@endphp

<span {{ $attributes->class(['c-status', 'c-status-'.$tone => $tone]) }}>{{ $label ?? $risk?->label() ?? $slot }}</span>
