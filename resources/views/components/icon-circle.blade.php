{{--
    An icon in a soft tinted circle. Tints follow the section or status they belong to
    (screening: sky, observations: coral, my child: marigold, done: green, attention: amber,
    alert: red) and always sit next to a word, never on their own.
--}}
@props(['icon', 'tone' => 'paper', 'size' => 'md', 'variant' => null])

@php
    $toneClasses = match ($tone) {
        'screening', 'sky', 'blue', 'info', 'appointment', 'lavender' => 'bg-screen-soft text-screen-ink',
        'observation', 'obs', 'sand', 'coral', 'peach' => 'bg-obs-soft text-obs-ink',
        'child', 'marigold' => 'bg-child-soft text-child-ink',
        'teal', 'green', 'success', 'done' => 'bg-signal-soft text-signal-soft-ink',
        'amber', 'warning', 'watch' => 'bg-watch-soft text-watch-ink',
        'rose', 'red', 'danger', 'alert' => 'bg-error-soft text-error-ink',
        'home', 'plum' => 'bg-home-soft text-home-ink',
        'ink' => 'bg-primary text-on-primary',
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
