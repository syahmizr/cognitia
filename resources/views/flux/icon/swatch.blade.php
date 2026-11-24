{{-- with icons "palette" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "swatch". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.44 1.52L10.32 1.64L9.76 1.75L8.96 1.95L7.92 2.33L7.12 2.7L6.24 3.22L5.3 3.92L4.48 4.67L3.76 5.5L3.12 6.4L2.55 7.44L2.26 8.08L1.88 9.2L1.7 10L1.55 11.04L1.5 12L1.54 12.88L1.69 14L1.95 15.04L2.33 16.08L2.79 17.04L3.33 17.92L3.92 18.7L4.59 19.44L5.3 20.08L6.16 20.72L7.12 21.3L8.08 21.74L9.2 22.12L10 22.3L11.12 22.46L12 22.5L13.04 22.41L14 22.15L14.8 21.72L15.12 21.47L15.54 21.04L15.82 20.64L16.18 19.92L16.41 19.04L16.52 17.76L16.58 17.44L16.73 17.12L17.02 16.8L17.2 16.68L17.52 16.56L18.88 16.44L19.92 16.18L20.64 15.82L21.28 15.32L21.6 14.96L21.87 14.56L22.24 13.76L22.45 12.8L22.5 12L22.46 11.12L22.31 10L22.07 9.04L21.71 8L21.21 6.96L20.72 6.16L20.07 5.28L19.33 4.48L18.5 3.76L17.6 3.12L16.8 2.66L15.76 2.2L14.8 1.88L13.44 1.6L12.08 1.5ZM14 6.4L14.4 6.35L14.64 6.37L14.96 6.44L15.28 6.59L15.56 6.8L15.78 7.04L15.98 7.36L16.09 7.68L16.14 8L16.13 8.32L16.03 8.72L15.92 8.96L15.69 9.28L15.44 9.5L15.12 9.69L14.8 9.8L14.4 9.85L14.16 9.83L13.84 9.76L13.51 9.6L13.04 9.2L12.84 8.88L12.7 8.48L12.65 8.08L12.67 7.84L12.75 7.52L12.9 7.2L13.15 6.88L13.36 6.7L13.68 6.51ZM8.4 7.04L8.72 7L9.12 7.04L9.68 7.27L9.99 7.52L10.19 7.76L10.36 8.08L10.46 8.4L10.5 8.72L10.47 9.04L10.39 9.36L10.23 9.68L10.05 9.92L9.76 10.17L9.52 10.32L9.12 10.46L8.72 10.5L8.48 10.48L8.16 10.39L7.84 10.24L7.53 10L7.33 9.76L7.18 9.52L7.04 9.12L7 8.72L7.04 8.4L7.14 8.08L7.31 7.76L7.76 7.31L8.08 7.14ZM7.63 12.72L7.92 12.66L8.32 12.67L8.72 12.77L8.96 12.88L9.28 13.11L9.5 13.36L9.78 13.92L9.84 14.56L9.78 14.88L9.65 15.2L9.44 15.52L9.2 15.75L8.64 16.06L8.32 16.13L8 16.14L7.36 15.98L6.83 15.6L6.59 15.28L6.44 14.96L6.36 14.56L6.36 14.24L6.45 13.84L6.56 13.58L6.76 13.28L7.01 13.04L7.36 12.82Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 2.5 A9.5 9.5 0 0 1 21.5 12 C21.5 14.5 20 15.5 18 15.5 C16.5 15.5 15.5 16.5 15.5 18 C15.5 20 14.5 21.5 12 21.5 A9.5 9.5 0 0 1 12 2.5 Z"/><path d="M8.98 14.4 A0.88 0.88 0 1 1 7.23 14.4 A0.88 0.88 0 1 1 8.98 14.4 Z" class="wm-a"/><path d="M9.63 8.75 A0.88 0.88 0 1 1 7.88 8.75 A0.88 0.88 0 1 1 9.63 8.75 Z" class="wm-a"/><path d="M15.28 8.1 A0.88 0.88 0 1 1 13.53 8.1 A0.88 0.88 0 1 1 15.28 8.1 Z" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 2.5 A9.5 9.5 0 0 1 21.5 12 C21.5 14.5 20 15.5 18 15.5 C16.5 15.5 15.5 16.5 15.5 18 C15.5 20 14.5 21.5 12 21.5 A9.5 9.5 0 0 1 12 2.5 Z"/><path d="M8.98 14.4 A0.88 0.88 0 1 1 7.23 14.4 A0.88 0.88 0 1 1 8.98 14.4 Z" class="wm-a"/><path d="M9.63 8.75 A0.88 0.88 0 1 1 7.88 8.75 A0.88 0.88 0 1 1 9.63 8.75 Z" class="wm-a"/><path d="M15.28 8.1 A0.88 0.88 0 1 1 13.53 8.1 A0.88 0.88 0 1 1 15.28 8.1 Z" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 2.5 A9.5 9.5 0 0 1 21.5 12 C21.5 14.5 20 15.5 18 15.5 C16.5 15.5 15.5 16.5 15.5 18 C15.5 20 14.5 21.5 12 21.5 A9.5 9.5 0 0 1 12 2.5 Z"/><path d="M8.98 14.4 A0.88 0.88 0 1 1 7.23 14.4 A0.88 0.88 0 1 1 8.98 14.4 Z" class="wm-a"/><path d="M9.63 8.75 A0.88 0.88 0 1 1 7.88 8.75 A0.88 0.88 0 1 1 9.63 8.75 Z" class="wm-a"/><path d="M15.28 8.1 A0.88 0.88 0 1 1 13.53 8.1 A0.88 0.88 0 1 1 15.28 8.1 Z" class="wm-a"/></svg>
@endswitch
