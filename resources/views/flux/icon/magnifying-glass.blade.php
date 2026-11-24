{{-- with icons "search" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "magnifying-glass". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M9.6 2.55L8.24 2.83L7.6 3.05L6.72 3.45L6.08 3.84L5.33 4.4L4.88 4.81L4.18 5.6L3.41 6.8L3.14 7.36L2.88 8.08L2.68 8.8L2.55 9.6L2.5 10.48L2.53 11.2L2.64 12L2.82 12.72L3.13 13.6L3.43 14.24L3.91 15.04L4.34 15.6L4.88 16.19L5.44 16.69L6.01 17.12L6.64 17.5L7.36 17.86L8.08 18.12L8.88 18.33L9.68 18.46L10.48 18.5L11.2 18.47L12 18.36L12.8 18.16L13.6 17.87L14.24 17.57L14.88 17.19L15.44 16.79L16.15 16.16L16.56 15.72L17.14 14.96L17.57 14.24L17.87 13.6L18.11 12.96L18.32 12.16L18.46 11.28L18.5 10.48L18.47 9.84L18.36 9.04L18.19 8.32L17.95 7.6L17.67 6.96L17.27 6.24L16.8 5.57L16.24 4.93L15.68 4.41L14.96 3.86L14.26 3.44L13.6 3.13L12.93 2.88L12.08 2.66L11.2 2.53L10.48 2.5ZM9.75 6.32L10.56 6.25L10.8 6.31L10.96 6.41L11.16 6.64L11.24 6.88L11.22 7.2L11.12 7.41L10.8 7.69L9.68 7.88L9.28 8.04L8.8 8.35L8.32 8.83L8 9.36L7.82 9.92L7.71 10.72L7.59 10.96L7.36 11.15L7.12 11.24L6.88 11.24L6.59 11.12L6.4 10.94L6.29 10.72L6.25 10.48L6.28 10L6.39 9.44L6.54 8.96L6.9 8.24L7.48 7.52L8.24 6.91L8.88 6.57Z" fill-rule="evenodd"/><path d="M17.44 16.26L16.26 17.44L16.26 17.6L16.32 17.73L19.88 21.28L20.16 21.44L20.48 21.5L20.8 21.45L21.04 21.34L21.34 21.04L21.48 20.64L21.46 20.24L21.31 19.92L17.76 16.35L17.6 16.26Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M17.5 10.5 A7 7 0 1 1 3.5 10.5 A7 7 0 1 1 17.5 10.5 Z"/><path d="M15.6 15.6 L20.5 20.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M17.5 10.5 A7 7 0 1 1 3.5 10.5 A7 7 0 1 1 17.5 10.5 Z"/><path d="M15.6 15.6 L20.5 20.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M17.5 10.5 A7 7 0 1 1 3.5 10.5 A7 7 0 1 1 17.5 10.5 Z"/><path d="M15.6 15.6 L20.5 20.5" class="wm-a"/></svg>
@endswitch
