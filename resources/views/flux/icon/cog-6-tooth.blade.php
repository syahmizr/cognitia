{{-- with icons "settings" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "cog-6-tooth". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M18.99 10.26 L21.5 10.65 L21.5 13.35 L18.99 13.74 A7.2 7.2 0 0 1 18.17 15.71 L19.68 17.76 L17.76 19.68 L15.71 18.17 A7.2 7.2 0 0 1 13.74 18.99 L13.35 21.5 L10.65 21.5 L10.26 18.99 A7.2 7.2 0 0 1 8.29 18.17 L6.24 19.68 L4.32 17.76 L5.83 15.71 A7.2 7.2 0 0 1 5.01 13.74 L2.5 13.35 L2.5 10.65 L5.01 10.26 A7.2 7.2 0 0 1 5.83 8.29 L4.32 6.24 L6.24 4.32 L8.29 5.83 A7.2 7.2 0 0 1 10.26 5.01 L10.65 2.5 L13.35 2.5 L13.74 5.01 A7.2 7.2 0 0 1 15.71 5.83 L17.76 4.32 L19.68 6.24 L18.17 8.29 A7.2 7.2 0 0 1 18.99 10.26 Z M15 12 A3 3 0 1 1 9 12 A3 3 0 1 1 15 12 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M15 12 A3 3 0 1 1 9 12 A3 3 0 1 1 15 12 Z" stroke="currentColor" class="wm-a"/><path d="M18.99 10.26 L21.5 10.65 L21.5 13.35 L18.99 13.74 A7.2 7.2 0 0 1 18.17 15.71 L19.68 17.76 L17.76 19.68 L15.71 18.17 A7.2 7.2 0 0 1 13.74 18.99 L13.35 21.5 L10.65 21.5 L10.26 18.99 A7.2 7.2 0 0 1 8.29 18.17 L6.24 19.68 L4.32 17.76 L5.83 15.71 A7.2 7.2 0 0 1 5.01 13.74 L2.5 13.35 L2.5 10.65 L5.01 10.26 A7.2 7.2 0 0 1 5.83 8.29 L4.32 6.24 L6.24 4.32 L8.29 5.83 A7.2 7.2 0 0 1 10.26 5.01 L10.65 2.5 L13.35 2.5 L13.74 5.01 A7.2 7.2 0 0 1 15.71 5.83 L17.76 4.32 L19.68 6.24 L18.17 8.29 A7.2 7.2 0 0 1 18.99 10.26 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M18.99 10.26 L21.5 10.65 L21.5 13.35 L18.99 13.74 A7.2 7.2 0 0 1 18.17 15.71 L19.68 17.76 L17.76 19.68 L15.71 18.17 A7.2 7.2 0 0 1 13.74 18.99 L13.35 21.5 L10.65 21.5 L10.26 18.99 A7.2 7.2 0 0 1 8.29 18.17 L6.24 19.68 L4.32 17.76 L5.83 15.71 A7.2 7.2 0 0 1 5.01 13.74 L2.5 13.35 L2.5 10.65 L5.01 10.26 A7.2 7.2 0 0 1 5.83 8.29 L4.32 6.24 L6.24 4.32 L8.29 5.83 A7.2 7.2 0 0 1 10.26 5.01 L10.65 2.5 L13.35 2.5 L13.74 5.01 A7.2 7.2 0 0 1 15.71 5.83 L17.76 4.32 L19.68 6.24 L18.17 8.29 A7.2 7.2 0 0 1 18.99 10.26 Z"/><path d="M15 12 A3 3 0 1 1 9 12 A3 3 0 1 1 15 12 Z" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M18.99 10.26 L21.5 10.65 L21.5 13.35 L18.99 13.74 A7.2 7.2 0 0 1 18.17 15.71 L19.68 17.76 L17.76 19.68 L15.71 18.17 A7.2 7.2 0 0 1 13.74 18.99 L13.35 21.5 L10.65 21.5 L10.26 18.99 A7.2 7.2 0 0 1 8.29 18.17 L6.24 19.68 L4.32 17.76 L5.83 15.71 A7.2 7.2 0 0 1 5.01 13.74 L2.5 13.35 L2.5 10.65 L5.01 10.26 A7.2 7.2 0 0 1 5.83 8.29 L4.32 6.24 L6.24 4.32 L8.29 5.83 A7.2 7.2 0 0 1 10.26 5.01 L10.65 2.5 L13.35 2.5 L13.74 5.01 A7.2 7.2 0 0 1 15.71 5.83 L17.76 4.32 L19.68 6.24 L18.17 8.29 A7.2 7.2 0 0 1 18.99 10.26 Z"/><path d="M15 12 A3 3 0 1 1 9 12 A3 3 0 1 1 15 12 Z" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M18.99 10.26 L21.5 10.65 L21.5 13.35 L18.99 13.74 A7.2 7.2 0 0 1 18.17 15.71 L19.68 17.76 L17.76 19.68 L15.71 18.17 A7.2 7.2 0 0 1 13.74 18.99 L13.35 21.5 L10.65 21.5 L10.26 18.99 A7.2 7.2 0 0 1 8.29 18.17 L6.24 19.68 L4.32 17.76 L5.83 15.71 A7.2 7.2 0 0 1 5.01 13.74 L2.5 13.35 L2.5 10.65 L5.01 10.26 A7.2 7.2 0 0 1 5.83 8.29 L4.32 6.24 L6.24 4.32 L8.29 5.83 A7.2 7.2 0 0 1 10.26 5.01 L10.65 2.5 L13.35 2.5 L13.74 5.01 A7.2 7.2 0 0 1 15.71 5.83 L17.76 4.32 L19.68 6.24 L18.17 8.29 A7.2 7.2 0 0 1 18.99 10.26 Z"/><path d="M15 12 A3 3 0 1 1 9 12 A3 3 0 1 1 15 12 Z" class="wm-a"/></svg>
@endswitch
