{{-- with icons "id-card" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "identification". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M3.6 3.04L2.96 3.19L2.56 3.37L2.1 3.68L1.77 4L1.33 4.64L1.13 5.12L1.02 5.68L1.01 18.24L1.13 18.88L1.33 19.36L1.68 19.9L2.08 20.3L2.56 20.63L3.04 20.84L3.44 20.94L4 21L20 21L20.72 20.91L21.36 20.67L21.92 20.3L22.3 19.92L22.63 19.44L22.84 18.96L22.94 18.56L23 18.08L23 6L22.91 5.28L22.67 4.64L22.3 4.08L21.92 3.7L21.6 3.47L21.12 3.22L20.56 3.06L20 3L4.08 3ZM8.14 7.28L8.48 7.25L9.12 7.32L9.68 7.52L10.16 7.81L10.48 8.1L10.84 8.56L11.07 9.04L11.22 9.6L11.25 10L11.17 10.64L11.01 11.12L10.72 11.62L10.38 12L9.97 12.32L9.44 12.58L8.88 12.72L8.48 12.75L7.84 12.66L7.36 12.5L6.88 12.22L6.54 11.92L6.21 11.52L5.96 11.04L5.78 10.4L5.75 10L5.83 9.36L5.99 8.88L6.39 8.24L6.72 7.91L7.12 7.63L7.52 7.43ZM14.3 9.28L18.64 9.27L18.96 9.41L19.13 9.6L19.23 9.84L19.23 10.16L19.13 10.4L18.99 10.56L18.8 10.68L18.56 10.75L14.4 10.74L14.16 10.67L13.93 10.48L13.82 10.32L13.76 10.08L13.77 9.84L13.87 9.6L14.08 9.38ZM14.3 13.28L16.88 13.25L17.2 13.28L17.49 13.44L17.68 13.68L17.75 14L17.71 14.24L17.49 14.56L17.12 14.74L14.32 14.73L14.08 14.62L13.92 14.47L13.79 14.24L13.75 14L13.79 13.76L13.92 13.53L14.08 13.38ZM7.02 15.04L7.52 15L9.92 15.03L10.4 15.12L10.8 15.25L11.45 15.6L12.1 16.16L12.46 16.64L12.68 17.04L12.83 17.44L12.96 18L12.99 18.96L12.88 19L4.16 19L4.01 18.96L4.02 18.16L4.14 17.52L4.4 16.88L4.72 16.38L5.2 15.87L5.81 15.44L6.48 15.16Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 4 H20 A2 2 0 0 1 22 6 V18 A2 2 0 0 1 20 20 H4 A2 2 0 0 1 2 18 V6 A2 2 0 0 1 4 4 Z"/><path d="M10.5 10 A2 2 0 1 1 6.5 10 A2 2 0 1 1 10.5 10 Z" class="wm-a"/><path d="M5 20 V18.5 A2.5 2.5 0 0 1 7.5 16 H9.5 A2.5 2.5 0 0 1 12 18.5 V20" class="wm-a"/><path d="M14.5 10 H18.5" class="wm-a"/><path d="M14.5 14 H17" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 4 H20 A2 2 0 0 1 22 6 V18 A2 2 0 0 1 20 20 H4 A2 2 0 0 1 2 18 V6 A2 2 0 0 1 4 4 Z"/><path d="M10.5 10 A2 2 0 1 1 6.5 10 A2 2 0 1 1 10.5 10 Z" class="wm-a"/><path d="M5 20 V18.5 A2.5 2.5 0 0 1 7.5 16 H9.5 A2.5 2.5 0 0 1 12 18.5 V20" class="wm-a"/><path d="M14.5 10 H18.5" class="wm-a"/><path d="M14.5 14 H17" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 4 H20 A2 2 0 0 1 22 6 V18 A2 2 0 0 1 20 20 H4 A2 2 0 0 1 2 18 V6 A2 2 0 0 1 4 4 Z"/><path d="M10.5 10 A2 2 0 1 1 6.5 10 A2 2 0 1 1 10.5 10 Z" class="wm-a"/><path d="M5 20 V18.5 A2.5 2.5 0 0 1 7.5 16 H9.5 A2.5 2.5 0 0 1 12 18.5 V20" class="wm-a"/><path d="M14.5 10 H18.5" class="wm-a"/><path d="M14.5 14 H17" class="wm-a"/></svg>
@endswitch
