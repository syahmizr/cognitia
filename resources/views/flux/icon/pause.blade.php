{{-- with icons "pause" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "pause". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M6.64 3.03L6.32 3.09L5.84 3.29L5.47 3.52L5.21 3.76L4.96 4.06L4.72 4.48L4.52 5.2L4.52 18.8L4.68 19.44L5 20L5.44 20.45L5.84 20.71L6.32 20.91L6.72 20.98L8.8 20.98L9.2 20.9L9.68 20.7L10 20.5L10.29 20.24L10.55 19.92L10.78 19.52L10.98 18.8L10.98 5.2L10.82 4.56L10.5 4L10.08 3.56L9.68 3.3L9.2 3.1L8.8 3.02ZM15.12 3.03L14.8 3.1L14.32 3.3L14 3.5L13.71 3.76L13.45 4.08L13.22 4.48L13.02 5.2L13.02 18.8L13.18 19.44L13.5 20L13.92 20.44L14.32 20.7L14.8 20.9L15.2 20.98L17.28 20.98L17.68 20.91L18.08 20.75L18.48 20.51L18.79 20.24L19.04 19.94L19.28 19.52L19.48 18.8L19.48 5.2L19.32 4.56L19 4L18.56 3.55L18.16 3.29L17.68 3.09L17.28 3.02Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7 4 H8.5 A1.5 1.5 0 0 1 10 5.5 V18.5 A1.5 1.5 0 0 1 8.5 20 H7 A1.5 1.5 0 0 1 5.5 18.5 V5.5 A1.5 1.5 0 0 1 7 4 Z"/><path d="M15.5 4 H17 A1.5 1.5 0 0 1 18.5 5.5 V18.5 A1.5 1.5 0 0 1 17 20 H15.5 A1.5 1.5 0 0 1 14 18.5 V5.5 A1.5 1.5 0 0 1 15.5 4 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7 4 H8.5 A1.5 1.5 0 0 1 10 5.5 V18.5 A1.5 1.5 0 0 1 8.5 20 H7 A1.5 1.5 0 0 1 5.5 18.5 V5.5 A1.5 1.5 0 0 1 7 4 Z"/><path d="M15.5 4 H17 A1.5 1.5 0 0 1 18.5 5.5 V18.5 A1.5 1.5 0 0 1 17 20 H15.5 A1.5 1.5 0 0 1 14 18.5 V5.5 A1.5 1.5 0 0 1 15.5 4 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7 4 H8.5 A1.5 1.5 0 0 1 10 5.5 V18.5 A1.5 1.5 0 0 1 8.5 20 H7 A1.5 1.5 0 0 1 5.5 18.5 V5.5 A1.5 1.5 0 0 1 7 4 Z"/><path d="M15.5 4 H17 A1.5 1.5 0 0 1 18.5 5.5 V18.5 A1.5 1.5 0 0 1 17 20 H15.5 A1.5 1.5 0 0 1 14 18.5 V5.5 A1.5 1.5 0 0 1 15.5 4 Z"/></svg>
@endswitch
