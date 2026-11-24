{{-- with icons "radio" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "radio". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M17.68 2.56L6.8 7.49L4 7.5L3.44 7.56L2.88 7.72L2.48 7.92L1.84 8.42L1.52 8.82L1.26 9.28L1.12 9.68L1.01 10.24L1.01 18.64L1.13 19.36L1.32 19.84L1.56 20.24L1.99 20.72L2.32 20.98L2.72 21.21L3.28 21.41L3.92 21.5L20 21.5L20.64 21.43L21.28 21.21L21.71 20.96L22.24 20.48L22.59 20L22.85 19.44L22.95 19.04L23 18.48L22.99 10.24L22.8 9.45L22.66 9.12L22.32 8.6L22.05 8.32L21.52 7.92L20.96 7.66L20.32 7.52L11.92 7.5L11.76 7.44L18.32 4.45L18.64 4.26L18.86 4L18.98 3.68L18.99 3.36L18.89 3.04L18.71 2.8L18.4 2.59L18.08 2.51ZM7.6 11.28L8.32 11.27L8.96 11.4L9.46 11.6L9.92 11.88L10.47 12.4L10.86 12.96L11.04 13.36L11.22 14.08L11.24 14.72L11.11 15.44L10.96 15.84L10.57 16.48L10.08 16.99L9.52 17.37L8.96 17.6L8.4 17.72L7.6 17.72L7.04 17.6L6.48 17.37L5.98 17.04L5.44 16.5L5.12 16L4.87 15.36L4.76 14.72L4.79 14L4.9 13.52L5.2 12.86L5.46 12.48L5.84 12.07L6.48 11.63L7.12 11.38ZM13.91 11.76L18.16 11.77L18.4 11.87L18.62 12.08L18.72 12.32L18.73 12.64L18.64 12.88L18.52 13.04L18.32 13.18L18.08 13.24L13.84 13.23L13.6 13.13L13.41 12.96L13.29 12.72L13.25 12.48L13.3 12.24L13.44 12L13.68 11.83ZM7.68 12.79L7.35 12.88L7.04 13.04L6.75 13.28L6.56 13.52L6.38 13.84L6.29 14.16L6.25 14.48L6.28 14.8L6.4 15.2L6.53 15.44L6.72 15.69L6.99 15.92L7.28 16.09L7.6 16.2L8 16.25L8.32 16.22L8.64 16.12L8.96 15.96L9.21 15.76L9.44 15.49L9.63 15.12L9.72 14.8L9.75 14.48L9.71 14.16L9.6 13.8L9.45 13.52L9.25 13.28L8.95 13.04L8.64 12.88L8.32 12.78L8 12.75ZM13.91 15.76L18.16 15.77L18.4 15.87L18.62 16.08L18.72 16.32L18.73 16.64L18.64 16.88L18.52 17.04L18.32 17.18L18.08 17.24L13.84 17.23L13.6 17.13L13.41 16.96L13.29 16.72L13.25 16.48L13.3 16.24L13.44 16L13.68 15.83Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 8.5 H20 A2 2 0 0 1 22 10.5 V18.5 A2 2 0 0 1 20 20.5 H4 A2 2 0 0 1 2 18.5 V10.5 A2 2 0 0 1 4 8.5 Z"/><path d="M7 8.5 L18 3.5" class="wm-a"/><path d="M10.5 14.5 A2.5 2.5 0 1 1 5.5 14.5 A2.5 2.5 0 1 1 10.5 14.5 Z" class="wm-a"/><path d="M14 12.5 H18 M14 16.5 H18" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 8.5 H20 A2 2 0 0 1 22 10.5 V18.5 A2 2 0 0 1 20 20.5 H4 A2 2 0 0 1 2 18.5 V10.5 A2 2 0 0 1 4 8.5 Z"/><path d="M7 8.5 L18 3.5" class="wm-a"/><path d="M10.5 14.5 A2.5 2.5 0 1 1 5.5 14.5 A2.5 2.5 0 1 1 10.5 14.5 Z" class="wm-a"/><path d="M14 12.5 H18 M14 16.5 H18" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 8.5 H20 A2 2 0 0 1 22 10.5 V18.5 A2 2 0 0 1 20 20.5 H4 A2 2 0 0 1 2 18.5 V10.5 A2 2 0 0 1 4 8.5 Z"/><path d="M7 8.5 L18 3.5" class="wm-a"/><path d="M10.5 14.5 A2.5 2.5 0 1 1 5.5 14.5 A2.5 2.5 0 1 1 10.5 14.5 Z" class="wm-a"/><path d="M14 12.5 H18 M14 16.5 H18" class="wm-a"/></svg>
@endswitch
