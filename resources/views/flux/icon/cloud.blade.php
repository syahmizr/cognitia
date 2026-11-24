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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7 19 A4.5 4.5 0 0 1 6.2 10.1 A6.2 6.2 0 0 1 18.1 10.6 A4.25 4.25 0 0 1 17.25 19 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M7 19 A4.5 4.5 0 0 1 6.2 10.1 A6.2 6.2 0 0 1 18.1 10.6 A4.25 4.25 0 0 1 17.25 19 Z"/></svg>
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
