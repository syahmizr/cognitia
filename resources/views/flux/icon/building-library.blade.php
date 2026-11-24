{{-- with icons "landmark" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "building-library". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.68 2.55L2.4 8.2L2.15 8.48L2.01 8.88L2.04 9.28L2.2 9.6L2.56 9.9L2.96 10L20.96 10L21.2 9.98L21.44 9.9L21.68 9.73L21.84 9.54L21.98 9.2L21.98 8.8L21.84 8.46L21.54 8.16L12.48 2.62L12.08 2.5ZM2.64 20.07L2.32 20.27L2.1 20.56L2.01 20.88L2.02 21.2L2.15 21.52L2.35 21.76L2.64 21.93L2.96 22L21.04 22L21.36 21.93L21.68 21.73L21.9 21.44L22 21.04L21.93 20.64L21.73 20.32L21.44 20.1L21.04 20L3.04 20Z" fill-rule="evenodd"/><path d="M5.68 12.05L5.44 12.17L5.2 12.4L5.07 12.64L5.01 12.88L5 17.04L5.1 17.44L5.35 17.76L5.68 17.95L6.08 18L6.4 17.92L6.65 17.76L6.85 17.52L6.98 17.2L7 12.96L6.88 12.53L6.56 12.17L6.16 12.01ZM9.68 12.05L9.44 12.17L9.2 12.4L9.07 12.64L9.01 12.88L9 17.04L9.1 17.44L9.35 17.76L9.68 17.95L10.08 18L10.4 17.92L10.65 17.76L10.85 17.52L10.98 17.2L11 12.96L10.88 12.53L10.56 12.17L10.16 12.01ZM13.68 12.05L13.44 12.17L13.2 12.4L13.07 12.64L13.01 12.88L13 17.04L13.1 17.44L13.35 17.76L13.68 17.95L14.08 18L14.4 17.92L14.65 17.76L14.85 17.52L14.98 17.2L15 12.96L14.88 12.53L14.56 12.17L14.16 12.01ZM17.68 12.05L17.44 12.17L17.2 12.4L17.07 12.64L17.01 12.88L17 17.04L17.1 17.44L17.35 17.76L17.68 17.95L18.08 18L18.4 17.92L18.65 17.76L18.85 17.52L18.98 17.2L19 12.96L18.88 12.53L18.56 12.17L18.16 12.01Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 9 L12 3.5 L21 9 Z"/><path d="M6 13 V17 M10 13 V17 M14 13 V17 M18 13 V17" class="wm-a"/><path d="M3 21 H21"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 9 L12 3.5 L21 9 Z"/><path d="M6 13 V17 M10 13 V17 M14 13 V17 M18 13 V17" class="wm-a"/><path d="M3 21 H21"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 9 L12 3.5 L21 9 Z"/><path d="M6 13 V17 M10 13 V17 M14 13 V17 M18 13 V17" class="wm-a"/><path d="M3 21 H21"/></svg>
@endswitch
