{{-- with icons "play" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "play". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M7.44 3.59L7.04 3.69L6.56 3.9L6.08 4.23L5.84 4.45L5.5 4.88L5.28 5.28L5.05 6L5 6.56L5.01 17.68L5.09 18.16L5.35 18.88L5.67 19.36L6.07 19.76L6.32 19.95L6.88 20.24L7.36 20.4L8.16 20.46L8.8 20.36L9.52 20.05L18.72 14.52L19.34 14L19.82 13.28L20.03 12.64L20.1 11.84L20.02 11.28L19.77 10.64L19.52 10.22L19.2 9.86L18.72 9.48L9.32 3.84L8.8 3.64L8.24 3.55Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 6.53 A2 2 0 0 1 9.03 4.82 L18.14 10.29 A2 2 0 0 1 18.14 13.71 L9.03 19.18 A2 2 0 0 1 6 17.47 L6 6.53 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 6.53 A2 2 0 0 1 9.03 4.82 L18.14 10.29 A2 2 0 0 1 18.14 13.71 L9.03 19.18 A2 2 0 0 1 6 17.47 L6 6.53 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 6.53 A2 2 0 0 1 9.03 4.82 L18.14 10.29 A2 2 0 0 1 18.14 13.71 L9.03 19.18 A2 2 0 0 1 6 17.47 L6 6.53 Z"/></svg>
@endswitch
