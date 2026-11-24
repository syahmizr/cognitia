{{-- with icons "hand" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "hand-raised". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.84 2.08L11.36 2.23L10.96 2.43L10.4 2.86L9.99 3.36L9.6 4.19L8.8 4.02L8.08 4.03L7.36 4.23L6.72 4.59L6.38 4.88L6.08 5.24L5.7 5.92L5.54 6.56L5.5 8L5.44 8.14L4.8 8.02L4.24 8.01L3.6 8.14L3.04 8.38L2.56 8.72L2.17 9.12L1.81 9.68L1.61 10.24L1.51 10.8L1.5 16L1.6 17.12L1.84 18.08L2.1 18.72L2.54 19.52L3.04 20.2L3.54 20.72L4 21.12L4.72 21.61L5.36 21.94L6.16 22.23L6.96 22.41L8 22.5L13.76 22.5L14.88 22.39L16 22.06L16.48 21.85L17.04 21.52L17.58 21.12L18 20.74L21.61 17.12L22.04 16.56L22.36 15.84L22.47 15.04L22.44 14.56L22.29 14L21.92 13.28L21.4 12.72L20.96 12.42L20.4 12.17L19.51 12L19.49 6.24L19.27 5.36L18.85 4.64L18.56 4.32L18.16 4.01L17.68 3.74L17.12 3.57L16.48 3.5L16 3.55L15.28 3.75L14.8 3.08L14.44 2.72L13.92 2.36L13.44 2.15L12.56 2ZM14.4 5.76L14.72 5.79L14.97 5.92L15.17 6.16L15.25 6.48L15.24 12.08L15.18 12.32L15.04 12.52L14.8 12.69L14.56 12.75L14.24 12.7L14 12.55L13.82 12.32L13.75 12L13.76 6.4L13.84 6.16L13.95 6L14.16 5.83ZM10.2 6.32L10.56 6.25L10.88 6.36L11.16 6.64L11.25 6.96L11.24 12.08L11.18 12.32L11.04 12.52L10.8 12.68L10.56 12.75L10.24 12.7L10 12.56L9.82 12.32L9.75 12L9.75 6.96L9.81 6.72L9.9 6.56ZM6.19 10.32L6.56 10.25L6.88 10.36L7.16 10.64L7.25 10.96L7.22 13.68L7.12 13.91L6.97 14.08L6.8 14.18L6.56 14.25L6.24 14.2L6.03 14.08L5.84 13.84L5.76 13.6L5.76 10.88L5.9 10.56Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 12.5 V11 A2 2 0 0 0 2.5 11 V16 A5.5 5.5 0 0 0 8 21.5 H13.75 A5 5 0 0 0 17.29 20.04 L20.91 16.41 A2 2 0 0 0 18.5 13.27 V6.5 A2 2 0 0 0 14.5 6.5 V11.5"/><path d="M6.5 12.5 V7 A2 2 0 0 1 10.5 7 V11.5"/><path d="M10.5 11.5 V5 A2 2 0 0 1 14.5 5 V11.5"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 12.5 V11 A2 2 0 0 0 2.5 11 V16 A5.5 5.5 0 0 0 8 21.5 H13.75 A5 5 0 0 0 17.29 20.04 L20.91 16.41 A2 2 0 0 0 18.5 13.27 V6.5 A2 2 0 0 0 14.5 6.5 V11.5"/><path d="M6.5 12.5 V7 A2 2 0 0 1 10.5 7 V11.5"/><path d="M10.5 11.5 V5 A2 2 0 0 1 14.5 5 V11.5"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 12.5 V11 A2 2 0 0 0 2.5 11 V16 A5.5 5.5 0 0 0 8 21.5 H13.75 A5 5 0 0 0 17.29 20.04 L20.91 16.41 A2 2 0 0 0 18.5 13.27 V6.5 A2 2 0 0 0 14.5 6.5 V11.5"/><path d="M6.5 12.5 V7 A2 2 0 0 1 10.5 7 V11.5"/><path d="M10.5 11.5 V5 A2 2 0 0 1 14.5 5 V11.5"/></svg>
@endswitch
