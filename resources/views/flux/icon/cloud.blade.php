{{-- with icons "cloud" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "cloud". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.92 4.88L10.96 4.96L10 5.18L9.2 5.47L8.56 5.79L8 6.14L7.26 6.72L6.48 7.55L5.84 8.48L5.44 9.27L4.48 9.69L3.84 10.1L3.12 10.74L2.68 11.28L2.28 11.92L1.96 12.64L1.76 13.34L1.65 14.08L1.65 14.96L1.76 15.68L1.97 16.4L2.34 17.2L2.76 17.84L3.1 18.24L3.61 18.72L4 19.02L4.64 19.4L5.28 19.68L6.32 19.94L7.04 20L17.28 20L18.32 19.87L19.12 19.63L19.6 19.41L20.48 18.84L21.18 18.16L21.59 17.6L21.83 17.2L22.22 16.24L22.41 15.28L22.44 14.8L22.39 14.08L22.18 13.12L21.8 12.24L21.32 11.52L20.55 10.72L19.92 10.27L18.9 9.76L18.41 8.64L17.78 7.68L17.28 7.1L16.8 6.64L16.3 6.24L15.28 5.62L14.22 5.2L13.04 4.94Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7 19 A4.5 4.5 0 0 1 6.2 10.1 A6.2 6.2 0 0 1 18.1 10.6 A4.25 4.25 0 0 1 17.25 19 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7 19 A4.5 4.5 0 0 1 6.2 10.1 A6.2 6.2 0 0 1 18.1 10.6 A4.25 4.25 0 0 1 17.25 19 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7 19 A4.5 4.5 0 0 1 6.2 10.1 A6.2 6.2 0 0 1 18.1 10.6 A4.25 4.25 0 0 1 17.25 19 Z"/></svg>
@endswitch
