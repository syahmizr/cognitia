{{-- with icons "share" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "share". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M20.5 5.5 A3 3 0 1 1 14.5 5.5 A3 3 0 1 1 20.5 5.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M9.5 12 A3 3 0 1 1 3.5 12 A3 3 0 1 1 9.5 12 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M20.5 18.5 A3 3 0 1 1 14.5 18.5 A3 3 0 1 1 20.5 18.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M9.5 12 A3 3 0 1 1 3.5 12 A3 3 0 1 1 9.5 12 Z"/><path d="M20.5 5.5 A3 3 0 1 1 14.5 5.5 A3 3 0 1 1 20.5 5.5 Z"/><path d="M20.5 18.5 A3 3 0 1 1 14.5 18.5 A3 3 0 1 1 20.5 18.5 Z"/><path d="M9 10.5 L15 7"/><path d="M9 13.5 L15 17"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9.5 12 A3 3 0 1 1 3.5 12 A3 3 0 1 1 9.5 12 Z"/><path d="M20.5 5.5 A3 3 0 1 1 14.5 5.5 A3 3 0 1 1 20.5 5.5 Z"/><path d="M20.5 18.5 A3 3 0 1 1 14.5 18.5 A3 3 0 1 1 20.5 18.5 Z"/><path d="M9 10.5 L15 7"/><path d="M9 13.5 L15 17"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9.5 12 A3 3 0 1 1 3.5 12 A3 3 0 1 1 9.5 12 Z"/><path d="M20.5 5.5 A3 3 0 1 1 14.5 5.5 A3 3 0 1 1 20.5 5.5 Z"/><path d="M20.5 18.5 A3 3 0 1 1 14.5 18.5 A3 3 0 1 1 20.5 18.5 Z"/><path d="M9 10.5 L15 7"/><path d="M9 13.5 L15 17"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9.5 12 A3 3 0 1 1 3.5 12 A3 3 0 1 1 9.5 12 Z"/><path d="M20.5 5.5 A3 3 0 1 1 14.5 5.5 A3 3 0 1 1 20.5 5.5 Z"/><path d="M20.5 18.5 A3 3 0 1 1 14.5 18.5 A3 3 0 1 1 20.5 18.5 Z"/><path d="M9 10.5 L15 7"/><path d="M9 13.5 L15 17"/></svg>
@endswitch
