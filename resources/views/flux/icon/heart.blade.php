{{-- with icons "heart" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "heart". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M7.2 3.03L6.48 3.15L5.84 3.34L5.28 3.58L4.72 3.89L4.22 4.24L3.76 4.65L3.33 5.12L2.93 5.68L2.64 6.19L2.37 6.8L2.2 7.36L2.07 8L2 8.72L2.03 9.6L2.27 10.96L2.49 11.68L2.92 12.72L3.67 14.08L4.56 15.34L5.68 16.65L7.49 18.4L8.32 19.1L9.84 20.26L11.52 21.38L11.84 21.49L12.24 21.47L12.51 21.36L13.6 20.66L14.8 19.79L15.86 18.96L16.96 18L18 16.99L18.83 16.08L19.61 15.12L20.17 14.32L20.8 13.28L21.26 12.32L21.6 11.4L21.84 10.48L21.94 9.84L22 8.88L21.93 8L21.76 7.2L21.6 6.72L21.17 5.84L20.88 5.4L20.39 4.8L19.92 4.36L19.28 3.89L18.72 3.58L17.92 3.26L17.28 3.1L16.4 3L15.52 3.04L14.64 3.22L14.08 3.41L13.28 3.81L12.64 4.26L12 4.85L11.6 4.46L11.04 4.02L10.32 3.59L9.84 3.38L8.72 3.07L7.84 3Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 20.5 C12 20.5 3 15.2 3 8.9 C3 6.2 5.1 4 7.8 4 C9.6 4 11.1 5 12 6.5 C12.9 5 14.4 4 16.2 4 C18.9 4 21 6.2 21 8.9 C21 15.2 12 20.5 12 20.5 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 20.5 C12 20.5 3 15.2 3 8.9 C3 6.2 5.1 4 7.8 4 C9.6 4 11.1 5 12 6.5 C12.9 5 14.4 4 16.2 4 C18.9 4 21 6.2 21 8.9 C21 15.2 12 20.5 12 20.5 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 20.5 C12 20.5 3 15.2 3 8.9 C3 6.2 5.1 4 7.8 4 C9.6 4 11.1 5 12 6.5 C12.9 5 14.4 4 16.2 4 C18.9 4 21 6.2 21 8.9 C21 15.2 12 20.5 12 20.5 Z"/></svg>
@endswitch
