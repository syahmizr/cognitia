@props(['tone' => 'zinc', 'icon' => 'information-circle', 'size' => 'md'])

@php
    $toneClasses = match ($tone) {
        'teal', 'accent' => 'bg-accent-soft text-accent-content',
        'amber', 'warning' => 'bg-warning-soft text-warning-ink',
        'rose', 'red', 'danger' => 'bg-danger-soft text-danger-ink',
        'green', 'success' => 'bg-success-soft text-success-ink',
        'blue', 'info' => 'bg-info-soft text-info-ink',
        'lavender', 'pending' => 'bg-pending-soft text-pending-ink',
        'peach' => 'bg-peach-100 text-peach-700 dark:bg-peach-400/15 dark:text-peach-200',
        'sage' => 'bg-sage-100 text-sage-700 dark:bg-sage-400/15 dark:text-sage-200',
        default => 'bg-surface-sunken text-ink-muted',
    };

    $sizeClasses = match ($size) {
        'sm' => 'size-7 rounded-lg',
        'lg' => 'size-11 rounded-xl',
        default => 'size-9 rounded-xl',
    };
@endphp

<span {{ $attributes->class(['flex shrink-0 items-center justify-center', $sizeClasses, $toneClasses]) }} aria-hidden="true">
    <flux:icon :name="$icon" :variant="$size === 'sm' ? 'micro' : ($size === 'lg' ? 'outline' : 'mini')" @class(['size-6' => $size === 'lg']) />
</span>
