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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 6.53 A2 2 0 0 1 9.03 4.82 L18.14 10.29 A2 2 0 0 1 18.14 13.71 L9.03 19.18 A2 2 0 0 1 6 17.47 L6 6.53 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M6 6.53 A2 2 0 0 1 9.03 4.82 L18.14 10.29 A2 2 0 0 1 18.14 13.71 L9.03 19.18 A2 2 0 0 1 6 17.47 L6 6.53 Z"/></svg>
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
