{{-- with icons "user-circle" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "user-circle". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M15.5 9.5 A3.5 3.5 0 1 1 8.5 9.5 A3.5 3.5 0 1 1 15.5 9.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M5.25 18.75 C6.25 17.25 7.5 16.5 9.5 16.5 H14.5 C16.5 16.5 17.75 17.25 18.75 18.75 A9.5 9.5 0 0 1 5.25 18.75 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M15.5 9.5 A3.5 3.5 0 1 1 8.5 9.5 A3.5 3.5 0 1 1 15.5 9.5 Z"/><path d="M5.25 18.75 C6.25 17.25 7.5 16.5 9.5 16.5 H14.5 C16.5 16.5 17.75 17.25 18.75 18.75"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M15.5 9.5 A3.5 3.5 0 1 1 8.5 9.5 A3.5 3.5 0 1 1 15.5 9.5 Z"/><path d="M5.25 18.75 C6.25 17.25 7.5 16.5 9.5 16.5 H14.5 C16.5 16.5 17.75 17.25 18.75 18.75"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M15.5 9.5 A3.5 3.5 0 1 1 8.5 9.5 A3.5 3.5 0 1 1 15.5 9.5 Z"/><path d="M5.25 18.75 C6.25 17.25 7.5 16.5 9.5 16.5 H14.5 C16.5 16.5 17.75 17.25 18.75 18.75"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M15.5 9.5 A3.5 3.5 0 1 1 8.5 9.5 A3.5 3.5 0 1 1 15.5 9.5 Z"/><path d="M5.25 18.75 C6.25 17.25 7.5 16.5 9.5 16.5 H14.5 C16.5 16.5 17.75 17.25 18.75 18.75"/></svg>
@endswitch
