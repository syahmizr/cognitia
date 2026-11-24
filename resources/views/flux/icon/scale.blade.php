{{-- with icons "scale" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "scale". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.68 2.06L11.27 2.32L11.1 2.56L11.02 2.8L11 5.36L10.96 5.48L4.88 5.51L4.56 5.6L4.33 5.76L4.14 6L4.04 6.24L4.01 6.64L4.16 7.04L4.48 7.35L4.8 7.48L10.88 7.5L10.96 7.51L11 7.6L11 19.92L10.96 19.99L10.88 20L7.52 20L7.2 20.05L6.88 20.22L6.64 20.5L6.53 20.8L6.52 21.2L6.65 21.52L6.86 21.76L7.12 21.92L7.44 22L16.72 21.97L17.04 21.84L17.23 21.68L17.4 21.44L17.49 21.12L17.49 20.88L17.4 20.56L17.2 20.29L16.96 20.11L16.56 20L13.12 20L13.04 19.99L13 19.92L13 7.6L13.04 7.51L13.12 7.5L19.2 7.48L19.52 7.35L19.84 7.04L19.99 6.64L19.96 6.24L19.86 6L19.67 5.76L19.44 5.6L19.12 5.51L13.04 5.48L13 5.36L13 2.96L12.93 2.64L12.72 2.31L12.4 2.09L12.08 2.01Z" fill-rule="evenodd"/><path d="M3.6 7.99L3.42 8.08L3.32 8.24L1.79 12.48L1.29 12.8L1.05 13.2L1.01 13.6L1.13 14.48L1.31 15.04L1.76 15.84L2.25 16.4L3 16.96L3.6 17.24L4.48 17.46L5.12 17.49L6 17.37L6.72 17.11L7.28 16.78L7.83 16.32L8.3 15.76L8.66 15.12L8.85 14.56L8.97 13.92L9 13.44L8.96 13.24L8.88 13.03L8.71 12.8L8.21 12.48L6.82 8.64L6.76 8.56L6.56 8.5L4.64 8.46L4.16 8.31ZM20.4 7.99L19.76 8.35L19.28 8.48L17.44 8.5L17.24 8.56L17.18 8.64L15.79 12.48L15.29 12.8L15.11 13.04L15.03 13.28L15.03 14L15.15 14.56L15.42 15.28L15.76 15.84L16.17 16.32L16.75 16.8L17.44 17.18L18 17.37L18.88 17.49L19.6 17.45L20.48 17.21L21.12 16.89L21.76 16.39L22.24 15.84L22.58 15.28L22.87 14.48L22.99 13.6L22.95 13.2L22.71 12.8L22.21 12.48L20.68 8.24L20.58 8.08ZM4.96 9.6L5.04 9.6L5.07 9.68L6.02 12.32L6.04 12.4L6 12.5L3.97 12.48L3.98 12.32ZM18.96 9.6L19.04 9.6L19.07 9.68L20.02 12.32L20.04 12.4L20 12.5L17.97 12.48L17.98 12.32Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3 V21"/><path d="M7.5 21 H16.5"/><path d="M5 6.5 H19"/><path d="M5 6.5 L2.5 13.5 M5 6.5 L7.5 13.5 M19 6.5 L16.5 13.5 M19 6.5 L21.5 13.5" class="wm-a"/><path d="M2 13.5 H8 A3 3 0 0 1 2 13.5 Z" class="wm-a"/><path d="M16 13.5 H22 A3 3 0 0 1 16 13.5 Z" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3 V21"/><path d="M7.5 21 H16.5"/><path d="M5 6.5 H19"/><path d="M5 6.5 L2.5 13.5 M5 6.5 L7.5 13.5 M19 6.5 L16.5 13.5 M19 6.5 L21.5 13.5" class="wm-a"/><path d="M2 13.5 H8 A3 3 0 0 1 2 13.5 Z" class="wm-a"/><path d="M16 13.5 H22 A3 3 0 0 1 16 13.5 Z" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3 V21"/><path d="M7.5 21 H16.5"/><path d="M5 6.5 H19"/><path d="M5 6.5 L2.5 13.5 M5 6.5 L7.5 13.5 M19 6.5 L16.5 13.5 M19 6.5 L21.5 13.5" class="wm-a"/><path d="M2 13.5 H8 A3 3 0 0 1 2 13.5 Z" class="wm-a"/><path d="M16 13.5 H22 A3 3 0 0 1 16 13.5 Z" class="wm-a"/></svg>
@endswitch
