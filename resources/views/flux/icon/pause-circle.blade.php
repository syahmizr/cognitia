{{-- with icons "circle-pause" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "pause-circle". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.44 1.52L10.08 1.68L9.12 1.91L7.92 2.33L7.12 2.7L6.16 3.28L5.36 3.87L4.64 4.51L3.93 5.28L3.33 6.08L2.79 6.96L2.33 7.92L1.98 8.88L1.71 9.92L1.56 10.88L1.5 12L1.54 12.88L1.68 13.92L1.95 15.04L2.33 16.08L2.79 17.04L3.33 17.92L3.93 18.72L4.64 19.49L5.28 20.07L6.16 20.72L7.12 21.3L8.08 21.74L8.96 22.05L10 22.3L11.04 22.45L12 22.5L12.88 22.46L14 22.31L15.04 22.05L16 21.71L16.88 21.3L17.76 20.77L18.4 20.32L19.04 19.79L19.86 18.96L20.5 18.16L21.21 17.04L21.77 15.84L22.02 15.12L22.24 14.32L22.42 13.28L22.5 12L22.48 11.36L22.32 10.08L22.1 9.12L21.77 8.16L21.44 7.41L21.04 6.66L20.44 5.76L19.79 4.96L18.98 4.16L18.32 3.62L17.12 2.84L15.68 2.17L14.64 1.84L13.44 1.6L12.08 1.5ZM9.34 7.52L9.76 7.54L10.16 7.76L10.4 8.08L10.5 8.56L10.48 15.68L10.36 16L10.16 16.24L9.84 16.44L9.52 16.5L9.12 16.42L8.76 16.16L8.56 15.84L8.5 15.44L8.51 8.4L8.6 8.08L8.8 7.8L9.08 7.6ZM14.33 7.52L14.72 7.53L14.96 7.62L15.16 7.76L15.4 8.08L15.5 8.56L15.48 15.68L15.36 16L15.16 16.24L14.88 16.42L14.48 16.5L14.08 16.4L13.76 16.16L13.56 15.84L13.5 15.44L13.51 8.4L13.6 8.08L13.76 7.84L14.08 7.6Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M9.5 8.5 V15.5" class="wm-a"/><path d="M14.5 8.5 V15.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M9.5 8.5 V15.5" class="wm-a"/><path d="M14.5 8.5 V15.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M9.5 8.5 V15.5" class="wm-a"/><path d="M14.5 8.5 V15.5" class="wm-a"/></svg>
@endswitch
