{{-- with icons "moon" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "moon". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M10.48 2.07L10 2.15L9.06 2.4L8.24 2.7L7.06 3.28L6.31 3.76L5.68 4.24L5.06 4.8L4.4 5.51L3.9 6.16L3.48 6.8L3.05 7.6L2.71 8.4L2.29 9.84L2.14 10.72L2.07 11.6L2.09 12.64L2.18 13.44L2.44 14.64L2.72 15.5L3.07 16.32L3.51 17.12L4.11 18L4.72 18.72L5.45 19.44L6.16 20.01L7.04 20.58L7.92 21.04L8.88 21.42L9.76 21.67L10.8 21.86L11.76 21.93L12.8 21.91L13.76 21.79L14.88 21.53L15.68 21.26L16.48 20.91L17.28 20.47L18.16 19.86L18.8 19.33L19.34 18.8L20.3 17.6L20.76 16.88L21.24 15.92L21.57 15.04L21.79 14.24L21.99 13.12L21.98 12.8L21.85 12.48L21.6 12.2L21.28 12.04L20.88 12.01L20.48 12.15L19.84 12.62L19.36 12.91L18.32 13.35L17.76 13.5L17.12 13.61L16.56 13.64L15.76 13.61L14.88 13.44L13.92 13.1L12.96 12.55L12.16 11.88L11.4 10.96L10.88 10.02L10.54 9.04L10.44 8.56L10.36 7.84L10.39 6.88L10.5 6.24L10.64 5.71L11.09 4.64L11.9 3.44L11.99 3.12L11.98 2.8L11.8 2.4L11.44 2.1L11.04 2Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21 13 A9 9 0 1 1 11 3 A7.1 7.1 0 0 0 21 13 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21 13 A9 9 0 1 1 11 3 A7.1 7.1 0 0 0 21 13 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21 13 A9 9 0 1 1 11 3 A7.1 7.1 0 0 0 21 13 Z"/></svg>
@endswitch
