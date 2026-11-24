{{-- with icons "link" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "link". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M16.72 2.39L16 2.52L15.36 2.74L14.72 3.07L14 3.64L11.9 5.76L11.77 6L11.72 6.24L11.73 6.56L11.82 6.8L12.08 7.12L12.4 7.29L12.8 7.34L13.12 7.25L13.36 7.1L15.35 5.12L15.84 4.73L16.56 4.44L17.04 4.38L17.44 4.4L18 4.53L18.52 4.8L18.88 5.1L19.27 5.6L19.52 6.16L19.62 6.8L19.56 7.44L19.43 7.84L19.22 8.24L18.97 8.56L15.06 12.48L14.68 12.8L14.16 13.08L13.84 13.19L13.36 13.26L12.8 13.22L12.32 13.08L11.68 12.72L10.96 11.96L10.56 11.79L10.08 11.81L9.68 12.05L9.48 12.32L9.38 12.64L9.39 12.96L9.52 13.3L9.88 13.76L10.4 14.26L11.04 14.69L11.52 14.92L12.48 15.2L12.96 15.25L13.68 15.24L14.24 15.15L14.88 14.95L15.77 14.48L16.4 13.96L20.48 9.87L20.93 9.28L21.3 8.56L21.48 8L21.6 7.36L21.62 6.8L21.59 6.32L21.48 5.76L21.27 5.12L20.83 4.32L20.16 3.55L19.6 3.12L19.12 2.84L18.48 2.58L17.76 2.42L17.2 2.38ZM10.08 8.79L9.52 8.91L8.64 9.27L8.16 9.57L7.64 10L3.52 14.13L3.07 14.72L2.7 15.44L2.46 16.24L2.38 17.2L2.46 18L2.73 18.88L3.23 19.76L3.76 20.37L4.53 20.96L5.12 21.27L5.76 21.48L6.24 21.58L7.04 21.62L7.84 21.52L8.64 21.26L9.28 20.93L10 20.36L12 18.36L12.23 18L12.28 17.76L12.27 17.44L12.18 17.2L12 16.96L11.76 16.78L11.52 16.69L11.04 16.69L10.64 16.9L8.65 18.88L8.24 19.21L7.84 19.43L7.52 19.54L6.72 19.62L6.24 19.54L5.92 19.43L5.27 19.04L4.95 18.72L4.73 18.4L4.57 18.08L4.42 17.6L4.38 17.12L4.44 16.56L4.69 15.92L4.96 15.52L8.96 11.5L9.52 11.07L10.08 10.83L10.48 10.76L10.88 10.74L11.36 10.81L11.84 10.98L12.16 11.17L12.5 11.44L13.04 12.04L13.28 12.17L13.52 12.22L13.84 12.21L14.08 12.12L14.32 11.95L14.48 11.76L14.59 11.52L14.63 11.28L14.61 11.04L14.53 10.8L14 10.11L13.36 9.56L12.72 9.19L11.76 8.85L11.04 8.75Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M11.29 17.66 L9.35 19.6 A3.5 3.5 0 0 1 4.4 14.65 L8.29 10.76 A3.5 3.5 0 0 1 13.63 11.23"/><path d="M12.71 6.34 L14.65 4.4 A3.5 3.5 0 0 1 19.6 9.35 L15.71 13.24 A3.5 3.5 0 0 1 10.37 12.77" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M11.29 17.66 L9.35 19.6 A3.5 3.5 0 0 1 4.4 14.65 L8.29 10.76 A3.5 3.5 0 0 1 13.63 11.23"/><path d="M12.71 6.34 L14.65 4.4 A3.5 3.5 0 0 1 19.6 9.35 L15.71 13.24 A3.5 3.5 0 0 1 10.37 12.77" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M11.29 17.66 L9.35 19.6 A3.5 3.5 0 0 1 4.4 14.65 L8.29 10.76 A3.5 3.5 0 0 1 13.63 11.23"/><path d="M12.71 6.34 L14.65 4.4 A3.5 3.5 0 0 1 19.6 9.35 L15.71 13.24 A3.5 3.5 0 0 1 10.37 12.77" class="wm-a"/></svg>
@endswitch
