{{-- with icons "eye-off" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "eye-slash". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M12.35 15.18L8.82 11.65L8.82 12.37L8.99 13.09L9.33 13.76L9.7 14.22L10.27 14.69L10.94 15.02L11.67 15.18ZM15.2 12.15L15.18 12.35L11.65 8.82L12.26 8.81L12.99 8.96L13.54 9.19L14.14 9.62L14.63 10.18L14.92 10.7L15.14 11.41ZM15.92 19.22L15.2 19.49L13.52 19.89L12.08 20L11.2 19.97L10.48 19.89L9.68 19.73L8.72 19.46L8 19.19L7.05 18.72L5.84 17.94L4.53 16.8L3.92 16.15L3.35 15.44L2.45 14.08L1.93 13.12L1.52 12.18L1.51 11.92L1.58 11.6L2.4 10L2.85 9.28L3.92 7.85L4.47 7.29L7.66 10.49L7.47 11.18L7.41 11.78L7.42 12.37L7.5 12.97L7.67 13.54L7.97 14.22L8.3 14.73L8.68 15.19L9.24 15.68L9.74 16.01L10.42 16.32L11 16.49L11.59 16.58L12.34 16.59L12.93 16.51L13.51 16.34L16.24 19.07ZM22.42 12.4L21.6 14L20.64 15.45L20.08 16.15L19.55 16.72L16.34 13.51L16.51 12.89L16.59 12.3L16.59 11.7L16.48 10.96L16.31 10.39L15.99 9.71L15.66 9.21L15.27 8.76L14.82 8.36L14.32 8.03L13.79 7.76L13.08 7.53L12.34 7.41L11.74 7.41L11.14 7.48L10.49 7.66L7.76 4.93L9.36 4.35L10.8 4.08L12 4L12.8 4.03L14.32 4.27L15.2 4.51L16 4.81L16.8 5.2L17.6 5.67L18.16 6.06L19.04 6.79L20.07 7.84L20.58 8.48L21.6 10L22.03 10.8L22.47 11.76L22.49 12.08Z" fill-rule="evenodd" class="wm-k"/><path d="M21.99 21.15L21.9 21.43L21.73 21.68L21.37 21.93L21.07 22L20.78 21.97L20.5 21.87L20.29 21.71L2.27 3.68L2.04 3.29L2 3L2.04 2.71L2.27 2.32L2.63 2.07L2.93 2L3.37 2.07L3.71 2.29L21.71 20.29L21.96 20.71Z" fill-rule="evenodd" class="wm-s"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.14 5.19 C10.74 5.06 11.36 5 12 5 C16 5 19.5 7.5 21.5 12 C21.02 13.07 20.46 14.03 19.82 14.87"/><path d="M13.86 18.81 C13.26 18.94 12.64 19 12 19 C8 19 4.5 16.5 2.5 12 C2.98 10.93 3.54 9.97 4.18 9.13"/><path d="M12.78 14.9 A3 3 0 0 1 9.1 11.22" class="wm-a"/><path d="M11.22 9.1 A3 3 0 0 1 14.9 12.78" class="wm-a"/><path d="M3 3 L21 21" class="wm-s"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.14 5.19 C10.74 5.06 11.36 5 12 5 C16 5 19.5 7.5 21.5 12 C21.02 13.07 20.46 14.03 19.82 14.87"/><path d="M13.86 18.81 C13.26 18.94 12.64 19 12 19 C8 19 4.5 16.5 2.5 12 C2.98 10.93 3.54 9.97 4.18 9.13"/><path d="M12.78 14.9 A3 3 0 0 1 9.1 11.22" class="wm-a"/><path d="M11.22 9.1 A3 3 0 0 1 14.9 12.78" class="wm-a"/><path d="M3 3 L21 21" class="wm-s"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.14 5.19 C10.74 5.06 11.36 5 12 5 C16 5 19.5 7.5 21.5 12 C21.02 13.07 20.46 14.03 19.82 14.87"/><path d="M13.86 18.81 C13.26 18.94 12.64 19 12 19 C8 19 4.5 16.5 2.5 12 C2.98 10.93 3.54 9.97 4.18 9.13"/><path d="M12.78 14.9 A3 3 0 0 1 9.1 11.22" class="wm-a"/><path d="M11.22 9.1 A3 3 0 0 1 14.9 12.78" class="wm-a"/><path d="M3 3 L21 21" class="wm-s"/></svg>
@endswitch
