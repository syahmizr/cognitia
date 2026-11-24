{{-- with icons "layout-dashboard" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "chart-bar-square". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H10.5 A1.5 1.5 0 0 1 12 4.5 V11.5 A1.5 1.5 0 0 1 10.5 13 H4.5 A1.5 1.5 0 0 1 3 11.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M17.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V6 A1.5 1.5 0 0 1 19.5 7.5 H17.5 A1.5 1.5 0 0 1 16 6 V4.5 A1.5 1.5 0 0 1 17.5 3 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M17.5 11.5 H19.5 A1.5 1.5 0 0 1 21 13 V19.5 A1.5 1.5 0 0 1 19.5 21 H17.5 A1.5 1.5 0 0 1 16 19.5 V13 A1.5 1.5 0 0 1 17.5 11.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M4.5 17 H10.5 A1.5 1.5 0 0 1 12 18.5 V19.5 A1.5 1.5 0 0 1 10.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V18.5 A1.5 1.5 0 0 1 4.5 17 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M4.5 3 H10.5 A1.5 1.5 0 0 1 12 4.5 V11.5 A1.5 1.5 0 0 1 10.5 13 H4.5 A1.5 1.5 0 0 1 3 11.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M17.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V6 A1.5 1.5 0 0 1 19.5 7.5 H17.5 A1.5 1.5 0 0 1 16 6 V4.5 A1.5 1.5 0 0 1 17.5 3 Z"/><path d="M17.5 11.5 H19.5 A1.5 1.5 0 0 1 21 13 V19.5 A1.5 1.5 0 0 1 19.5 21 H17.5 A1.5 1.5 0 0 1 16 19.5 V13 A1.5 1.5 0 0 1 17.5 11.5 Z"/><path d="M4.5 17 H10.5 A1.5 1.5 0 0 1 12 18.5 V19.5 A1.5 1.5 0 0 1 10.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V18.5 A1.5 1.5 0 0 1 4.5 17 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H10.5 A1.5 1.5 0 0 1 12 4.5 V11.5 A1.5 1.5 0 0 1 10.5 13 H4.5 A1.5 1.5 0 0 1 3 11.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M17.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V6 A1.5 1.5 0 0 1 19.5 7.5 H17.5 A1.5 1.5 0 0 1 16 6 V4.5 A1.5 1.5 0 0 1 17.5 3 Z"/><path d="M17.5 11.5 H19.5 A1.5 1.5 0 0 1 21 13 V19.5 A1.5 1.5 0 0 1 19.5 21 H17.5 A1.5 1.5 0 0 1 16 19.5 V13 A1.5 1.5 0 0 1 17.5 11.5 Z"/><path d="M4.5 17 H10.5 A1.5 1.5 0 0 1 12 18.5 V19.5 A1.5 1.5 0 0 1 10.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V18.5 A1.5 1.5 0 0 1 4.5 17 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H10.5 A1.5 1.5 0 0 1 12 4.5 V11.5 A1.5 1.5 0 0 1 10.5 13 H4.5 A1.5 1.5 0 0 1 3 11.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M17.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V6 A1.5 1.5 0 0 1 19.5 7.5 H17.5 A1.5 1.5 0 0 1 16 6 V4.5 A1.5 1.5 0 0 1 17.5 3 Z"/><path d="M17.5 11.5 H19.5 A1.5 1.5 0 0 1 21 13 V19.5 A1.5 1.5 0 0 1 19.5 21 H17.5 A1.5 1.5 0 0 1 16 19.5 V13 A1.5 1.5 0 0 1 17.5 11.5 Z"/><path d="M4.5 17 H10.5 A1.5 1.5 0 0 1 12 18.5 V19.5 A1.5 1.5 0 0 1 10.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V18.5 A1.5 1.5 0 0 1 4.5 17 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H10.5 A1.5 1.5 0 0 1 12 4.5 V11.5 A1.5 1.5 0 0 1 10.5 13 H4.5 A1.5 1.5 0 0 1 3 11.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M17.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V6 A1.5 1.5 0 0 1 19.5 7.5 H17.5 A1.5 1.5 0 0 1 16 6 V4.5 A1.5 1.5 0 0 1 17.5 3 Z"/><path d="M17.5 11.5 H19.5 A1.5 1.5 0 0 1 21 13 V19.5 A1.5 1.5 0 0 1 19.5 21 H17.5 A1.5 1.5 0 0 1 16 19.5 V13 A1.5 1.5 0 0 1 17.5 11.5 Z"/><path d="M4.5 17 H10.5 A1.5 1.5 0 0 1 12 18.5 V19.5 A1.5 1.5 0 0 1 10.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V18.5 A1.5 1.5 0 0 1 4.5 17 Z"/></svg>
@endswitch
