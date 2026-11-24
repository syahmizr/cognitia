{{-- A status icon. Teal means done or in, red means a problem; everything else prints in ink. No tile behind it. --}}
@props(['tone' => 'zinc', 'icon' => 'information-circle', 'size' => 'md'])

@php
    $toneClasses = match ($tone) {
        'teal', 'accent', 'green', 'success' => 'text-signal',
        'rose', 'red', 'danger' => 'text-error',
        'amber', 'warning' => 'text-ink',
        default => 'text-ink-muted',
    };

    $sizeClasses = match ($size) {
        'sm' => 'size-5',
        'lg' => 'size-7',
        default => 'size-6',
    };
@endphp

<span {{ $attributes->class(['flex shrink-0 items-center justify-center', $sizeClasses, $toneClasses]) }} aria-hidden="true">
    <flux:icon :name="$icon" :variant="$size === 'sm' ? 'micro' : ($size === 'lg' ? 'outline' : 'mini')" @class(['size-6' => $size === 'lg']) aria-hidden="true" />
</span>
