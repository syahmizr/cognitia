{{-- with icons "eye" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "eye". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M10.8 4.08L9.36 4.35L8 4.81L7.2 5.2L6.48 5.62L5.81 6.08L5.04 6.71L3.92 7.85L2.85 9.28L2.4 10L1.58 11.6L1.51 11.92L1.52 12.18L1.93 13.12L2.45 14.08L3.35 15.44L3.92 16.15L4.53 16.8L5.2 17.42L5.84 17.94L7.05 18.72L8 19.19L8.72 19.46L9.68 19.73L10.48 19.89L11.2 19.97L12.08 20L13.52 19.89L14.32 19.73L15.2 19.49L15.92 19.22L16.95 18.72L18.19 17.92L18.97 17.28L19.47 16.8L20.08 16.15L20.64 15.45L21.6 14L22.42 12.4L22.49 12.08L22.47 11.76L22.03 10.8L21.6 10L20.58 8.48L20.07 7.84L19.04 6.79L18.16 6.06L17.6 5.67L16.8 5.2L16 4.81L15.2 4.51L14.32 4.27L12.8 4.03L12 4ZM11.8 7.76L12.8 7.83L13.6 8.07L14.32 8.44L14.96 8.95L15.52 9.63L15.93 10.4L16.17 11.2L16.25 12L16.17 12.8L15.97 13.52L15.61 14.24L15.12 14.88L14.49 15.44L13.84 15.83L13.04 16.12L12.08 16.25L11.28 16.18L10.56 16L9.76 15.61L9.04 15.04L8.5 14.4L8.13 13.76L7.85 12.88L7.75 12L7.83 11.2L8.13 10.24L8.5 9.6L9.03 8.96L9.68 8.44L10.32 8.1L11.04 7.86ZM11.68 9.28L11.2 9.37L10.56 9.66L10.24 9.9L9.89 10.24L9.53 10.8L9.36 11.24L9.25 12L9.28 12.4L9.37 12.8L9.66 13.44L10 13.88L10.4 14.23L10.88 14.51L11.36 14.67L12 14.75L12.4 14.72L12.96 14.58L13.44 14.34L13.88 14L14.23 13.6L14.51 13.12L14.67 12.64L14.75 12L14.72 11.6L14.57 11.04L14.34 10.56L14 10.12L13.6 9.77L13.12 9.49L12.64 9.33L12 9.25Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 12 C4.5 7.5 8 5 12 5 C16 5 19.5 7.5 21.5 12 C19.5 16.5 16 19 12 19 C8 19 4.5 16.5 2.5 12 Z"/><path d="M15 12 A3 3 0 1 1 9 12 A3 3 0 1 1 15 12 Z" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 12 C4.5 7.5 8 5 12 5 C16 5 19.5 7.5 21.5 12 C19.5 16.5 16 19 12 19 C8 19 4.5 16.5 2.5 12 Z"/><path d="M15 12 A3 3 0 1 1 9 12 A3 3 0 1 1 15 12 Z" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 12 C4.5 7.5 8 5 12 5 C16 5 19.5 7.5 21.5 12 C19.5 16.5 16 19 12 19 C8 19 4.5 16.5 2.5 12 Z"/><path d="M15 12 A3 3 0 1 1 9 12 A3 3 0 1 1 15 12 Z" class="wm-a"/></svg>
@endswitch
