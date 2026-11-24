{{--
    An icon in a soft tinted circle. The tint helps people recognise the kind of thing at a glance
    (teal: screening or done, sand: observations, sky: appointments and help, rose: needs action);
    it is always shown next to a word, never on its own.
--}}
@props(['icon', 'tone' => 'paper', 'size' => 'md', 'variant' => null])

@php
    $toneClasses = match ($tone) {
        'teal', 'green', 'success', 'screening' => 'bg-signal-soft text-signal-soft-ink',
        'sand', 'amber', 'warning', 'observation' => 'bg-sand-soft text-sand-ink',
        'sky', 'blue', 'info', 'appointment', 'lavender' => 'bg-sky-soft text-sky-ink',
        'rose', 'red', 'danger' => 'bg-error-soft text-error-ink',
        'ink' => 'bg-ink text-canvas',
        default => 'bg-surface-sunken text-ink-soft',
    };

    [$circleSize, $iconSize, $defaultVariant] = match ($size) {
        'sm' => ['size-8', 'size-4', 'micro'],
        'lg' => ['size-12', 'size-6', 'outline'],
        'xl' => ['size-16', 'size-8', 'outline'],
        default => ['size-10', 'size-5', 'outline'],
    };
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center justify-center rounded-full', $circleSize, $toneClasses]) }} aria-hidden="true">
    <flux:icon :name="$icon" :variant="$variant ?? $defaultVariant" class="{{ $iconSize }}" aria-hidden="true" />
</span>
