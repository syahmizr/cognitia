{{-- with icons "calendar-days" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "calendar-days". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M4.4 4.06L3.84 4.24L3.36 4.49L3.06 4.72L2.61 5.2L2.35 5.6L2.18 6L2.01 6.72L2.01 9.36L2.06 9.52L2.16 9.61L2.32 9.61L2.64 9.34L2.96 9.25L7.12 9.25L7.28 9.21L7.36 9.12L7.36 8.96L7.29 8.88L6.8 8.6L6.44 8.24L6.24 7.94L6.07 7.52L6 7.12L5.98 4.16L5.84 4.02L5.76 4L4.96 4ZM10.08 4.08L10 4.24L10 7.12L9.93 7.52L9.77 7.92L9.5 8.32L9.2 8.6L8.72 8.87L8.65 8.96L8.65 9.12L8.71 9.2L8.88 9.25L15.12 9.25L15.28 9.2L15.35 9.12L15.35 8.96L15.28 8.88L14.8 8.6L14.48 8.3L14.23 7.92L14.07 7.52L14 7.12L14 4.24L13.92 4.08L13.76 4L10.24 4ZM18.08 4.08L18 4.24L18 7.12L17.92 7.55L17.77 7.92L17.57 8.24L17.2 8.6L16.72 8.88L16.65 8.96L16.65 9.12L16.72 9.2L16.88 9.25L21.04 9.25L21.36 9.35L21.68 9.61L21.86 9.6L22 9.36L21.99 6.88L21.94 6.4L21.82 6L21.45 5.28L21.12 4.88L20.72 4.55L20.08 4.2L19.52 4.05L19.04 4L18.24 4ZM2.16 10.39L2.06 10.48L2.01 10.64L2 18.96L2.05 19.52L2.24 20.16L2.61 20.8L2.88 21.12L3.26 21.44L3.83 21.76L4.48 21.95L5.04 22L19.12 21.99L19.52 21.95L20 21.82L20.72 21.45L21.12 21.12L21.39 20.8L21.76 20.17L21.95 19.52L22 18.96L22 10.64L21.94 10.48L21.84 10.39L21.68 10.39L21.28 10.69L20.96 10.75L3.04 10.75L2.72 10.69L2.32 10.39ZM7.68 12.56L8 12.5L8.4 12.59L8.71 12.8L8.92 13.12L9 13.52L8.94 13.84L8.72 14.18L8.4 14.41L8 14.5L7.6 14.41L7.28 14.18L7.06 13.84L7 13.52L7.08 13.12L7.29 12.8ZM11.68 12.56L12 12.5L12.4 12.59L12.71 12.8L12.92 13.12L13 13.52L12.94 13.84L12.72 14.18L12.4 14.41L12 14.5L11.6 14.41L11.28 14.18L11.06 13.84L11 13.52L11.08 13.12L11.29 12.8ZM15.68 12.56L16 12.5L16.4 12.59L16.71 12.8L16.92 13.12L17 13.52L16.94 13.84L16.72 14.18L16.4 14.41L16 14.5L15.6 14.41L15.28 14.18L15.06 13.84L15 13.52L15.08 13.12L15.29 12.8ZM7.68 16.56L8 16.5L8.4 16.59L8.71 16.8L8.92 17.12L9 17.52L8.94 17.84L8.72 18.18L8.4 18.41L8 18.5L7.6 18.41L7.28 18.18L7.06 17.84L7 17.52L7.08 17.12L7.29 16.8ZM11.68 16.56L12 16.5L12.4 16.59L12.71 16.8L12.92 17.12L13 17.52L12.94 17.84L12.72 18.18L12.4 18.41L12 18.5L11.6 18.41L11.28 18.18L11.06 17.84L11 17.52L11.08 17.12L11.29 16.8ZM15.68 16.56L16 16.5L16.4 16.59L16.71 16.8L16.92 17.12L17 17.52L16.94 17.84L16.72 18.18L16.4 18.41L16 18.5L15.6 18.41L15.28 18.18L15.06 17.84L15 17.52L15.08 17.12L15.29 16.8Z" fill-rule="evenodd"/><path d="M7.68 2.05L7.44 2.18L7.21 2.4L7.07 2.64L7.01 2.88L7 7.04L7.1 7.44L7.35 7.76L7.68 7.94L8.08 7.99L8.4 7.91L8.64 7.76L8.88 7.47L8.98 7.2L9 2.96L8.88 2.53L8.56 2.18L8.16 2.01ZM15.68 2.05L15.44 2.18L15.21 2.4L15.07 2.64L15.01 2.88L15 7.04L15.1 7.44L15.35 7.76L15.68 7.94L16.08 7.99L16.4 7.91L16.64 7.76L16.88 7.47L16.98 7.2L17 2.96L16.88 2.53L16.56 2.18L16.16 2.01Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M5 5 H19 A2 2 0 0 1 21 7 V19 A2 2 0 0 1 19 21 H5 A2 2 0 0 1 3 19 V7 A2 2 0 0 1 5 5 Z"/><path d="M3 10 H21"/><path d="M8 3 V7" class="wm-a"/><path d="M16 3 V7" class="wm-a"/><path d="M8 13.5 H8.01 M12 13.5 H12.01 M16 13.5 H16.01" class="wm-a"/><path d="M8 17.5 H8.01 M12 17.5 H12.01 M16 17.5 H16.01" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M5 5 H19 A2 2 0 0 1 21 7 V19 A2 2 0 0 1 19 21 H5 A2 2 0 0 1 3 19 V7 A2 2 0 0 1 5 5 Z"/><path d="M3 10 H21"/><path d="M8 3 V7" class="wm-a"/><path d="M16 3 V7" class="wm-a"/><path d="M8 13.5 H8.01 M12 13.5 H12.01 M16 13.5 H16.01" class="wm-a"/><path d="M8 17.5 H8.01 M12 17.5 H12.01 M16 17.5 H16.01" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M5 5 H19 A2 2 0 0 1 21 7 V19 A2 2 0 0 1 19 21 H5 A2 2 0 0 1 3 19 V7 A2 2 0 0 1 5 5 Z"/><path d="M3 10 H21"/><path d="M8 3 V7" class="wm-a"/><path d="M16 3 V7" class="wm-a"/><path d="M8 13.5 H8.01 M12 13.5 H12.01 M16 13.5 H16.01" class="wm-a"/><path d="M8 17.5 H8.01 M12 17.5 H12.01 M16 17.5 H16.01" class="wm-a"/></svg>
@endswitch
