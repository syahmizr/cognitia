{{-- with icons "layout-dashboard" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "chart-bar-square". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M3.92 2.07L3.28 2.32L2.96 2.53L2.67 2.8L2.37 3.2L2.2 3.52L2.02 4.16L2 11.52L2.11 12.24L2.32 12.72L2.48 12.97L2.8 13.33L3.28 13.68L3.84 13.91L4.4 14L10.56 14L10.88 13.97L11.36 13.84L12 13.5L12.4 13.12L12.68 12.72L12.91 12.16L13 11.52L13 4.4L12.93 3.92L12.83 3.6L12.53 3.04L12.24 2.71L11.76 2.34L11.2 2.1L10.8 2.02L4.48 2ZM16.88 2.08L16.24 2.34L15.75 2.72L15.32 3.28L15.09 3.84L15 4.48L15.01 6.24L15.11 6.72L15.36 7.29L15.73 7.76L16.08 8.05L16.56 8.32L17.12 8.47L19.76 8.49L20.24 8.39L20.8 8.13L21.28 7.76L21.54 7.44L21.81 6.96L21.97 6.4L22 6L21.99 4.24L21.89 3.76L21.63 3.2L21.28 2.75L20.97 2.48L20.48 2.2L20.08 2.07L19.52 2L17.52 2ZM17.04 10.55L16.32 10.8L15.76 11.21L15.33 11.76L15.07 12.4L15 12.96L15 19.44L15.09 20.16L15.32 20.72L15.68 21.21L16.16 21.61L16.64 21.84L17.12 21.97L17.52 22L19.52 22L20.16 21.91L20.8 21.63L21.33 21.2L21.72 20.64L21.96 19.92L22 19.52L22 13.04L21.91 12.32L21.67 11.76L21.31 11.28L20.94 10.96L20.4 10.67L19.92 10.54L19.52 10.5L17.52 10.5ZM3.92 16.07L3.28 16.32L2.96 16.53L2.67 16.8L2.37 17.2L2.2 17.52L2.02 18.16L2 19.6L2.07 20.08L2.17 20.4L2.32 20.72L2.56 21.07L2.93 21.44L3.28 21.68L3.84 21.91L4.48 22L10.8 21.98L11.44 21.82L11.92 21.55L12.32 21.21L12.68 20.72L12.91 20.16L12.99 19.76L13 18.48L12.93 17.92L12.8 17.52L12.48 16.97L12.08 16.56L11.72 16.32L11.12 16.08L10.56 16L4.48 16Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H10.5 A1.5 1.5 0 0 1 12 4.5 V11.5 A1.5 1.5 0 0 1 10.5 13 H4.5 A1.5 1.5 0 0 1 3 11.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M17.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V6 A1.5 1.5 0 0 1 19.5 7.5 H17.5 A1.5 1.5 0 0 1 16 6 V4.5 A1.5 1.5 0 0 1 17.5 3 Z"/><path d="M17.5 11.5 H19.5 A1.5 1.5 0 0 1 21 13 V19.5 A1.5 1.5 0 0 1 19.5 21 H17.5 A1.5 1.5 0 0 1 16 19.5 V13 A1.5 1.5 0 0 1 17.5 11.5 Z"/><path d="M4.5 17 H10.5 A1.5 1.5 0 0 1 12 18.5 V19.5 A1.5 1.5 0 0 1 10.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V18.5 A1.5 1.5 0 0 1 4.5 17 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H10.5 A1.5 1.5 0 0 1 12 4.5 V11.5 A1.5 1.5 0 0 1 10.5 13 H4.5 A1.5 1.5 0 0 1 3 11.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M17.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V6 A1.5 1.5 0 0 1 19.5 7.5 H17.5 A1.5 1.5 0 0 1 16 6 V4.5 A1.5 1.5 0 0 1 17.5 3 Z"/><path d="M17.5 11.5 H19.5 A1.5 1.5 0 0 1 21 13 V19.5 A1.5 1.5 0 0 1 19.5 21 H17.5 A1.5 1.5 0 0 1 16 19.5 V13 A1.5 1.5 0 0 1 17.5 11.5 Z"/><path d="M4.5 17 H10.5 A1.5 1.5 0 0 1 12 18.5 V19.5 A1.5 1.5 0 0 1 10.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V18.5 A1.5 1.5 0 0 1 4.5 17 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H10.5 A1.5 1.5 0 0 1 12 4.5 V11.5 A1.5 1.5 0 0 1 10.5 13 H4.5 A1.5 1.5 0 0 1 3 11.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M17.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V6 A1.5 1.5 0 0 1 19.5 7.5 H17.5 A1.5 1.5 0 0 1 16 6 V4.5 A1.5 1.5 0 0 1 17.5 3 Z"/><path d="M17.5 11.5 H19.5 A1.5 1.5 0 0 1 21 13 V19.5 A1.5 1.5 0 0 1 19.5 21 H17.5 A1.5 1.5 0 0 1 16 19.5 V13 A1.5 1.5 0 0 1 17.5 11.5 Z"/><path d="M4.5 17 H10.5 A1.5 1.5 0 0 1 12 18.5 V19.5 A1.5 1.5 0 0 1 10.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V18.5 A1.5 1.5 0 0 1 4.5 17 Z"/></svg>
@endswitch
