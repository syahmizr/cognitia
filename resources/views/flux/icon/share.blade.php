{{-- with icons "share" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "share". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M17.2 1.52L16.72 1.58L16.24 1.7L15.52 2.02L14.8 2.55L14.17 3.28L13.79 4L13.63 4.48L13.54 4.96L13.5 5.6L13.63 6.64L9.36 9.13L9.28 9.13L8.72 8.67L8.24 8.4L7.28 8.08L6.72 8.01L6 8.03L5.44 8.14L4.88 8.35L4.48 8.55L4 8.88L3.64 9.2L3.19 9.76L2.84 10.4L2.64 10.96L2.54 11.44L2.5 12L2.54 12.56L2.64 13.04L2.8 13.52L3.09 14.08L3.36 14.48L3.73 14.88L4.24 15.3L4.72 15.58L5.2 15.78L5.92 15.96L6.48 16L7.04 15.96L7.52 15.87L8.08 15.67L8.67 15.36L9.28 14.87L9.36 14.87L13.63 17.36L13.5 18.48L13.58 19.28L13.83 20.08L14.32 20.93L14.64 21.29L15.04 21.65L15.76 22.1L16.64 22.41L17.52 22.5L18 22.47L18.56 22.36L19.11 22.16L19.68 21.85L20.4 21.25L20.8 20.76L21.1 20.24L21.42 19.28L21.49 18.24L21.41 17.68L21.28 17.19L21 16.56L20.68 16.08L20.34 15.68L19.98 15.36L19.36 14.96L18.56 14.64L17.92 14.53L17.2 14.51L16.72 14.58L16.24 14.7L15.52 15.02L14.72 15.63L14.64 15.63L10.35 13.12L10.46 12.56L10.5 12L10.46 11.44L10.34 10.88L14.64 8.37L14.72 8.37L15.2 8.77L15.68 9.06L16.4 9.34L17.04 9.47L18 9.47L18.55 9.36L18.96 9.22L19.68 8.85L20.32 8.34L20.85 7.68L21.08 7.28L21.31 6.72L21.46 6.08L21.5 5.52L21.4 4.64L21.21 4L20.96 3.49L20.65 3.04L20.29 2.64L19.76 2.2L19.28 1.92L18.8 1.72L18.24 1.57L17.52 1.5Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9.5 12 A3 3 0 1 1 3.5 12 A3 3 0 1 1 9.5 12 Z"/><path d="M20.5 5.5 A3 3 0 1 1 14.5 5.5 A3 3 0 1 1 20.5 5.5 Z"/><path d="M20.5 18.5 A3 3 0 1 1 14.5 18.5 A3 3 0 1 1 20.5 18.5 Z"/><path d="M9 10.5 L15 7"/><path d="M9 13.5 L15 17"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9.5 12 A3 3 0 1 1 3.5 12 A3 3 0 1 1 9.5 12 Z"/><path d="M20.5 5.5 A3 3 0 1 1 14.5 5.5 A3 3 0 1 1 20.5 5.5 Z"/><path d="M20.5 18.5 A3 3 0 1 1 14.5 18.5 A3 3 0 1 1 20.5 18.5 Z"/><path d="M9 10.5 L15 7"/><path d="M9 13.5 L15 17"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9.5 12 A3 3 0 1 1 3.5 12 A3 3 0 1 1 9.5 12 Z"/><path d="M20.5 5.5 A3 3 0 1 1 14.5 5.5 A3 3 0 1 1 20.5 5.5 Z"/><path d="M20.5 18.5 A3 3 0 1 1 14.5 18.5 A3 3 0 1 1 20.5 18.5 Z"/><path d="M9 10.5 L15 7"/><path d="M9 13.5 L15 17"/></svg>
@endswitch
