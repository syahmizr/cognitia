{{-- with icons "user-circle" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "user-circle". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.44 1.52L10.08 1.68L9.04 1.93L7.93 2.32L7.12 2.7L6.16 3.27L5.36 3.87L4.64 4.51L3.93 5.28L3.38 6L2.79 6.96L2.33 7.92L1.95 8.96L1.72 9.84L1.56 10.88L1.5 12L1.54 12.88L1.68 13.92L1.84 14.64L2.17 15.68L2.5 16.48L2.97 17.36L3.38 18L4.61 19.52L6.24 20.78L7.12 21.3L8.16 21.77L9.36 22.16L10.64 22.41L12 22.5L12.88 22.46L14.4 22.22L15.04 22.05L16.08 21.67L16.88 21.3L17.84 20.73L18.64 20.13L19.52 19.39L20.26 18.48L20.88 17.6L21.38 16.72L21.77 15.84L22.22 14.4L22.41 13.36L22.5 12.08L22.48 11.36L22.32 10.08L22.12 9.2L21.77 8.16L21.42 7.36L21.08 6.72L20.48 5.81L19.79 4.96L19.04 4.21L18.4 3.68L17.76 3.22L16.56 2.54L15.66 2.16L14.64 1.84L13.36 1.59L12.08 1.5ZM11.48 3.52L12.72 3.53L13.6 3.65L14.96 4.03L16.08 4.54L17.12 5.22L18.08 6.06L18.84 6.96L19.37 7.76L19.91 8.88L20.18 9.68L20.35 10.4L20.48 11.44L20.47 12.72L20.28 13.92L19.91 15.12L19.46 16.08L18.8 17.1L18.72 17.14L18.08 16.57L17.6 16.25L17.12 16.01L16.16 15.68L15.44 15.55L14.8 15.51L9.52 15.5L8.8 15.53L8.08 15.63L7.44 15.79L6.64 16.12L6 16.51L5.28 17.13L5.04 16.88L4.54 16.08L4.16 15.28L3.78 14.16L3.59 13.2L3.5 12L3.59 10.8L3.85 9.6L4.16 8.72L4.56 7.89L5.04 7.12L5.83 6.16L6.6 5.44L7.52 4.78L8.72 4.16L9.52 3.87L10.4 3.65ZM11.52 5.03L10.64 5.21L10.08 5.43L9.27 5.92L8.64 6.51L8.18 7.12L7.76 8L7.53 8.96L7.52 9.84L7.69 10.8L8.06 11.68L8.64 12.49L9.2 13.02L9.92 13.49L10.64 13.79L11.6 13.98L12.4 13.98L13.36 13.79L14.08 13.49L14.78 13.04L15.44 12.4L15.84 11.84L16.26 10.96L16.47 10L16.49 9.2L16.32 8.24L16.04 7.52L15.77 7.04L15.47 6.64L14.8 5.98L14.32 5.64L13.92 5.43L13.2 5.16L12.4 5.02Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M15.5 9.5 A3.5 3.5 0 1 1 8.5 9.5 A3.5 3.5 0 1 1 15.5 9.5 Z"/><path d="M5.25 18.75 C6.25 17.25 7.5 16.5 9.5 16.5 H14.5 C16.5 16.5 17.75 17.25 18.75 18.75"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M15.5 9.5 A3.5 3.5 0 1 1 8.5 9.5 A3.5 3.5 0 1 1 15.5 9.5 Z"/><path d="M5.25 18.75 C6.25 17.25 7.5 16.5 9.5 16.5 H14.5 C16.5 16.5 17.75 17.25 18.75 18.75"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M15.5 9.5 A3.5 3.5 0 1 1 8.5 9.5 A3.5 3.5 0 1 1 15.5 9.5 Z"/><path d="M5.25 18.75 C6.25 17.25 7.5 16.5 9.5 16.5 H14.5 C16.5 16.5 17.75 17.25 18.75 18.75"/></svg>
@endswitch
