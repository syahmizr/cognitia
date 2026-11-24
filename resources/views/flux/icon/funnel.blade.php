{{-- with icons "filter" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "funnel". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M4.24 2.54L3.9 2.64L3.52 2.84L3.2 3.11L2.88 3.55L2.7 4L2.65 4.32L2.65 4.72L2.74 5.12L2.87 5.44L3.09 5.76L8.93 12.8L9 13.12L9 20.16L9.05 20.56L9.13 20.8L9.32 21.12L9.76 21.49L10.32 21.68L10.72 21.67L11.04 21.59L14.24 19.99L14.48 19.82L14.8 19.44L14.96 19.04L15 18.72L15.03 12.88L15.19 12.64L20.97 5.68L21.23 5.2L21.34 4.8L21.36 4.4L21.27 3.92L21 3.36L20.53 2.88L20.08 2.63L19.44 2.5L4.64 2.5Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.64 3.5 L19.36 3.5 A1 1 0 0 1 20.13 5.14 L14.35 12.08 A1.5 1.5 0 0 0 14 13.04 L14 18.69 A0.5 0.5 0 0 1 13.72 19.14 L10.72 20.64 A0.5 0.5 0 0 1 10 20.19 L10 13.04 A1.5 1.5 0 0 0 9.65 12.08 L3.87 5.14 A1 1 0 0 1 4.64 3.5 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.64 3.5 L19.36 3.5 A1 1 0 0 1 20.13 5.14 L14.35 12.08 A1.5 1.5 0 0 0 14 13.04 L14 18.69 A0.5 0.5 0 0 1 13.72 19.14 L10.72 20.64 A0.5 0.5 0 0 1 10 20.19 L10 13.04 A1.5 1.5 0 0 0 9.65 12.08 L3.87 5.14 A1 1 0 0 1 4.64 3.5 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.64 3.5 L19.36 3.5 A1 1 0 0 1 20.13 5.14 L14.35 12.08 A1.5 1.5 0 0 0 14 13.04 L14 18.69 A0.5 0.5 0 0 1 13.72 19.14 L10.72 20.64 A0.5 0.5 0 0 1 10 20.19 L10 13.04 A1.5 1.5 0 0 0 9.65 12.08 L3.87 5.14 A1 1 0 0 1 4.64 3.5 Z"/></svg>
@endswitch
