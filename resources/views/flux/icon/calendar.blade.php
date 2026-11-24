{{-- with icons "calendar" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "calendar". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M4.4 4.06L3.84 4.24L3.44 4.45L3.12 4.67L2.73 5.04L2.31 5.68L2.12 6.16L2.01 6.72L2 19.04L2.06 19.6L2.24 20.16L2.55 20.72L2.88 21.12L3.28 21.45L3.84 21.76L4.48 21.95L5.12 22L19.04 22L19.6 21.94L20.16 21.76L20.72 21.45L21.12 21.12L21.45 20.72L21.76 20.16L21.95 19.52L22 18.88L22 6.96L21.94 6.4L21.76 5.84L21.45 5.28L21.12 4.88L20.56 4.44L20.16 4.23L19.6 4.07L19.04 4L18.24 4L18.16 4.02L18.02 4.16L18 7.12L17.92 7.55L17.76 7.94L17.5 8.32L17.14 8.64L16.72 8.88L16.63 9.04L16.72 9.2L16.88 9.25L19.04 9.25L19.38 9.36L19.57 9.52L19.68 9.68L19.75 10L19.71 10.24L19.6 10.44L19.28 10.69L18.96 10.75L4.96 10.75L4.72 10.69L4.56 10.6L4.4 10.44L4.29 10.24L4.25 10L4.29 9.76L4.4 9.56L4.56 9.4L4.8 9.28L5.04 9.25L7.12 9.25L7.29 9.2L7.37 9.04L7.29 8.88L6.8 8.6L6.5 8.32L6.27 8L6.07 7.52L6 7.12L5.98 4.16L5.84 4.02L5.76 4L4.96 4ZM10.08 4.08L10 4.24L10 7.12L9.93 7.52L9.77 7.92L9.5 8.32L9.2 8.6L8.72 8.87L8.65 8.96L8.65 9.12L8.71 9.2L8.88 9.25L15.12 9.25L15.28 9.2L15.35 9.12L15.35 8.96L15.28 8.88L14.8 8.6L14.48 8.3L14.23 7.92L14.07 7.52L14 7.12L14 4.24L13.92 4.08L13.76 4L10.24 4Z" fill-rule="evenodd"/><path d="M7.68 2.05L7.44 2.18L7.21 2.4L7.07 2.64L7.01 2.88L7 7.04L7.1 7.44L7.35 7.76L7.68 7.94L8.08 7.99L8.4 7.91L8.64 7.76L8.88 7.47L8.98 7.2L9 2.96L8.88 2.53L8.56 2.18L8.16 2.01ZM15.68 2.05L15.44 2.18L15.21 2.4L15.07 2.64L15.01 2.88L15 7.04L15.1 7.44L15.35 7.76L15.68 7.94L16.08 7.99L16.4 7.91L16.64 7.76L16.88 7.47L16.98 7.2L17 2.96L16.88 2.53L16.56 2.18L16.16 2.01Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M5 5 H19 A2 2 0 0 1 21 7 V19 A2 2 0 0 1 19 21 H5 A2 2 0 0 1 3 19 V7 A2 2 0 0 1 5 5 Z"/><path d="M3 10 H21"/><path d="M8 3 V7" class="wm-a"/><path d="M16 3 V7" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M5 5 H19 A2 2 0 0 1 21 7 V19 A2 2 0 0 1 19 21 H5 A2 2 0 0 1 3 19 V7 A2 2 0 0 1 5 5 Z"/><path d="M3 10 H21"/><path d="M8 3 V7" class="wm-a"/><path d="M16 3 V7" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M5 5 H19 A2 2 0 0 1 21 7 V19 A2 2 0 0 1 19 21 H5 A2 2 0 0 1 3 19 V7 A2 2 0 0 1 5 5 Z"/><path d="M3 10 H21"/><path d="M8 3 V7" class="wm-a"/><path d="M16 3 V7" class="wm-a"/></svg>
@endswitch
