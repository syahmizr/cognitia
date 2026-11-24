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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.64 3.5 L19.36 3.5 A1 1 0 0 1 20.13 5.14 L14.35 12.08 A1.5 1.5 0 0 0 14 13.04 L14 18.69 A0.5 0.5 0 0 1 13.72 19.14 L10.72 20.64 A0.5 0.5 0 0 1 10 20.19 L10 13.04 A1.5 1.5 0 0 0 9.65 12.08 L3.87 5.14 A1 1 0 0 1 4.64 3.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M4.64 3.5 L19.36 3.5 A1 1 0 0 1 20.13 5.14 L14.35 12.08 A1.5 1.5 0 0 0 14 13.04 L14 18.69 A0.5 0.5 0 0 1 13.72 19.14 L10.72 20.64 A0.5 0.5 0 0 1 10 20.19 L10 13.04 A1.5 1.5 0 0 0 9.65 12.08 L3.87 5.14 A1 1 0 0 1 4.64 3.5 Z"/></svg>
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
