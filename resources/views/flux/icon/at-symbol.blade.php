{{-- with icons "at-sign" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "at-symbol". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.52 1.52L10.64 1.59L9.36 1.84L8.72 2.03L7.68 2.43L6.56 3.02L5.68 3.62L5.11 4.08L4.32 4.84L3.84 5.4L3.12 6.4L2.51 7.52L2.14 8.4L1.78 9.6L1.64 10.32L1.52 11.36L1.51 12.48L1.65 13.76L1.8 14.48L2.17 15.68L2.43 16.32L3.02 17.44L3.44 18.08L4.21 19.04L4.76 19.6L5.7 20.4L6.72 21.08L7.44 21.46L8.56 21.92L9.28 22.14L10.56 22.4L11.76 22.5L12.48 22.49L13.2 22.43L14.48 22.2L15.76 21.81L16.88 21.3L17.2 21.06L17.4 20.72L17.46 20.32L17.38 20L17.2 19.72L16.96 19.52L16.72 19.42L16.4 19.39L16.08 19.47L15.47 19.76L14.56 20.11L13.44 20.38L12.48 20.49L11.84 20.5L10.88 20.43L10.24 20.32L9.68 20.18L8.8 19.87L7.76 19.37L6.96 18.84L6.48 18.46L6.06 18.08L5.4 17.36L4.73 16.4L4.26 15.52L4.03 14.96L3.74 14L3.62 13.44L3.51 12.4L3.5 11.84L3.55 11.12L3.72 10.08L4.16 8.72L4.83 7.44L5.41 6.64L5.76 6.23L6.41 5.6L7.36 4.88L8.48 4.27L9.36 3.92L10.4 3.65L11.28 3.53L12.32 3.51L13.44 3.63L14.63 3.92L15.6 4.3L16.56 4.83L17.28 5.34L18.08 6.06L18.72 6.8L19.36 7.75L19.73 8.48L20.13 9.52L20.41 10.8L20.5 11.84L20.49 13.68L20.33 14.24L20.19 14.48L19.91 14.8L19.44 15.1L19.15 15.2L18.8 15.25L18.16 15.15L17.6 14.82L17.3 14.48L17.05 13.92L17.01 13.6L17 7.92L16.88 7.52L16.56 7.17L16.32 7.05L16.08 7L15.76 7.03L15.53 7.12L15.17 7.44L14.96 7.98L14.24 7.53L13.28 7.17L12.32 7.01L11.84 7L11.12 7.08L10.56 7.21L9.76 7.53L9.23 7.84L8.56 8.37L8.16 8.8L7.84 9.23L7.42 10L7.21 10.56L7.09 11.04L7 11.92L7.02 12.48L7.11 13.04L7.24 13.52L7.57 14.32L7.86 14.8L8.23 15.28L8.8 15.84L9.28 16.2L9.76 16.47L10.56 16.79L11.2 16.93L12.08 17L12.8 16.93L13.28 16.83L13.84 16.65L14.32 16.43L14.77 16.16L15.52 15.55L15.6 15.53L16.03 16.08L16.38 16.4L17.12 16.87L17.68 17.09L18.24 17.21L19.04 17.24L19.6 17.15L20.24 16.94L20.8 16.64L21.28 16.26L21.85 15.6L22.17 15.04L22.35 14.56L22.48 13.84L22.5 11.76L22.39 10.48L22.22 9.6L21.86 8.4L21.57 7.68L21.07 6.72L20.38 5.68L19.92 5.11L19.04 4.21L18.48 3.74L17.6 3.12L16.48 2.51L15.76 2.2L14.64 1.84L13.76 1.65L12.48 1.51ZM11.56 9.04L12 9L12.56 9.06L13.12 9.22L13.68 9.52L14.08 9.84L14.48 10.32L14.78 10.88L14.94 11.44L15 12L14.94 12.56L14.78 13.12L14.48 13.68L14.08 14.16L13.6 14.53L13.12 14.78L12.56 14.94L12 15L11.44 14.94L10.88 14.78L10.32 14.48L9.92 14.16L9.52 13.68L9.22 13.12L9.06 12.56L9 12L9.06 11.44L9.22 10.88L9.52 10.32L9.92 9.84L10.4 9.47L10.93 9.2Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16 12 A4 4 0 1 1 8 12 A4 4 0 1 1 16 12 Z"/><path d="M16 8 V13.5 A2.75 2.75 0 0 0 21.5 13.5 V12 A9.5 9.5 0 1 0 16.46 20.39"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16 12 A4 4 0 1 1 8 12 A4 4 0 1 1 16 12 Z"/><path d="M16 8 V13.5 A2.75 2.75 0 0 0 21.5 13.5 V12 A9.5 9.5 0 1 0 16.46 20.39"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16 12 A4 4 0 1 1 8 12 A4 4 0 1 1 16 12 Z"/><path d="M16 8 V13.5 A2.75 2.75 0 0 0 21.5 13.5 V12 A9.5 9.5 0 1 0 16.46 20.39"/></svg>
@endswitch
