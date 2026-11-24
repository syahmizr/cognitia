{{-- with icons "alert-triangle" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "exclamation-triangle". Generated; do not edit by hand. --}}
@props([
    'variant' => 'outline',
])

@php
$classes = Flux::classes('shrink-0')
    ->add(match($variant) {
        'outline', 'solid' => '[:where(&)]:size-6',
        'mini' => '[:where(&)]:size-5',
        'micro' => '[:where(&)]:size-4',
        default => '[:where(&)]:size-6',
    });
@endphp

@switch($variant)
    @case('solid')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.36 2.08L10.72 2.29L10.4 2.47L9.92 2.85L9.49 3.36L1.52 17.17L1.28 17.84L1.21 18.64L1.33 19.36L1.57 19.92L2.03 20.56L2.64 21.06L3.36 21.38L4.16 21.5L19.84 21.5L20.56 21.4L21.2 21.15L21.61 20.88L22.11 20.4L22.48 19.84L22.67 19.36L22.76 18.96L22.79 18.4L22.7 17.76L22.5 17.2L14.45 3.28L13.93 2.72L13.6 2.47L13.2 2.26L12.72 2.09L12.16 2.01ZM11.69 8.32L12 8.25L12.4 8.37L12.66 8.64L12.75 8.96L12.74 13.6L12.67 13.84L12.48 14.07L12.24 14.21L12 14.25L11.68 14.17L11.45 14L11.3 13.76L11.25 13.52L11.25 8.96L11.31 8.72L11.4 8.56ZM11.67 16.08L12 16L12.32 16.07L12.56 16.26L12.72 16.56L12.75 17.28L12.7 17.52L12.48 17.82L12.24 17.96L12 18L11.67 17.92L11.44 17.74L11.28 17.44L11.28 16.56L11.44 16.26Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.27 4 A2 2 0 0 1 13.73 4 L21.53 17.5 A2 2 0 0 1 19.8 20.5 L4.2 20.5 A2 2 0 0 1 2.47 17.5 Z"/><path d="M12 9 V13.5" class="wm-a"/><path d="M12 16.75 V17.25" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.27 4 A2 2 0 0 1 13.73 4 L21.53 17.5 A2 2 0 0 1 19.8 20.5 L4.2 20.5 A2 2 0 0 1 2.47 17.5 Z"/><path d="M12 9 V13.5" class="wm-a"/><path d="M12 16.75 V17.25" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.27 4 A2 2 0 0 1 13.73 4 L21.53 17.5 A2 2 0 0 1 19.8 20.5 L4.2 20.5 A2 2 0 0 1 2.47 17.5 Z"/><path d="M12 9 V13.5" class="wm-a"/><path d="M12 16.75 V17.25" class="wm-a"/></svg>
@endswitch
