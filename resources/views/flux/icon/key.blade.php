{{-- with icons "key" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "key". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M13 16 A5 5 0 1 1 3 16 A5 5 0 1 1 13 16 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M13 16 A5 5 0 1 1 3 16 A5 5 0 1 1 13 16 Z"/><path d="M11.5 12.5 L20.5 3.5"/><path d="M18.5 5.5 L20.5 7.5"/><path d="M15.5 8.5 L17.5 10.5"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M13 16 A5 5 0 1 1 3 16 A5 5 0 1 1 13 16 Z"/><path d="M11.5 12.5 L20.5 3.5"/><path d="M18.5 5.5 L20.5 7.5"/><path d="M15.5 8.5 L17.5 10.5"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M13 16 A5 5 0 1 1 3 16 A5 5 0 1 1 13 16 Z"/><path d="M11.5 12.5 L20.5 3.5"/><path d="M18.5 5.5 L20.5 7.5"/><path d="M15.5 8.5 L17.5 10.5"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M13 16 A5 5 0 1 1 3 16 A5 5 0 1 1 13 16 Z"/><path d="M11.5 12.5 L20.5 3.5"/><path d="M18.5 5.5 L20.5 7.5"/><path d="M15.5 8.5 L17.5 10.5"/></svg>
@endswitch
