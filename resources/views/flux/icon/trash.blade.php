{{-- with icons "trash" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "trash". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M2.64 6.07L2.27 6.32L2.04 6.72L2 6.96L2.02 7.2L2.21 7.6L2.4 7.8L2.72 7.96L2.96 8L4 8L4.08 8.05L5.04 19.44L5.2 20.08L5.35 20.4L5.67 20.88L6 21.23L6.56 21.63L7.04 21.84L7.44 21.94L7.92 22L16.24 21.99L16.88 21.87L17.36 21.67L17.84 21.36L18.27 20.96L18.73 20.24L18.88 19.84L18.97 19.36L19.92 8.05L20 8L21.2 7.98L21.44 7.89L21.68 7.73L21.9 7.44L22 7.04L21.93 6.64L21.68 6.27L21.36 6.07L20.96 6L3.12 6ZM9.69 10.32L10 10.25L10.4 10.37L10.66 10.64L10.75 10.96L10.74 17.12L10.66 17.36L10.48 17.57L10.24 17.71L10 17.75L9.68 17.68L9.47 17.52L9.31 17.28L9.25 17.04L9.25 10.96L9.31 10.72L9.4 10.56ZM13.69 10.32L14 10.25L14.4 10.37L14.66 10.64L14.75 10.96L14.74 17.12L14.66 17.36L14.48 17.57L14.24 17.71L14 17.75L13.68 17.68L13.47 17.52L13.31 17.28L13.25 17.04L13.25 10.96L13.31 10.72L13.4 10.56Z" fill-rule="evenodd"/><path d="M9.92 2.07L9.52 2.2L9.03 2.48L8.72 2.75L8.32 3.28L8.12 3.76L8.02 4.24L8 4.72L8.06 4.88L8.16 4.98L9.84 4.98L9.98 4.8L10.02 4.4L10.08 4.24L10.32 4.04L10.56 4L13.6 4.02L13.76 4.08L13.92 4.24L13.98 4.4L14.02 4.8L14.12 4.96L14.24 5L15.76 5L15.88 4.96L15.98 4.8L16 4.48L15.95 4L15.83 3.6L15.68 3.28L15.2 2.67L14.8 2.37L14.48 2.2L14 2.05L13.52 2L10.48 2Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 7 H21"/><path d="M5 7 L6 19 A2 2 0 0 0 8 21 H16 A2 2 0 0 0 18 19 L19 7"/><path d="M9 7 V4.5 A1.5 1.5 0 0 1 10.5 3 H13.5 A1.5 1.5 0 0 1 15 4.5 V7" class="wm-a"/><path d="M10 11 V17" class="wm-a"/><path d="M14 11 V17" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 7 H21"/><path d="M5 7 L6 19 A2 2 0 0 0 8 21 H16 A2 2 0 0 0 18 19 L19 7"/><path d="M9 7 V4.5 A1.5 1.5 0 0 1 10.5 3 H13.5 A1.5 1.5 0 0 1 15 4.5 V7" class="wm-a"/><path d="M10 11 V17" class="wm-a"/><path d="M14 11 V17" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 7 H21"/><path d="M5 7 L6 19 A2 2 0 0 0 8 21 H16 A2 2 0 0 0 18 19 L19 7"/><path d="M9 7 V4.5 A1.5 1.5 0 0 1 10.5 3 H13.5 A1.5 1.5 0 0 1 15 4.5 V7" class="wm-a"/><path d="M10 11 V17" class="wm-a"/><path d="M14 11 V17" class="wm-a"/></svg>
@endswitch
