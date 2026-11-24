{{-- with icons "user" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "user". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16 7.5 A4 4 0 1 1 8 7.5 A4 4 0 1 1 16 7.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M4 21 V19.5 A4.5 4.5 0 0 1 8.5 15 H15.5 A4.5 4.5 0 0 1 20 19.5 V21 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M16 7.5 A4 4 0 1 1 8 7.5 A4 4 0 1 1 16 7.5 Z"/><path d="M4 21 V19.5 A4.5 4.5 0 0 1 8.5 15 H15.5 A4.5 4.5 0 0 1 20 19.5 V21"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16 7.5 A4 4 0 1 1 8 7.5 A4 4 0 1 1 16 7.5 Z"/><path d="M4 21 V19.5 A4.5 4.5 0 0 1 8.5 15 H15.5 A4.5 4.5 0 0 1 20 19.5 V21"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16 7.5 A4 4 0 1 1 8 7.5 A4 4 0 1 1 16 7.5 Z"/><path d="M4 21 V19.5 A4.5 4.5 0 0 1 8.5 15 H15.5 A4.5 4.5 0 0 1 20 19.5 V21"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16 7.5 A4 4 0 1 1 8 7.5 A4 4 0 1 1 16 7.5 Z"/><path d="M4 21 V19.5 A4.5 4.5 0 0 1 8.5 15 H15.5 A4.5 4.5 0 0 1 20 19.5 V21"/></svg>
@endswitch
