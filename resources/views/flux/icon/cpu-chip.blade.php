{{-- with icons "cpu" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "cpu-chip". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M8.88 1.51L8.64 1.57L8.4 1.7L8.19 1.92L8.06 2.16L8 2.48L8 3.92L7.92 4L6.56 4.04L5.92 4.21L5.26 4.56L4.88 4.88L4.55 5.28L4.23 5.84L4.09 6.32L4.01 6.72L4 7.97L2.24 8.04L1.86 8.24L1.6 8.56L1.5 8.96L1.54 9.28L1.7 9.6L2 9.86L2.4 9.99L3.92 10L4 10.04L4 13.92L3.92 14L2.4 14.01L2 14.14L1.76 14.33L1.57 14.64L1.5 14.96L1.54 15.28L1.77 15.68L2 15.86L2.24 15.96L2.48 16L3.92 16L4 16.08L4.04 17.44L4.2 18.08L4.4 18.48L4.67 18.88L5.15 19.36L5.68 19.69L6.32 19.92L6.96 20L7.92 20L8 20.08L8 21.52L8.04 21.76L8.24 22.14L8.56 22.4L8.96 22.5L9.28 22.46L9.6 22.3L9.84 22.04L9.99 21.6L10 20.08L10.08 20L13.92 20L14 20.08L14 21.52L14.04 21.76L14.14 22L14.33 22.24L14.64 22.43L14.96 22.5L15.28 22.46L15.68 22.23L15.86 22L15.96 21.76L16 21.52L16 20.08L16.08 20L17.04 20L17.52 19.95L17.92 19.85L18.4 19.65L18.8 19.39L19.36 18.85L19.69 18.32L19.92 17.68L20 17.04L20 16.08L20.08 16L21.52 16L21.76 15.96L22.14 15.76L22.4 15.44L22.5 15.04L22.46 14.72L22.3 14.4L22.04 14.16L21.6 14.01L20.08 14L20 13.92L20 10.08L20.08 10L21.52 10L21.76 9.96L22 9.86L22.24 9.67L22.43 9.36L22.5 9.04L22.46 8.72L22.23 8.32L22 8.14L21.76 8.04L21.52 8L20.08 8L20 7.92L20 6.96L19.95 6.48L19.85 6.08L19.65 5.6L19.39 5.2L18.85 4.64L18.4 4.35L17.76 4.1L17.28 4.01L16.03 4L15.96 2.24L15.76 1.86L15.44 1.6L15.04 1.5L14.72 1.54L14.4 1.7L14.14 2L14.01 2.4L14 3.92L13.96 4L10.08 4L10 3.92L10 2.48L9.9 2.08L9.75 1.84L9.44 1.6L9.12 1.51ZM9.52 8.32L10 8.25L14.16 8.26L14.48 8.32L14.8 8.45L15.09 8.64L15.36 8.91L15.63 9.36L15.75 9.92L15.75 14L15.7 14.4L15.59 14.72L15.36 15.09L15.09 15.36L14.64 15.63L14.08 15.75L10 15.75L9.6 15.7L9.28 15.59L8.91 15.36L8.64 15.09L8.37 14.64L8.25 14.08L8.27 9.76L8.41 9.28L8.66 8.88L9.04 8.54ZM10 9.76L9.83 9.84L9.77 9.92L9.75 10.08L9.75 13.92L9.77 14.08L9.83 14.16L9.92 14.23L10.08 14.25L13.92 14.25L14.08 14.23L14.16 14.17L14.23 14.08L14.25 13.92L14.25 10.08L14.23 9.92L14.17 9.84L14.08 9.77L13.92 9.75Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7 5 H17 A2 2 0 0 1 19 7 V17 A2 2 0 0 1 17 19 H7 A2 2 0 0 1 5 17 V7 A2 2 0 0 1 7 5 Z"/><path d="M9 2.5 V5 M15 2.5 V5 M9 19 V21.5 M15 19 V21.5 M2.5 9 H5 M2.5 15 H5 M19 9 H21.5 M19 15 H21.5"/><path d="M10 9 H14 A1 1 0 0 1 15 10 V14 A1 1 0 0 1 14 15 H10 A1 1 0 0 1 9 14 V10 A1 1 0 0 1 10 9 Z" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7 5 H17 A2 2 0 0 1 19 7 V17 A2 2 0 0 1 17 19 H7 A2 2 0 0 1 5 17 V7 A2 2 0 0 1 7 5 Z"/><path d="M9 2.5 V5 M15 2.5 V5 M9 19 V21.5 M15 19 V21.5 M2.5 9 H5 M2.5 15 H5 M19 9 H21.5 M19 15 H21.5"/><path d="M10 9 H14 A1 1 0 0 1 15 10 V14 A1 1 0 0 1 14 15 H10 A1 1 0 0 1 9 14 V10 A1 1 0 0 1 10 9 Z" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7 5 H17 A2 2 0 0 1 19 7 V17 A2 2 0 0 1 17 19 H7 A2 2 0 0 1 5 17 V7 A2 2 0 0 1 7 5 Z"/><path d="M9 2.5 V5 M15 2.5 V5 M9 19 V21.5 M15 19 V21.5 M2.5 9 H5 M2.5 15 H5 M19 9 H21.5 M19 15 H21.5"/><path d="M10 9 H14 A1 1 0 0 1 15 10 V14 A1 1 0 0 1 14 15 H10 A1 1 0 0 1 9 14 V10 A1 1 0 0 1 10 9 Z" class="wm-a"/></svg>
@endswitch
