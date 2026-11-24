{{-- with icons "at-sign" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "at-symbol". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16 12 A4 4 0 1 1 8 12 A4 4 0 1 1 16 12 Z"/><path d="M16 8 V13.5 A2.75 2.75 0 0 0 21.5 13.5 V12 A9.5 9.5 0 1 0 16.46 20.39"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16 12 A4 4 0 1 1 8 12 A4 4 0 1 1 16 12 Z"/><path d="M16 8 V13.5 A2.75 2.75 0 0 0 21.5 13.5 V12 A9.5 9.5 0 1 0 16.46 20.39"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16 12 A4 4 0 1 1 8 12 A4 4 0 1 1 16 12 Z"/><path d="M16 8 V13.5 A2.75 2.75 0 0 0 21.5 13.5 V12 A9.5 9.5 0 1 0 16.46 20.39"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16 12 A4 4 0 1 1 8 12 A4 4 0 1 1 16 12 Z"/><path d="M16 8 V13.5 A2.75 2.75 0 0 0 21.5 13.5 V12 A9.5 9.5 0 1 0 16.46 20.39"/></svg>
@endswitch
