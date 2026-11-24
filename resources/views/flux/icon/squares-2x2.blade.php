{{-- with icons "layout-grid" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "squares-2x2". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H8.5 A1.5 1.5 0 0 1 10 4.5 V8.5 A1.5 1.5 0 0 1 8.5 10 H4.5 A1.5 1.5 0 0 1 3 8.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M15.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V8.5 A1.5 1.5 0 0 1 19.5 10 H15.5 A1.5 1.5 0 0 1 14 8.5 V4.5 A1.5 1.5 0 0 1 15.5 3 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M15.5 14 H19.5 A1.5 1.5 0 0 1 21 15.5 V19.5 A1.5 1.5 0 0 1 19.5 21 H15.5 A1.5 1.5 0 0 1 14 19.5 V15.5 A1.5 1.5 0 0 1 15.5 14 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M4.5 14 H8.5 A1.5 1.5 0 0 1 10 15.5 V19.5 A1.5 1.5 0 0 1 8.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V15.5 A1.5 1.5 0 0 1 4.5 14 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M4.5 3 H8.5 A1.5 1.5 0 0 1 10 4.5 V8.5 A1.5 1.5 0 0 1 8.5 10 H4.5 A1.5 1.5 0 0 1 3 8.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M15.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V8.5 A1.5 1.5 0 0 1 19.5 10 H15.5 A1.5 1.5 0 0 1 14 8.5 V4.5 A1.5 1.5 0 0 1 15.5 3 Z"/><path d="M15.5 14 H19.5 A1.5 1.5 0 0 1 21 15.5 V19.5 A1.5 1.5 0 0 1 19.5 21 H15.5 A1.5 1.5 0 0 1 14 19.5 V15.5 A1.5 1.5 0 0 1 15.5 14 Z"/><path d="M4.5 14 H8.5 A1.5 1.5 0 0 1 10 15.5 V19.5 A1.5 1.5 0 0 1 8.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V15.5 A1.5 1.5 0 0 1 4.5 14 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H8.5 A1.5 1.5 0 0 1 10 4.5 V8.5 A1.5 1.5 0 0 1 8.5 10 H4.5 A1.5 1.5 0 0 1 3 8.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M15.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V8.5 A1.5 1.5 0 0 1 19.5 10 H15.5 A1.5 1.5 0 0 1 14 8.5 V4.5 A1.5 1.5 0 0 1 15.5 3 Z"/><path d="M15.5 14 H19.5 A1.5 1.5 0 0 1 21 15.5 V19.5 A1.5 1.5 0 0 1 19.5 21 H15.5 A1.5 1.5 0 0 1 14 19.5 V15.5 A1.5 1.5 0 0 1 15.5 14 Z"/><path d="M4.5 14 H8.5 A1.5 1.5 0 0 1 10 15.5 V19.5 A1.5 1.5 0 0 1 8.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V15.5 A1.5 1.5 0 0 1 4.5 14 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H8.5 A1.5 1.5 0 0 1 10 4.5 V8.5 A1.5 1.5 0 0 1 8.5 10 H4.5 A1.5 1.5 0 0 1 3 8.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M15.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V8.5 A1.5 1.5 0 0 1 19.5 10 H15.5 A1.5 1.5 0 0 1 14 8.5 V4.5 A1.5 1.5 0 0 1 15.5 3 Z"/><path d="M15.5 14 H19.5 A1.5 1.5 0 0 1 21 15.5 V19.5 A1.5 1.5 0 0 1 19.5 21 H15.5 A1.5 1.5 0 0 1 14 19.5 V15.5 A1.5 1.5 0 0 1 15.5 14 Z"/><path d="M4.5 14 H8.5 A1.5 1.5 0 0 1 10 15.5 V19.5 A1.5 1.5 0 0 1 8.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V15.5 A1.5 1.5 0 0 1 4.5 14 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H8.5 A1.5 1.5 0 0 1 10 4.5 V8.5 A1.5 1.5 0 0 1 8.5 10 H4.5 A1.5 1.5 0 0 1 3 8.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M15.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V8.5 A1.5 1.5 0 0 1 19.5 10 H15.5 A1.5 1.5 0 0 1 14 8.5 V4.5 A1.5 1.5 0 0 1 15.5 3 Z"/><path d="M15.5 14 H19.5 A1.5 1.5 0 0 1 21 15.5 V19.5 A1.5 1.5 0 0 1 19.5 21 H15.5 A1.5 1.5 0 0 1 14 19.5 V15.5 A1.5 1.5 0 0 1 15.5 14 Z"/><path d="M4.5 14 H8.5 A1.5 1.5 0 0 1 10 15.5 V19.5 A1.5 1.5 0 0 1 8.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V15.5 A1.5 1.5 0 0 1 4.5 14 Z"/></svg>
@endswitch
